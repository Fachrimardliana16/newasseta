<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Pengeluaran Kas Kecil')]
class ExpensesIndex extends Component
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
    public string $sort = 'date';

    #[Url]
    public string $direction = 'desc';

    #[Url]
    public int $perPage = 10;

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public bool $bulkOpen = false;

    public string $bulkReason = '';

    public string $bulkPassword = '';

    public bool $deleteOpen = false;

    public ?string $deletingId = null;

    public string $deletingNumber = '';

    public string $deleteReason = '';

    public string $deletePassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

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
            $this->clearSelection();
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['date', 'amount', 'created_at'], true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'desc';
        }

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'category', 'start_date', 'end_date');
        $this->clearSelection();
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

    public function requestDelete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::expense'), 403);

        $expense = PettyCashExpense::query()->findOrFail($id);
        $this->deletingId = (string) $expense->getKey();
        $this->deletingNumber = (string) ($expense->expense_number ?: '#'.$expense->getKey());
        $this->deleteReason = '';
        $this->deletePassword = '';
        $this->deleteOpen = true;
        $this->resetValidation(['deleteReason', 'deletePassword']);
    }

    public function cancelDelete(): void
    {
        $this->deleteOpen = false;
        $this->deletingId = null;
        $this->deletingNumber = '';
        $this->deleteReason = '';
        $this->deletePassword = '';
        $this->resetValidation(['deleteReason', 'deletePassword']);
    }

    public function confirmDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::expense'), 403);

        $this->validate([
            'deleteReason' => ['required', 'string', 'min:10', 'max:1000'],
            'deletePassword' => ['required', 'current_password'],
        ], [
            'deleteReason.required' => 'Alasan penghapusan wajib diisi.',
            'deleteReason.min' => 'Alasan penghapusan minimal 10 karakter.',
            'deletePassword.required' => 'Password wajib diisi.',
            'deletePassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        if ($this->deletingId === null) {
            return;
        }

        $expense = PettyCashExpense::query()->findOrFail($this->deletingId);
        $number = $expense->expense_number;
        PettyCashLedgerService::deleteExpense($expense, auth()->user(), $this->deleteReason);
        AdminActivity::log('deleted', 'Pengeluaran kas kecil dihapus', $expense, [
            'expense_number' => $number,
            'reason' => $this->deleteReason,
        ]);

        $this->cancelDelete();
        $this->resetPage();
        $this->flashType = 'success';
        $this->flashMessage = 'Pengeluaran '.($number ?: '#'.$expense->getKey()).' dihapus dan saldo dikembalikan.';
    }

    public function requestBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::expense'), 403);
        abort_if($this->selected === [], 403);

        $this->bulkReason = '';
        $this->bulkPassword = '';
        $this->bulkOpen = true;
        $this->resetValidation(['bulkReason', 'bulkPassword']);
    }

    public function cancelBulkDelete(): void
    {
        $this->bulkOpen = false;
        $this->bulkReason = '';
        $this->bulkPassword = '';
        $this->resetValidation(['bulkReason', 'bulkPassword']);
    }

    public function confirmBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::expense'), 403);

        $this->validate([
            'bulkReason' => ['required', 'string', 'min:10', 'max:1000'],
            'bulkPassword' => ['required', 'current_password'],
        ], [
            'bulkReason.required' => 'Alasan penghapusan wajib diisi.',
            'bulkReason.min' => 'Alasan penghapusan minimal 10 karakter.',
            'bulkPassword.required' => 'Password wajib diisi.',
            'bulkPassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $deleted = 0;

        foreach (PettyCashExpense::query()->whereIn('id', $this->selected)->get() as $expense) {
            PettyCashLedgerService::deleteExpense($expense, auth()->user(), $this->bulkReason);
            AdminActivity::log('deleted', 'Pengeluaran kas kecil dihapus massal', $expense, [
                'reason' => $this->bulkReason,
            ]);
            $deleted++;
        }

        $this->cancelBulkDelete();
        $this->clearSelection();
        $this->resetPage();
        $this->flashType = 'success';
        $this->flashMessage = $deleted.' pengeluaran dihapus dan saldo sudah dikembalikan.';
    }

    public function render()
    {
        $sort = in_array($this->sort, ['date', 'amount', 'created_at'], true) ? $this->sort : 'date';
        $direction = $this->direction === 'asc' ? 'asc' : 'desc';
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $base = PettyCashExpense::query()
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('expense_number', 'like', $term)
                        ->orWhere('recipient', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($this->category !== '', fn ($query) => $query->where('category_id', $this->category))
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('date', '<=', $this->end_date));

        $stats = (clone $base)
            ->selectRaw('count(*) as expenses_count, coalesce(sum(amount), 0) as amount_total')
            ->first();

        $expenses = (clone $base)
            ->with(['category', 'user'])
            ->orderBy($sort, $direction)
            ->paginate($perPage);

        $this->pageIds = $expenses->getCollection()
            ->map(fn (PettyCashExpense $expense): string => (string) $expense->getKey())
            ->all();

        return view('livewire.petty-cash.expenses-index', [
            'expenses' => $expenses,
            'stats' => $stats,
            'categories' => PettyCashCategory::query()->orderBy('name')->get(),
            'balance' => PettyCashLedgerService::balance(),
        ]);
    }
}
