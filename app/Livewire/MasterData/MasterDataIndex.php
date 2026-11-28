<?php

namespace App\Livewire\MasterData;

use App\Support\AdminActivity;
use App\Support\MasterOptions;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class MasterDataIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    public bool $showModal = false;

    public ?string $editingId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    abstract protected function config(): array;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_'.$this->config()['permission']), 403);

        $this->resetForm();
    }

    public function updated(string $property): void
    {
        if ($property === 'q') {
            $this->resetPage();
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(string $id): void
    {
        $record = $this->model()::query()->findOrFail($id);

        $this->editingId = (string) $record->getKey();
        $this->form = [];

        foreach ($this->fields() as $field) {
            $value = $record->getAttribute($field['key']);

            if (($field['type'] ?? 'text') === 'toggle') {
                $value = (bool) $value;
            }

            $this->form[$field['key']] = $value;
        }

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function save(): void
    {
        $config = $this->config();
        $permission = ($this->editingId ? 'update_' : 'create_').$config['permission'];

        abort_unless(auth()->user()?->can($permission), 403);

        $rules = [];

        foreach ($this->fields() as $field) {
            $rules['form.'.$field['key']] = $this->rulesFor($field);
        }

        $this->validate($rules);

        $modelClass = $this->model();
        $record = $this->editingId
            ? $modelClass::query()->findOrFail($this->editingId)
            : new $modelClass;

        $data = [];

        foreach ($this->fields() as $field) {
            $value = $this->form[$field['key']] ?? null;

            if ($value === '' && ($field['type'] ?? 'text') !== 'toggle') {
                $value = null;
            }

            $data[$field['key']] = $value;
        }

        if ($record->isFillable('users_id')) {
            $data['users_id'] = auth()->id();
        }

        $wasExisting = (bool) $record->exists;

        try {
            $record->fill($data)->save();
        } catch (QueryException) {
            $this->addError('form', 'Gagal menyimpan. Periksa data duplikat atau relasi yang tidak valid.');

            return;
        }

        $fieldKeys = array_map(fn (array $field) => $field['key'], $this->fields());
        $auditData = $wasExisting
            ? array_intersect_key($record->getChanges(), array_flip($fieldKeys))
            : array_intersect_key($data, array_flip($fieldKeys));

        AdminActivity::log(
            $wasExisting ? 'updated' : 'created',
            class_basename($modelClass).($wasExisting ? ' diperbarui' : ' dibuat'),
            $record,
            $auditData,
        );

        MasterOptions::forget();

        $this->flashType = 'success';
        $this->flashMessage = $this->editingId ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.';
        $this->closeModal();
    }

    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_'.$this->config()['permission']), 403);

        try {
            $record = $this->model()::query()->findOrFail($id);
            $snapshot = $record->only(array_map(fn (array $field) => $field['key'], $this->fields()));
            $record->delete();

            AdminActivity::log('deleted', class_basename($record).' dihapus', $record, $snapshot);

            MasterOptions::forget();

            $this->flashType = 'success';
            $this->flashMessage = 'Data berhasil dihapus.';
        } catch (QueryException) {
            $this->flashType = 'error';
            $this->flashMessage = 'Data tidak bisa dihapus karena masih digunakan.';
        }
    }

    public function resetFilters(): void
    {
        $this->reset('q');
        $this->resetPage();
    }

    public function render()
    {
        $config = $this->config();
        $modelClass = $config['model'];

        $query = $modelClass::query()->with($config['with'] ?? []);

        if ($this->q !== '') {
            $term = '%'.$this->q.'%';
            $search = $config['search'] ?? [];

            if ($search !== []) {
                $query->where(function ($query) use ($search, $term) {
                    foreach ($search as $index => $column) {
                        $index === 0
                            ? $query->where($column, 'like', $term)
                            : $query->orWhere($column, 'like', $term);
                    }
                });
            }
        }

        $records = $query->orderBy($config['order'] ?? 'name')->paginate(10);

        $selectOptions = [];

        foreach ($this->fields() as $field) {
            if (($field['type'] ?? 'text') !== 'select') {
                continue;
            }

            if (isset($field['options'])) {
                $selectOptions[$field['key']] = $field['options'];

                continue;
            }

            if (isset($field['options_model'])) {
                $optionsModel = $field['options_model'];
                $label = $field['options_label'] ?? 'name';
                $selectOptions[$field['key']] = $optionsModel::query()
                    ->orderBy($label)
                    ->pluck($label, 'id')
                    ->all();
            }
        }

        return view('livewire.master-data.master-data-index', [
            'config' => $config,
            'records' => $records,
            'selectOptions' => $selectOptions,
            'title' => $config['title'],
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
        return $this->config()['fields'];
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array<int, string>
     */
    protected function rulesFor(array $field): array
    {
        $rules = [($field['required'] ?? false) ? 'required' : 'nullable'];
        $type = $field['type'] ?? 'text';

        $rules[] = match ($type) {
            'number' => 'numeric',
            'toggle' => 'boolean',
            'select' => 'string',
            default => 'string',
        };

        if (isset($field['max'])) {
            $rules[] = 'max:'.$field['max'];
        }

        if ($type === 'textarea') {
            $rules[] = 'max:1000';
        }

        return $rules;
    }

    protected function resetForm(): void
    {
        $this->form = [];

        foreach ($this->fields() as $field) {
            $this->form[$field['key']] = $field['default']
                ?? (($field['type'] ?? 'text') === 'toggle' ? false : '');
        }

        $this->editingId = null;
    }
}
