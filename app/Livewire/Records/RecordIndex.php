<?php

namespace App\Livewire\Records;

use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class RecordIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $statusFilter = '';

    abstract protected function config(): array;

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

        if (in_array($property, ['q', 'perPage', 'statusFilter'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'statusFilter');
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

        $record = $config['model']::query()->findOrFail($id);
        $record->delete();

        session()->flash('status', 'Data berhasil dihapus.');
    }

    public function render()
    {
        $config = $this->config();
        $model = $config['model'];

        $query = $model::query()->with($config['with'] ?? []);

        if (! empty($config['scope_to_user']) && auth()->user() !== null) {
            $query->visibleTo(auth()->user());
        }

        if (! empty($config['with_count'])) {
            $query->withCount($config['with_count']);
        }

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

        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $records = $query
            ->orderByDesc($config['sort'] ?? 'created_at')
            ->paginate($perPage);

        return view('livewire.records.record-index', [
            'records' => $records,
            'config' => $config,
            'title' => $config['title'],
        ]);
    }
}
