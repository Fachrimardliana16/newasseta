<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\Wib;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Form Pengeluaran Kas Kecil')]
class ExpenseForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?PettyCashExpense $expense = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $receiptUpload = null;

    public $documentUpload = null;

    public bool $removeExistingReceipt = false;

    public bool $removeExistingDocument = false;

    public function mount(?PettyCashExpense $expense = null): void
    {
        $this->expense = $expense?->exists ? $expense : null;

        abort_unless(
            auth()->user()?->can($this->expense ? 'update_petty_cash::expense' : 'create_petty_cash::expense'),
            403,
        );

        $this->form = [
            'date' => $this->expense?->date?->format('Y-m-d') ?? Wib::now()->toDateString(),
            'category_id' => $this->expense?->category_id ?? '',
            'amount' => $this->expense?->amount ?? '',
            'recipient' => $this->expense?->recipient ?? '',
            'description' => $this->expense?->description ?? '',
            'receipt' => $this->expense?->receipt,
            'request_document' => $this->expense?->request_document,
        ];
    }

    public function removeReceipt(): void
    {
        $this->removeExistingReceipt = (bool) $this->form['receipt'];
        $this->form['receipt'] = null;
        $this->receiptUpload = null;
    }

    public function removeDocument(): void
    {
        $this->removeExistingDocument = (bool) $this->form['request_document'];
        $this->form['request_document'] = null;
        $this->documentUpload = null;
    }

    public function save()
    {
        abort_unless(
            auth()->user()?->can($this->expense ? 'update_petty_cash::expense' : 'create_petty_cash::expense'),
            403,
        );

        $balance = PettyCashLedgerService::balance();
        $available = $balance + ($this->expense ? (float) $this->expense->amount : 0);

        if ($available <= 0) {
            $this->addError('form.amount', 'Pengeluaran tidak dapat disimpan karena saldo kas kecil kosong. Tambahkan pengisian kas terlebih dahulu.');

            return;
        }

        if ($this->expense && ! $this->expense->isBon()) {
            $this->addError('form.amount', 'Pengeluaran yang sudah SPJ tidak dapat diubah.');

            return;
        }

        $validated = $this->validate([
            'form.date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.category_id' => ['required', 'integer', 'exists:petty_cash_categories,id'],
            'form.amount' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:1'],
            'form.recipient' => ['required', 'string', 'max:255'],
            'form.description' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'form.date.before_or_equal' => 'Tanggal tidak boleh melewati hari ini.',
            'form.category_id.required' => 'Kategori wajib dipilih.',
            'form.amount.min' => 'Nominal pengeluaran harus lebih besar dari nol.',
            'form.recipient.required' => 'Penerima wajib diisi.',
            'form.description.required' => 'Keterangan wajib diisi.',
            'form.description.min' => 'Keterangan minimal 10 karakter.',
        ]);

        $data = [
            'date' => $validated['form']['date'],
            'category_id' => $validated['form']['category_id'],
            'amount' => $validated['form']['amount'],
            'recipient' => $validated['form']['recipient'],
            'description' => $validated['form']['description'],
        ];

        try {
            if ($this->expense) {
                $expense = PettyCashLedgerService::updateExpense($this->expense, $data);
                $message = 'BON kas kecil berhasil diperbarui.';
                $action = 'updated';
            } else {
                $expense = PettyCashLedgerService::createExpense($data, auth()->user());
                $message = 'BON kas kecil berhasil dicatat dan menunggu verifikasi SPJ.';
                $action = 'created';
            }
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $key => $messages) {
                $this->addError('form.'.$key, $messages[0]);
            }

            return;
        }

        session()->flash('status', $message);

        return redirect()->route('app.petty-cash.expenses.show', $expense);
    }

    public function render()
    {
        $categories = PettyCashCategory::query()
            ->where(function ($query): void {
                $query->where('is_active', true);

                if ($this->expense) {
                    $query->orWhere('id', $this->expense->category_id);
                }
            })
            ->orderBy('name')
            ->get();

        $balance = PettyCashLedgerService::balance();
        $available = $balance + ($this->expense ? (float) $this->expense->amount : 0);

        return view('livewire.petty-cash.expense-form', [
            'categories' => $categories,
            'balance' => $balance,
            'available' => $available,
        ]);
    }
}
