<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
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
#[Title('Form Pengeluaran Kas Kecil')]
class ExpenseForm extends Component
{
    use WithFileUploads;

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

        $this->validate([
            'form.date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.category_id' => ['required', 'integer', 'exists:petty_cash_categories,id'],
            'form.amount' => ['required', 'numeric', 'min:1'],
            'form.recipient' => ['required', 'string', 'max:255'],
            'form.description' => ['required', 'string', 'min:10', 'max:1000'],
            'receiptUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'documentUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'form.date.before_or_equal' => 'Tanggal tidak boleh melewati hari ini.',
            'form.category_id.required' => 'Kategori wajib dipilih.',
            'form.amount.min' => 'Nominal pengeluaran harus lebih besar dari nol.',
            'form.recipient.required' => 'Penerima wajib diisi.',
            'form.description.required' => 'Keterangan wajib diisi.',
            'form.description.min' => 'Keterangan minimal 10 karakter.',
        ]);

        $oldReceipt = $this->form['receipt'] ?? null;
        $oldDocument = $this->form['request_document'] ?? null;
        $storedReceipt = null;
        $storedDocument = null;

        try {
            if ($this->receiptUpload) {
                $storedReceipt = ImageUpload::store($this->receiptUpload, 'petty-cash/receipts', 'public', 1800);
            }

            if ($this->documentUpload) {
                $storedDocument = ImageUpload::store($this->documentUpload, 'petty-cash/documents', 'public', 1800);
            }

            $data = [
                'date' => $this->form['date'],
                'category_id' => $this->form['category_id'],
                'amount' => $this->form['amount'],
                'recipient' => $this->form['recipient'],
                'description' => $this->form['description'],
                'receipt' => $storedReceipt ?? ($this->removeExistingReceipt ? null : $oldReceipt),
                'request_document' => $storedDocument ?? ($this->removeExistingDocument ? null : $oldDocument),
            ];

            if ($this->expense) {
                $expense = PettyCashLedgerService::updateExpense($this->expense, $data);
                $message = 'Pengeluaran kas kecil berhasil diperbarui.';
                $action = 'updated';
            } else {
                $expense = PettyCashLedgerService::createExpense($data, auth()->user());
                $message = 'Pengeluaran kas kecil berhasil dicatat.';
                $action = 'created';
            }
        } catch (ValidationException $exception) {
            if ($storedReceipt) {
                Storage::disk('public')->delete($storedReceipt);
            }

            if ($storedDocument) {
                Storage::disk('public')->delete($storedDocument);
            }

            foreach ($exception->errors() as $key => $messages) {
                $this->addError('form.'.$key, $messages[0]);
            }

            return;
        } catch (Throwable $exception) {
            if ($storedReceipt) {
                Storage::disk('public')->delete($storedReceipt);
            }

            if ($storedDocument) {
                Storage::disk('public')->delete($storedDocument);
            }

            throw $exception;
        }

        if ($oldReceipt && ($storedReceipt || $this->removeExistingReceipt)) {
            Storage::disk('public')->delete($oldReceipt);
        }

        if ($oldDocument && ($storedDocument || $this->removeExistingDocument)) {
            Storage::disk('public')->delete($oldDocument);
        }

        AdminActivity::log($action, 'Pengeluaran kas kecil '.$action, $expense, [
            'expense_number' => $expense->expense_number,
            'amount' => $expense->amount,
        ]);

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
