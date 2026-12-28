<?php

namespace App\Livewire\MasterData;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Support\AdminActivity;
use App\Support\MasterOptions;
use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class MasterDataIndex extends Component
{
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $sort = '';

    #[Url]
    public string $direction = 'asc';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public bool $showModal = false;

    #[Locked]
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
        if (in_array($property, ['q', 'sort', 'direction'], true)) {
            $this->resetPage();
        }

        if (str_starts_with($property, 'form.')) {
            $key = substr($property, 5);

            foreach ($this->fields() as $field) {
                if (($field['key'] ?? null) === $key && ($field['case'] ?? null) === 'upper' && is_string($this->form[$key] ?? null)) {
                    $this->form[$key] = TextNormalizer::uppercase($this->form[$key]);
                }
            }
        }
    }

    public function sortBy(string $column): void
    {
        $columns = array_keys($this->sortableColumns());

        if (! in_array($column, $columns, true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'asc';
        }

        $this->resetPage();
    }

    public function toggleSelectPage(): void
    {
        $this->selectPage = ! $this->selectPage;
        $this->selected = $this->selectPage ? $this->pageIds : [];
    }

    public function clearSelection(): void
    {
        $this->selected = [];
        $this->selectPage = false;
    }

    public function bulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_'.$this->config()['permission']), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;
        $skipped = 0;

        foreach ($this->model()::query()->whereIn('id', $this->selected)->get() as $record) {
            if ($this->deletionBlocked($record) !== null) {
                $skipped++;

                continue;
            }

            try {
                $record->delete();
                $deleted++;
            } catch (QueryException) {
                $skipped++;
            }
        }

        MasterOptions::forget();
        $this->clearSelection();

        $this->flashType = $skipped > 0 ? 'error' : 'success';
        $this->flashMessage = $deleted.' data dihapus'.($skipped > 0 ? ', '.$skipped.' dilewati karena masih digunakan.' : '.');
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('create_'.$this->config()['permission']), 403);

        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(string $id): void
    {
        abort_unless(auth()->user()?->can('update_'.$this->config()['permission']), 403);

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

        foreach ($this->fields() as $field) {
            if (($field['case'] ?? null) === 'upper' && is_string($this->form[$field['key']] ?? null)) {
                $this->form[$field['key']] = TextNormalizer::uppercase($this->form[$field['key']]);
            }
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

            if (($blocked = $this->deletionBlocked($record)) !== null) {
                $this->flashType = 'error';
                $this->flashMessage = $blocked;

                return;
            }

            $record->delete();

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
        $this->reset('q', 'sort', 'direction');
        $this->clearSelection();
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

        $sortable = $this->sortableColumns();
        $sort = array_key_exists($this->sort, $sortable) ? $this->sort : '';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'asc';

        $records = $sort !== ''
            ? $query->orderBy($sort, $direction)->paginate(10)
            : $query->orderBy($config['order'] ?? 'name')->paginate(10);

        $this->pageIds = $records->getCollection()
            ->map(fn ($record): string => (string) $record->getKey())
            ->all();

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
            'sortable' => $sortable,
        ]);
    }

    protected function deletionBlocked(Model $record): ?string
    {
        return null;
    }

    /**
     * @return array<string, string>
     */
    protected function sortableColumns(): array
    {
        $sortable = [];

        foreach ($this->fields() as $field) {
            $key = $field['key'] ?? null;

            if (is_string($key) && ! str_contains($key, '.')) {
                $sortable[$key] = $field['label'] ?? $key;
            }
        }

        return $sortable;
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

        foreach ((array) match ($type) {
            'number' => ['bail', 'safe_numeric', 'numeric'],
            'toggle' => 'boolean',
            'select' => 'string',
            default => 'string',
        } as $rule) {
            $rules[] = $rule;
        }

        if (isset($field['max'])) {
            $rules[] = 'max:'.$field['max'];
        }

        if (isset($field['min']) && $type === 'number') {
            $rules[] = 'min:'.$field['min'];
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
