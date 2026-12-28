<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Models\ExceptionRecord as AppException;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Exception')]
class ExceptionsIndex extends Component
{
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $method = '';

    #[Url]
    public string $sort = 'created_at';

    #[Url]
    public string $direction = 'desc';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    #[Locked]
    public ?AppException $viewing = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_exception'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'method', 'sort', 'direction'], true)) {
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
        abort_unless(auth()->user()?->can('delete_exception'), 403);
        abort_if($this->selected === [], 403);

        $exceptions = AppException::query()->whereIn('id', $this->selected)->get();

        foreach ($exceptions as $exception) {
            AdminActivity::log('deleted', 'Exception dihapus (massal)', null, [
                'type' => $exception->type,
                'path' => $exception->path,
            ]);
            $exception->delete();
        }

        $this->clearSelection();
        $this->flashType = 'success';
        $this->flashMessage = $exceptions->count().' exception dihapus.';
    }

    public function openView(int $id): void
    {
        abort_unless(auth()->user()?->can('view_any_exception'), 403);

        $this->viewing = AppException::query()->findOrFail($id);
    }

    public function closeView(): void
    {
        $this->viewing = null;
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->can('delete_exception'), 403);

        $exception = AppException::query()->findOrFail($id);
        AdminActivity::log('deleted', 'Exception dihapus', null, [
            'type' => $exception->type,
            'path' => $exception->path,
            'code' => $exception->code,
        ]);
        $exception->delete();
        $this->viewing = null;
        $this->flashType = 'success';
        $this->flashMessage = 'Exception berhasil dihapus.';
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'method']);
        $this->resetPage();
    }

    public function render()
    {
        $sort = array_key_exists($this->sort, $this->sortableColumns()) ? $this->sort : 'created_at';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'desc';

        $exceptions = AppException::query()
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('path', 'like', $term)
                    ->orWhere('type', 'like', $term)
                    ->orWhere('message', 'like', $term)
                    ->orWhere('ip', 'like', $term));
            })
            ->when($this->method !== '', fn ($query) => $query->where('method', $this->method))
            ->orderBy($sort, $direction)
            ->paginate(15);

        $this->pageIds = $exceptions->getCollection()->pluck('id')->map(fn ($id): string => (string) $id)->all();

        $filtersActive = collect([$this->q, $this->method])->filter(fn ($value) => $value !== '')->count();

        return view('livewire.admin.exceptions-index', [
            'exceptions' => $exceptions,
            'filtersActive' => $filtersActive,
            'methods' => AppException::query()->distinct()->orderBy('method')->pluck('method'),
            'sortable' => $this->sortableColumns(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'method' => 'Method',
            'path' => 'Path',
            'type' => 'Tipe',
            'code' => 'Kode',
            'ip' => 'IP',
            'created_at' => 'Waktu',
        ];
    }
}
