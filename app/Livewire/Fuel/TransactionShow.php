<?php

namespace App\Livewire\Fuel;

use App\Models\FuelTransaction;
use App\Services\Fuel\FuelLedgerService;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Detail Transaksi BBM')]
class TransactionShow extends Component
{
    #[Locked]
    public FuelTransaction $transaction;

    public bool $deleteOpen = false;

    public string $deleteReason = '';

    public string $deletePassword = '';

    public function mount(FuelTransaction $transaction): void
    {
        abort_unless(auth()->user()?->can('view_fuel::transaction'), 403);

        $this->transaction = $transaction->load([
            'fuelType',
            'fuel',
            'vehicle.vehicleType',
            'vehicle.fuelType',
            'user',
            'verifiedBy',
            'balance',
        ]);
    }

    public function requestDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::transaction'), 403);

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
        abort_unless(auth()->user()?->can('delete_fuel::transaction'), 403);

        $this->validate([
            'deleteReason' => ['required', 'string', 'min:10', 'max:1000'],
            'deletePassword' => ['required', 'current_password'],
        ], [
            'deleteReason.required' => 'Alasan penghapusan wajib diisi.',
            'deleteReason.min' => 'Alasan penghapusan minimal 10 karakter.',
            'deletePassword.required' => 'Password wajib diisi.',
            'deletePassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $number = $this->transaction->transaction_number;
        FuelLedgerService::deleteTransaction($this->transaction, auth()->user(), $this->deleteReason);
        AdminActivity::log('deleted', 'Transaksi BBM dihapus', $this->transaction, [
            'transaction_number' => $number,
            'reason' => $this->deleteReason,
        ]);

        session()->flash('status', 'Transaksi '.($number ?: '#'.$this->transaction->getKey()).' dihapus dan saldo dikembalikan.');

        return redirect()->route('app.fuel.transactions.index');
    }

    public function render()
    {
        return view('livewire.fuel.transaction-show');
    }
}
