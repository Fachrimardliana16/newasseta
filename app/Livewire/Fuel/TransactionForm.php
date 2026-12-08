<?php

namespace App\Livewire\Fuel;

use App\Models\Fuel;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Services\Fuel\FuelLedgerService;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
#[Title('Form Transaksi BBM')]
class TransactionForm extends Component
{
    use WithFileUploads;

    public ?FuelTransaction $transaction = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $receiptUpload = null;

    public $invoiceUpload = null;

    public bool $removeExistingReceipt = false;

    public bool $removeExistingInvoice = false;

    public function mount(?FuelTransaction $transaction = null): void
    {
        $this->transaction = $transaction?->exists ? $transaction : null;

        abort_unless(
            auth()->user()?->can($this->transaction ? 'update_fuel::transaction' : 'create_fuel::transaction'),
            403,
        );

        $this->form = [
            'fuel_type_id' => $this->transaction?->fuel_type_id ?? '',
            'fuel_id' => $this->transaction?->fuel_id ?? '',
            'fuel_vehicle_id' => $this->transaction?->fuel_vehicle_id ?? '',
            'usage_date' => $this->transaction?->usage_date?->format('Y-m-d') ?? Wib::now()->toDateString(),
            'amount' => $this->transaction?->amount ?? '',
            'volume' => $this->transaction?->volume ?? '',
            'usage_description' => $this->transaction?->usage_description ?? '',
            'fuel_receipt' => $this->transaction?->fuel_receipt,
            'invoice' => $this->transaction?->invoice,
        ];

        if (! $this->transaction && ($vehicleId = request()->query('vehicle'))) {
            $vehicle = FuelVehicle::query()->whereKey((int) $vehicleId)->first();

            if ($vehicle && $vehicle->is_active) {
                $this->form['fuel_type_id'] = $vehicle->fuel_type_id ?? '';
                $this->form['fuel_vehicle_id'] = $vehicle->getKey();
            }
        }
    }

    public function updatedFormFuelTypeId(): void
    {
        $this->form['fuel_id'] = '';
        $this->form['fuel_vehicle_id'] = '';
        $this->form['volume'] = '';
        $this->resetValidation(['form.fuel_id', 'form.fuel_vehicle_id']);
    }

    public function updatedFormFuelId(): void
    {
        $this->syncVolume();
        $this->resetValidation('form.fuel_id');
    }

    public function updatedFormAmount(): void
    {
        $this->syncVolume();
    }

    public function removeReceipt(): void
    {
        $this->removeExistingReceipt = (bool) $this->form['fuel_receipt'];
        $this->form['fuel_receipt'] = null;
        $this->receiptUpload = null;
    }

    public function removeInvoice(): void
    {
        $this->removeExistingInvoice = (bool) $this->form['invoice'];
        $this->form['invoice'] = null;
        $this->invoiceUpload = null;
    }

    public function save()
    {
        abort_unless(
            auth()->user()?->can($this->transaction ? 'update_fuel::transaction' : 'create_fuel::transaction'),
            403,
        );

        $fuelTypeId = (int) ($this->form['fuel_type_id'] ?? 0);
        $balance = $fuelTypeId > 0 ? FuelLedgerService::latestBalance($fuelTypeId) : null;
        $available = (float) ($balance?->remaining_balance ?? 0);

        if ($this->transaction && (int) $this->transaction->fuel_type_id === $fuelTypeId) {
            $available += (float) $this->transaction->amount;
        }

        if (! $balance || $available <= 0) {
            $this->addError('form.fuel_type_id', 'Transaksi tidak dapat disimpan karena belum ada deposit atau saldo jenis BBM ini.');

            return;
        }

        $rules = [
            'form.fuel_type_id' => ['required', 'integer', 'exists:fuel_types,id'],
            'form.fuel_id' => ['required', 'integer', 'exists:fuels,id'],
            'form.fuel_vehicle_id' => ['required', 'integer', 'exists:fuel_vehicles,id'],
            'form.usage_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.amount' => ['required', 'numeric', 'min:1'],
            'form.usage_description' => ['required', 'string', 'min:10', 'max:1000'],
            'receiptUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'invoiceUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        $this->validate($rules, [
            'form.fuel_type_id.required' => 'Pilih jenis BBM.',
            'form.fuel_id.required' => 'Pilih produk BBM.',
            'form.fuel_vehicle_id.required' => 'Pilih kendaraan.',
            'form.usage_date.before_or_equal' => 'Tanggal penggunaan tidak boleh melewati hari ini.',
            'form.amount.required' => 'Jumlah penggunaan wajib diisi.',
            'form.usage_description.required' => 'Keterangan penggunaan wajib diisi.',
            'form.usage_description.min' => 'Keterangan penggunaan minimal 10 karakter.',
        ]);

        $storedReceipt = null;
        $storedInvoice = null;
        $oldReceipt = $this->form['fuel_receipt'] ?? null;
        $oldInvoice = $this->form['invoice'] ?? null;

        try {
            if ($this->receiptUpload) {
                $storedReceipt = ImageUpload::store($this->receiptUpload, 'fuel/receipts', 'public', 1800);
            }

            if ($this->invoiceUpload) {
                $storedInvoice = ImageUpload::store($this->invoiceUpload, 'fuel/invoices', 'public', 1800);
            }

            $data = [
                'fuel_type_id' => $this->form['fuel_type_id'],
                'fuel_id' => $this->form['fuel_id'],
                'fuel_vehicle_id' => $this->form['fuel_vehicle_id'],
                'usage_date' => $this->form['usage_date'],
                'amount' => $this->form['amount'],
                'usage_description' => $this->form['usage_description'],
                'fuel_receipt' => $storedReceipt ?? ($this->removeExistingReceipt ? null : $oldReceipt),
                'invoice' => $storedInvoice ?? ($this->removeExistingInvoice ? null : $oldInvoice),
            ];

            if ($this->transaction) {
                $transaction = FuelLedgerService::updateTransaction($this->transaction, $data);
                $message = 'Transaksi BBM berhasil diperbarui.';
                $action = 'updated';
            } else {
                $transaction = FuelLedgerService::createTransaction($data, auth()->user());
                $message = 'Transaksi BBM berhasil dicatat.';
                $action = 'created';
            }
        } catch (ValidationException $exception) {
            if ($storedReceipt) {
                Storage::disk('public')->delete($storedReceipt);
            }

            if ($storedInvoice) {
                Storage::disk('public')->delete($storedInvoice);
            }

            foreach ($exception->errors() as $key => $messages) {
                $field = str_starts_with($key, 'form.') ? $key : 'form.'.$key;
                $this->addError($field, $messages[0]);
            }

            return;
        } catch (Throwable $exception) {
            if ($storedReceipt) {
                Storage::disk('public')->delete($storedReceipt);
            }

            if ($storedInvoice) {
                Storage::disk('public')->delete($storedInvoice);
            }

            throw $exception;
        }

        if ($oldReceipt && ($storedReceipt || $this->removeExistingReceipt)) {
            Storage::disk('public')->delete($oldReceipt);
        }

        if ($oldInvoice && ($storedInvoice || $this->removeExistingInvoice)) {
            Storage::disk('public')->delete($oldInvoice);
        }

        AdminActivity::log($action, 'Transaksi BBM '.$action, $transaction, [
            'amount' => $transaction->amount,
            'fuel_type_id' => $transaction->fuel_type_id,
            'license_plate' => $transaction->license_plate,
        ]);

        session()->flash('status', $message);

        return redirect()->route('app.fuel.transactions.show', $transaction);
    }

    public function render()
    {
        $fuelTypes = FuelType::query()
            ->where(function ($query): void {
                $query->where('is_active', true);

                if ($this->transaction) {
                    $query->orWhere('id', $this->transaction->fuel_type_id);
                }
            })
            ->orderBy('name')
            ->get();

        $fuels = $this->form['fuel_type_id'] !== ''
            ? Fuel::query()
                ->where('fuel_type_id', $this->form['fuel_type_id'])
                ->where(function ($query): void {
                    $query->where('is_active', true);

                    if ($this->transaction) {
                        $query->orWhere('id', $this->transaction->fuel_id);
                    }
                })
                ->orderBy('name')
                ->get()
            : collect();

        $vehicles = $this->form['fuel_type_id'] !== ''
            ? FuelVehicle::query()
                ->with('vehicleType')
                ->where(function ($query): void {
                    $query->where('is_active', true);

                    if ($this->transaction) {
                        $query->orWhere('id', $this->transaction->fuel_vehicle_id);
                    }
                })
                ->where(function ($query): void {
                    $query->whereNull('fuel_type_id')
                        ->orWhere('fuel_type_id', $this->form['fuel_type_id']);

                    if ($this->transaction) {
                        $query->orWhere('id', $this->transaction->fuel_vehicle_id);
                    }
                })
                ->orderBy('license_plate')
                ->get()
            : collect();

        $selectedFuel = $this->form['fuel_id'] !== ''
            ? $fuels->firstWhere('id', (int) $this->form['fuel_id'])
            : null;

        $selectedBalance = $this->form['fuel_type_id'] !== ''
            ? FuelLedgerService::latestBalance((int) $this->form['fuel_type_id'])
            : null;

        // An edited transaction is currently already deducted from its balance.
        // Its existing amount is available again while recalculating.
        $availableBalance = (float) ($selectedBalance?->remaining_balance ?? 0);

        if ($this->transaction && (int) $this->transaction->fuel_type_id === (int) $this->form['fuel_type_id']) {
            $availableBalance += (float) $this->transaction->amount;
        }

        return view('livewire.fuel.transaction-form', [
            'fuelTypes' => $fuelTypes,
            'fuels' => $fuels,
            'vehicles' => $vehicles,
            'selectedFuel' => $selectedFuel,
            'availableBalance' => $availableBalance,
            'selectedBalance' => $selectedBalance,
        ]);
    }

    private function syncVolume(): void
    {
        $fuel = Fuel::query()->find($this->form['fuel_id'] ?? null);
        $amount = (float) ($this->form['amount'] ?? 0);

        $this->form['volume'] = $fuel && (float) $fuel->price > 0 && $amount > 0
            ? round($amount / (float) $fuel->price, 2)
            : '';
    }
}
