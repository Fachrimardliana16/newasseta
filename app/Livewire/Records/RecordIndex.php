<?php

namespace App\Livewire\Records;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Livewire\Concerns\DispatchesAppNotifications;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class RecordIndex extends Component
{
    use DispatchesAppNotifications;
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $statusFilter = '';

    #[Url]
    public string $sort = '';

    #[Url]
    public string $direction = 'desc';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public bool $bulkOpen = false;

    public string $bulkPassword = '';

    abstract protected function config(): array;

    public function mount(): void
    {
        // Route middleware (can:view_any_*) is not re-applied to Livewire update
        // requests, so the component must enforce it itself.
        abort_unless(auth()->user()?->can('view_any_'.$this->config()['permission']), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array($this->perPage, [10, 25, 50], true)) {
            $this->perPage = 10;
        }

        if ($property === 'statusFilter') {
            $options = $this->config()['status_filter_options'] ?? [];

            if ($this->statusFilter !== '' && ! array_key_exists($this->statusFilter, $options)) {
                $this->statusFilter = '';
            }
        }

        if ($property === 'sort' && ! array_key_exists($this->sort, $this->sortableColumns())) {
            $this->sort = '';
        }

        if ($property === 'direction' && ! in_array($this->direction, ['asc', 'desc'], true)) {
            $this->direction = 'desc';
        }

        if (in_array($property, ['q', 'perPage', 'statusFilter', 'sort', 'direction'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! array_key_exists($column, $this->sortableColumns())) {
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
        $config = $this->config();

        abort_unless($this->canBulkDelete(), 403);
        abort_if($this->selected === [], 403);

        $model = $config['model'];
        $deleted = 0;

        foreach ($this->scopedQuery()->whereIn('id', $this->selected)->get() as $record) {
            $record->delete();
            $deleted++;
        }

        $this->clearSelection();
        $this->notify($deleted.' data berhasil dihapus.');
    }

    public function requestBulkDelete(): void
    {
        abort_unless($this->canBulkPasswordDelete(), 403);
        abort_if($this->selected === [], 403);

        $this->bulkPassword = '';
        $this->bulkOpen = true;
        $this->resetValidation('bulkPassword');
    }

    public function cancelBulkDelete(): void
    {
        $this->bulkOpen = false;
        $this->bulkPassword = '';
        $this->resetValidation('bulkPassword');
    }

    public function confirmBulkDelete(): void
    {
        $config = $this->config();

        abort_unless($this->canBulkPasswordDelete(), 403);
        abort_if($this->selected === [], 403);

        $this->validate(
            ['bulkPassword' => ['required', 'current_password']],
            [
                'bulkPassword.required' => 'Password wajib diisi untuk menghapus data.',
                'bulkPassword.current_password' => 'Password yang Anda masukkan salah.',
            ],
        );

        $model = $config['model'];
        $deleted = 0;
        $skipped = 0;

        foreach ($this->scopedQuery()->whereIn('id', $this->selected)->get() as $record) {
            $this->deleteForBulk($record) ? $deleted++ : $skipped++;
        }

        $this->cancelBulkDelete();
        $this->clearSelection();
        $this->resetPage();

        $this->notify($deleted.' data berhasil dihapus.'.($skipped > 0 ? ' '.$skipped.' data dilewati.' : ''));
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'statusFilter', 'sort', 'direction');
        $this->clearSelection();
        $this->resetPage();
    }

    public function delete(string $id): void
    {
        $config = $this->config();
        $permission = $config['permission'] ?? null;

        abort_unless(
            $permission === null || auth()->user()?->can('delete_'.$permission),
            403,
        );

        $record = $this->scopedQuery()->findOrFail($id);
        $record->delete();

        $this->notify('Data berhasil dihapus.');
    }

    /**
     * Base query with the ownership scope applied. Used by every action that
     * loads a record by id so a user cannot act on another user's data.
     */
    protected function scopedQuery(): Builder
    {
        $config = $this->config();
        $model = $config['model'];

        $query = $model::query();

        if (! empty($config['scope_to_user']) && auth()->user() !== null) {
            $query->visibleTo(auth()->user());
        }

        return $query;
    }

    public function render()
    {
        $config = $this->config();
        $model = $config['model'];

        $query = $this->scopedQuery();

        if (trim($this->q) !== '') {
            $scope = $config['search_scope'] ?? null;

            if ($scope !== null && method_exists($model, 'scope'.ucfirst($scope))) {
                $query->{$scope}($this->q);
            } else {
                $term = '%'.trim($this->q).'%';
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
        }

        if ($this->statusFilter !== '' && ! empty($config['status_filter_field'])) {
            $query->where($config['status_filter_field'], $this->statusFilter);
        }

        $stats = $this->statsForQuery(clone $query);

        $query->with($config['with'] ?? []);

        if (! empty($config['with_count'])) {
            $query->withCount($config['with_count']);
        }

        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $sortable = $this->sortableColumns();
        $sort = array_key_exists($this->sort, $sortable) ? $this->sort : '';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'desc';

        $records = $sort !== ''
            ? $query->orderBy($sort, $direction)->paginate($perPage)
            : $query->orderByDesc($config['sort'] ?? 'created_at')->paginate($perPage);

        $this->pageIds = $records->getCollection()
            ->map(fn ($record): string => (string) $record->getKey())
            ->all();

        return view('livewire.records.record-index', [
            'records' => $records,
            'config' => $config,
            'title' => $config['title'],
            'sortable' => $sortable,
            'bulkEnabled' => $this->canBulkDelete(),
            'bulkAvailable' => $this->canBulkDelete() || $this->canBulkPasswordDelete(),
            'stats' => $stats,
        ]);
    }

    /**
     * @return array<int, array<string, string>>
     */
    protected function statsForQuery(Builder $query): array
    {
        return [];
    }

    /**
     * @return array<string, string>
     */
    protected function sortableColumns(): array
    {
        $config = $this->config();
        $identity = $config['identity'] ?? [];
        $columns = $config['columns'] ?? [];
        $sortable = [];

        if (! empty($identity['title']) && ! str_contains((string) $identity['title'], '.')) {
            $sortable[(string) $identity['title']] = $identity['label'] ?? 'Data';
        }

        foreach ($columns as $column) {
            $key = $column['key'] ?? null;

            if (! is_string($key) || str_contains($key, '.') || str_ends_with($key, '_count')) {
                continue;
            }

            $sortable[$key] = $column['label'] ?? $key;
        }

        return $sortable;
    }

    protected function canBulkDelete(): bool
    {
        $config = $this->config();

        return ! empty($config['delete'])
            && empty($config['delete_requires_password'])
            && (($config['delete_method'] ?? 'delete') === 'delete')
            && auth()->user()?->can('delete_'.$config['permission']);
    }

    protected function canBulkPasswordDelete(): bool
    {
        $config = $this->config();

        return ! empty($config['delete'])
            && ! empty($config['delete_requires_password'])
            && auth()->user()?->can('delete_'.$config['permission']);
    }

    /**
     * Delete one selected record; return false to skip it.
     */
    protected function deleteForBulk($record): bool
    {
        $record->delete();

        return true;
    }
}
