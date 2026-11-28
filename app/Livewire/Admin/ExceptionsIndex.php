<?php

namespace App\Livewire\Admin;

use App\Models\ExceptionRecord as AppException;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Exception')]
class ExceptionsIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $method = '';

    public ?AppException $viewing = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_exception'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'method'], true)) {
            $this->resetPage();
        }
    }

    public function openView(int $id): void
    {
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
            ->latest('created_at')
            ->paginate(15);

        $filtersActive = collect([$this->q, $this->method])->filter(fn ($value) => $value !== '')->count();

        return view('livewire.admin.exceptions-index', [
            'exceptions' => $exceptions,
            'filtersActive' => $filtersActive,
            'methods' => AppException::query()->distinct()->orderBy('method')->pluck('method'),
        ]);
    }
}
