<?php

namespace App\Livewire\Fuel;

use App\Models\FuelBalance;
use App\Services\Fuel\FuelLedgerService;
use App\Support\AdminActivity;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Detail Deposit BBM')]
class BalanceShow extends Component
{
    use WithPagination;

    #[Locked]
    public FuelBalance $balance;

    public string $deletePassword = '';

    public bool $deleteOpen = false;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(FuelBalance $balance): void
    {
        abort_unless(auth()->user()?->can('view_fuel::balance'), 403);

        $this->balance = $balance->load(['fuelType', 'user'])->loadSum('transactions', 'amount');
    }

    public function requestDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::balance'), 403);

        $this->deletePassword = '';
        $this->deleteOpen = true;
        $this->resetValidation('deletePassword');
    }

    public function cancelDelete(): void
    {
        $this->deleteOpen = false;
        $this->deletePassword = '';
        $this->resetValidation('deletePassword');
    }

    public function confirmDelete()
    {
        abort_unless(auth()->user()?->can('delete_fuel::balance'), 403);

        $this->validate([
            'deletePassword' => ['required', 'current_password'],
        ], [
            'deletePassword.required' => 'Password wajib diisi.',
            'deletePassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        if ($this->balance->transactions()->exists()) {
            $this->flashType = 'error';
            $this->flashMessage = 'Deposit tidak bisa dihapus karena sudah dipakai oleh transaksi.';

            return null;
        }

        $snapshot = $this->balance->only(['fuel_type_id', 'date', 'deposit_amount', 'remaining_balance']);

        try {
            FuelLedgerService::deleteDeposit($this->balance);
        } catch (ValidationException $exception) {
            $this->flashType = 'error';
            $this->flashMessage = $exception->errors()['deposit'][0] ?? 'Deposit tidak bisa dihapus.';

            return null;
        }

        AdminActivity::log('deleted', 'Deposit BBM dihapus', $this->balance, $snapshot);

        session()->flash('status', 'Deposit berhasil dihapus.');

        return redirect()->route('app.fuel.balances.index');
    }

    public function render()
    {
        $transactions = $this->balance->transactions()
            ->with(['fuel', 'vehicle', 'user'])
            ->orderByDesc('usage_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.fuel.balance-show', [
            'transactions' => $transactions,
            'capacity' => $this->balance->fuelType
                ? FuelLedgerService::depositCapacity($this->balance->fuelType)
                : 0,
        ]);
    }
}
