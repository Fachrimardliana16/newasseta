<?php

namespace App\Livewire\Records;

use App\Support\ImageUpload;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

abstract class RecordForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?string $recordId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var array<string, mixed> */
    public array $files = [];

    abstract protected function config(): array;

    public function mount(?string $record = null): void
    {
        $config = $this->config();
        $permission = ($record !== null ? 'update_' : 'create_').$config['permission'];

        // Livewire persistent middleware does not re-apply custom middleware on
        // /livewire/update, so every action must re-check the permission.
        abort_unless(auth()->user()?->can($permission), 403);

        $this->recordId = $record;

        $model = $record !== null
            ? $this->model()::query()->findOrFail($record)
            : null;

        foreach ($this->fields() as $field) {
            $key = $field['key'];
            $type = $field['type'] ?? 'text';

            if ($model !== null) {
                $value = $model->getAttribute($key);

                if ($value instanceof \DateTimeInterface) {
                    $value = $value->format('Y-m-d');
                } elseif ($type === 'toggle') {
                    $value = (bool) $value;
                }

                $this->form[$key] = $value ?? ($type === 'toggle' ? false : '');
            } else {
                $default = $field['default'] ?? null;
                $this->form[$key] = $default instanceof Closure
                    ? $default($this)
                    : ($default ?? ($type === 'toggle' ? false : ''));
            }
        }

        $this->afterMount($model);
    }

    public function updated(string $property, mixed $value): void
    {
        if (str_starts_with($property, 'form.')) {
            $this->onFieldUpdated(substr($property, 5), $value);
        }
    }

    public function save()
    {
        $config = $this->config();
        $permission = ($this->recordId !== null ? 'update_' : 'create_').$config['permission'];

        abort_unless(auth()->user()?->can($permission), 403);

        $this->validate($this->rules());

        $data = $this->collectData();

        foreach ($this->fields() as $field) {
            if (($field['type'] ?? 'text') !== 'file') {
                continue;
            }

            $key = $field['key'];

            if (! empty($this->files[$key])) {
                $data[$key] = ImageUpload::store($this->files[$key], $field['directory'] ?? 'uploads', 'public', 1800);
            }
        }

        $data = $this->prepareData($data);
        $this->persist($data);

        session()->flash('status', $this->recordId
            ? $this->config()['singular'].' berhasil diperbarui.'
            : $this->config()['singular'].' berhasil ditambahkan.');

        return $this->redirectRoute($this->config()['index_route'], navigate: true);
    }

    protected function persist(array $data): void
    {
        $modelClass = $this->model();

        if ($this->recordId !== null) {
            $record = $modelClass::query()->findOrFail($this->recordId);

            if ($record->isFillable('updated_by')) {
                $data['updated_by'] = auth()->id();
            }

            $record->fill($data)->save();

            return;
        }

        if ((new $modelClass)->isFillable('users_id')) {
            $data['users_id'] = auth()->id();
        }

        if ((new $modelClass)->isFillable('created_by')) {
            $data['created_by'] = auth()->id();
        }

        $modelClass::create($data);
    }

    protected function afterMount(?Model $record): void
    {
        //
    }

    protected function onFieldUpdated(string $key, mixed $value): void
    {
        //
    }

    protected function prepareData(array $data): array
    {
        return $data;
    }

    public function render()
    {
        $config = $this->config();
        $sections = [];

        foreach ($config['sections'] as $section) {
            $fields = array_values(array_filter(
                $section['fields'],
                fn (array $field) => $this->isFieldVisible($field),
            ));

            if ($fields === []) {
                continue;
            }

            $sections[] = [
                'title' => $section['title'],
                'description' => $section['description'] ?? null,
                'icon' => $section['icon'] ?? null,
                'fields' => array_map(function (array $field) {
                    $field['options'] = $this->resolveOptions($field);

                    return $field;
                }, $fields),
            ];
        }

        return view('livewire.records.record-form', [
            'config' => $config,
            'sections' => $sections,
            'title' => $this->recordId ? 'Edit '.$config['title'] : 'Tambah '.$config['title'],
        ]);
    }

    protected function model(): string
    {
        return $this->config()['model'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function fields(): array
    {
        $fields = [];

        foreach ($this->config()['sections'] as $section) {
            foreach ($section['fields'] as $field) {
                $fields[] = $field;
            }
        }

        return $fields;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            if (($field['save'] ?? true) === false || ! $this->isFieldVisible($field)) {
                continue;
            }

            $type = $field['type'] ?? 'text';
            $key = $type === 'file' ? 'files.'.$field['key'] : 'form.'.$field['key'];
            $required = (bool) ($field['required'] ?? false);

            if ($type === 'display') {
                continue;
            }

            $fieldRules = [$required ? 'required' : 'nullable'];

            $typeRule = match ($type) {
                'number' => ['bail', 'safe_numeric', 'numeric'],
                'date' => 'date',
                'toggle' => 'boolean',
                'file' => 'file',
                'select' => null,
                default => 'string',
            };

            if ($typeRule !== null) {
                // safe_numeric runs first and rejects oversized input, then
                // numeric keeps Laravel's normal min/max/between semantics.
                foreach ((array) $typeRule as $rule) {
                    $fieldRules[] = $rule;
                }
            }

            if ($type === 'number') {
                if (isset($field['min'])) {
                    $fieldRules[] = 'min:'.$field['min'];
                }
                if (isset($field['max_value'])) {
                    $fieldRules[] = 'max:'.$field['max_value'];
                }
            }

            if (isset($field['max']) && in_array($type, ['text', 'textarea'], true)) {
                $fieldRules[] = 'max:'.$field['max'];
            }

            if (isset($field['exists'])) {
                $fieldRules[] = 'exists:'.$field['exists'][0].','.$field['exists'][1];
            }

            if ($type === 'file') {
                if (isset($field['mimes'])) {
                    $fieldRules[] = 'mimes:'.$field['mimes'];
                }
                if (isset($field['file_max'])) {
                    $fieldRules[] = 'max:'.$field['file_max'];
                }
            }

            foreach ($field['rules'] ?? [] as $rule) {
                $fieldRules[] = $rule;
            }

            $rules[$key] = $fieldRules;
        }

        return $rules;
    }

    protected function collectData(): array
    {
        $data = [];

        foreach ($this->fields() as $field) {
            if (($field['save'] ?? true) === false || ($field['type'] ?? 'text') === 'file') {
                continue;
            }

            $key = $field['key'];
            $value = $this->form[$key] ?? null;

            if (($field['type'] ?? 'text') === 'toggle') {
                $value = (bool) $value;
            } elseif ($value === '') {
                $value = null;
            }

            $data[$key] = $value;
        }

        return $data;
    }

    protected function isFieldVisible(array $field): bool
    {
        $visible = $field['visible'] ?? true;

        return $visible instanceof Closure ? (bool) $visible($this) : (bool) $visible;
    }

    /**
     * @return array<int|string, string>
     */
    protected function resolveOptions(array $field): array
    {
        if (($field['type'] ?? 'text') !== 'select') {
            return [];
        }

        $options = $field['options'] ?? [];

        if ($options instanceof Closure) {
            return $options($this);
        }

        if (isset($field['options_model'])) {
            $optionsModel = $field['options_model'];
            $label = $field['options_label'] ?? 'name';

            return $optionsModel::query()->orderBy($label)->pluck($label, 'id')->all();
        }

        return $options;
    }

    public function storedFile(string $key): ?string
    {
        if ($this->recordId === null) {
            return null;
        }

        return $this->model()::query()->findOrFail($this->recordId)->getAttribute($key);
    }

    protected function deleteStoredFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
