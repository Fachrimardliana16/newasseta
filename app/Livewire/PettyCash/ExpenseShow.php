<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Detail Pengeluaran Kas Kecil')]
class ExpenseShow extends Component
{
    #[Locked]
    public PettyCashExpense $expense;

    public bool $deleteOpen = false;

    public string $deleteReason = '';

    public string $deletePassword = '';

    public function mount(PettyCashExpense $expense): void
    {
        abort_unless(auth()->user()?->can('view_petty_cash::expense'), 403);

        $this->expense = $expense->load(['category', 'user']);
    }

    public function requestDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::expense'), 403);

        $this->deleteReason = '';
        $this->deletePassword = '';
        $this->deleteOpen = true;
        $this->resetValidation(['deleteReason', 'deletePassword']);
    }

    public function cancelDelete(): void
    {
        $this->deleteOpen = false;
        $this->deleteReason = '';
        $this->deletePassword = '';
        $this->resetValidation(['deleteReason', 'deletePassword']);
    }

    public function confirmDelete()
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

        $number = $this->expense->expense_number;
        PettyCashLedgerService::deleteExpense($this->expense, auth()->user(), $this->deleteReason);
        AdminActivity::log('deleted', 'Pengeluaran kas kecil dihapus', $this->expense, [
            'expense_number' => $number,
            'reason' => $this->deleteReason,
        ]);

        session()->flash('status', 'Pengeluaran '.($number ?: '#'.$this->expense->getKey()).' dihapus dan saldo dikembalikan.');

        return redirect()->route('app.petty-cash.expenses.index');
    }

    public function render()
    {
        return view('livewire.petty-cash.expense-show');
    }
}
