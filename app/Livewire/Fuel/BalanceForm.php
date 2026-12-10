<?php

namespace App\Livewire\Fuel;

use App\Models\FuelBalance;
use App\Models\FuelType;
use App\Services\Fuel\FuelLedgerService;
use App\Support\AdminActivity;
use App\Support\Wib;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Form Deposit BBM')]
class BalanceForm extends Component
{
    #[Locked]
    public ?FuelBalance $balance = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public function mount(?FuelBalance $balance = null): void
    {
        $this->balance = $balance?->exists ? $balance : null;

        abort_unless(
            auth()->user()?->can($this->balance ? 'update_fuel::balance' : 'create_fuel::balance'),
            403,
        );

        $this->form = [
            'fuel_type_id' => $this->balance?->fuel_type_id ?? '',
            'date' => $this->balance?->date?->format('Y-m-d') ?? Wib::now()->toDateString(),
            'deposit_amount' => $this->balance?->deposit_amount ?? '',
        ];
    }

    public function updatedFormFuelTypeId(): void
    {
        if ($this->balance) {
            return;
        }

        $fuelType = FuelType::query()->find($this->form['fuel_type_id'] ?? null);

        if ($fuelType) {
            $capacity = FuelLedgerService::depositCapacity($fuelType);
            $this->form['deposit_amount'] = $capacity !== null && $capacity > 0 ? $capacity : '';
        }
    }

    public function save()
    {
        abort_unless(
            auth()->user()?->can($this->balance ? 'update_fuel::balance' : 'create_fuel::balance'),
            403,
        );

        $rules = [
            'form.fuel_type_id' => ['required', 'integer', 'exists:fuel_types,id'],
            'form.date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.deposit_amount' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:1'],
        ];

        $this->validate($rules, [
            'form.fuel_type_id.required' => 'Pilih jenis BBM terlebih dahulu.',
            'form.date.before_or_equal' => 'Tanggal deposit tidak boleh melewati hari ini.',
            'form.deposit_amount.required' => 'Jumlah deposit wajib diisi.',
            'form.deposit_amount.min' => 'Jumlah deposit harus lebih besar dari nol.',
        ]);

        try {
            if ($this->balance) {
                FuelLedgerService::updateDeposit($this->balance, $this->form);
                $message = 'Deposit berhasil diperbarui.';
                $action = 'updated';
            } else {
                $balance = FuelLedgerService::createDeposit($this->form, auth()->user());
                $message = 'Deposit berhasil dicatat.';
                $action = 'created';
                $this->balance = $balance;
            }
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $key => $messages) {
                $this->addError('form.'.$key, $messages[0]);
            }

            return;
        }

        AdminActivity::log($action, 'Deposit BBM '.$action, $this->balance, $this->form);

        session()->flash('status', $message);

        return redirect()->route('app.fuel.balances.show', $this->balance);
    }

    public function render()
    {
        $fuelTypes = FuelType::query()
            ->where(function ($query): void {
                $query->where('is_active', true);

                if ($this->balance) {
                    $query->orWhere('id', $this->balance->fuel_type_id);
                }
            })
            ->orderBy('name')
            ->get();

        $selectedType = $this->form['fuel_type_id'] !== ''
            ? FuelType::query()->find($this->form['fuel_type_id'])
            : null;

        $latest = $selectedType ? FuelLedgerService::latestBalance($selectedType->getKey()) : null;
        $latestRemaining = (float) ($latest?->remaining_balance ?? 0);
        $oldAmount = (float) ($this->balance?->deposit_amount ?? 0);
        $newAmount = (float) ($this->form['deposit_amount'] ?: 0);
        $projectedRemaining = max(0, $latestRemaining - ($this->balance ? $oldAmount : 0) + $newAmount);
        $capacity = $selectedType ? FuelLedgerService::depositCapacity($selectedType, $latestRemaining) : 0;
        $editableCapacity = $this->balance
            ? ($capacity === null ? null : $oldAmount + $capacity)
            : $capacity;

        return view('livewire.fuel.balance-form', [
            'fuelTypes' => $fuelTypes,
            'selectedType' => $selectedType,
            'latestRemaining' => $latestRemaining,
            'projectedRemaining' => $projectedRemaining,
            'capacity' => $capacity,
            'editableCapacity' => $editableCapacity,
        ]);
    }
}
