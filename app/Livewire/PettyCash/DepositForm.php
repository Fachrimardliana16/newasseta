<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashDeposit;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Form Pengisian Kas Kecil')]
class DepositForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?PettyCashDeposit $deposit = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $receiptUpload = null;

    public bool $removeExistingReceipt = false;

    public function mount(?PettyCashDeposit $deposit = null): void
    {
        $this->deposit = $deposit?->exists ? $deposit : null;

        abort_unless(
            auth()->user()?->can($this->deposit ? 'update_petty_cash::deposit' : 'create_petty_cash::deposit'),
            403,
        );

        $this->form = [
            'date' => $this->deposit?->date?->format('Y-m-d') ?? Wib::now()->toDateString(),
            'amount' => $this->deposit?->amount ?? '',
            'description' => $this->deposit?->description ?? '',
            'receipt' => $this->deposit?->receipt,
        ];
    }

    public function removeReceipt(): void
    {
        $this->removeExistingReceipt = (bool) $this->form['receipt'];
        $this->form['receipt'] = null;
        $this->receiptUpload = null;
    }

    public function save()
    {
        abort_unless(
            auth()->user()?->can($this->deposit ? 'update_petty_cash::deposit' : 'create_petty_cash::deposit'),
            403,
        );

        $this->validate([
            'form.date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.amount' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:1'],
            'form.description' => ['nullable', 'string', 'max:1000'],
            'receiptUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'form.date.before_or_equal' => 'Tanggal tidak boleh melewati hari ini.',
            'form.amount.min' => 'Nominal pengisian harus lebih besar dari nol.',
        ]);

        $oldReceipt = $this->form['receipt'] ?? null;
        $storedReceipt = null;

        try {
            if ($this->receiptUpload) {
                $storedReceipt = ImageUpload::store($this->receiptUpload, 'petty-cash/deposits', 'public', 1800);
            }

            $data = [
                'date' => $this->form['date'],
                'amount' => $this->form['amount'],
                'description' => $this->form['description'],
                'receipt' => $storedReceipt ?? ($this->removeExistingReceipt ? null : $oldReceipt),
            ];

            if ($this->deposit) {
                $deposit = PettyCashLedgerService::updateDeposit($this->deposit, $data);
                $message = 'Pengisian kas berhasil diperbarui.';
                $action = 'updated';
            } else {
                $deposit = PettyCashLedgerService::createDeposit($data, auth()->user());
                $message = 'Pengisian kas berhasil dicatat.';
                $action = 'created';
            }
        } catch (ValidationException $exception) {
            if ($storedReceipt) {
                Storage::disk('public')->delete($storedReceipt);
            }

            foreach ($exception->errors() as $key => $messages) {
                $this->addError('form.'.$key, $messages[0]);
            }

            return;
        }

        if ($oldReceipt && ($storedReceipt || $this->removeExistingReceipt)) {
            Storage::disk('public')->delete($oldReceipt);
        }

        AdminActivity::log($action, 'Pengisian kas kecil '.$action, $deposit, [
            'deposit_number' => $deposit->deposit_number,
            'amount' => $deposit->amount,
        ]);

        session()->flash('status', $message);

        return redirect()->route('app.petty-cash.deposits.index');
    }

    public function render()
    {
        $balance = PettyCashLedgerService::balance();
        $oldAmount = (float) ($this->deposit?->amount ?? 0);
        $newAmount = (float) ($this->form['amount'] ?: 0);
        $projected = $balance - ($this->deposit ? $oldAmount : 0) + $newAmount;
        $capacity = PettyCashLedgerService::depositCapacity($oldAmount);

        return view('livewire.petty-cash.deposit-form', [
            'balance' => $balance,
            'projected' => $projected,
            'capacity' => $capacity,
        ]);
    }
}
