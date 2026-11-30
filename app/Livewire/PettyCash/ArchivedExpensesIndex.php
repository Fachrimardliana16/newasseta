<?php

namespace App\Livewire\PettyCash;

use App\Models\DeletedPettyCashExpense;
use App\Models\PettyCashCategory;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Arsip Pengeluaran Kas Kecil')]
class ArchivedExpensesIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $end_date = '';

    #[Url]
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_petty_cash::expense'), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array($this->perPage, [10, 25, 50], true)) {
            $this->perPage = 10;
        }

        if (in_array($property, ['q', 'category', 'start_date', 'end_date', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'category', 'start_date', 'end_date');
        $this->resetPage();
    }

    public function render()
    {
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $base = DeletedPettyCashExpense::query()
            ->with(['category', 'user', 'deletedBy'])
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('expense_number', 'like', $term)
                        ->orWhere('recipient', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('deletion_reason', 'like', $term);
                });
            })
            ->when($this->category !== '', fn ($query) => $query->where('category_id', $this->category))
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('date', '<=', $this->end_date));

        $stats = (clone $base)
            ->selectRaw('count(*) as expenses_count, coalesce(sum(amount), 0) as amount_total')
            ->first();

        $expenses = (clone $base)->orderByDesc('deleted_at')->paginate($perPage);

        return view('livewire.petty-cash.archived-expenses-index', [
            'expenses' => $expenses,
            'stats' => $stats,
            'categories' => PettyCashCategory::query()->orderBy('name')->get(),
        ]);
    }
}
