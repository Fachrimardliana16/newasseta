<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[Layout('layouts.app')]
#[Title('Verifikasi SPJ Kas Kecil')]
class SpjVerificationIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    public ?string $verifyingId = null;

    public $spjReceipt = null;

    public $spjRequestDocument = null;

    public string $verificationNote = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('verify_petty_cash::expense'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'category'], true)) {
            $this->resetPage();
        }
    }

    public function openVerify(string $id): void
    {
        abort_unless(auth()->user()?->can('verify_petty_cash::expense'), 403);

        $expense = PettyCashExpense::query()->findOrFail($id);
        abort_unless($expense->isBon(), 403);

        $this->verifyingId = (string) $expense->getKey();
        $this->spjReceipt = null;
        $this->spjRequestDocument = null;
        $this->verificationNote = '';
        $this->resetValidation();
    }

    public function cancelVerify(): void
    {
        $this->verifyingId = null;
        $this->spjReceipt = null;
        $this->spjRequestDocument = null;
        $this->verificationNote = '';
        $this->resetValidation();
    }

    public function submitVerify(): void
    {
        $user = auth()->user();
        abort_unless($user?->can('verify_petty_cash::expense'), 403);
        abort_if($this->verifyingId === null, 403);

        $expense = PettyCashExpense::query()->findOrFail($this->verifyingId);
        abort_unless($expense->isBon(), 403);

        $this->validate([
            'spjReceipt' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'spjRequestDocument' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'verificationNote' => ['nullable', 'string', 'max:1000'],
        ], [
            'spjReceipt.required' => 'Foto nota/bukti/struk wajib diunggah.',
            'spjRequestDocument.required' => 'Form permintaan yang disetujui wajib diunggah.',
        ]);

        $storedReceipt = null;
        $storedDocument = null;

        try {
            $storedReceipt = ImageUpload::store($this->spjReceipt, 'petty-cash/spj', 'local', 1800);
            $storedDocument = $this->spjRequestDocument->store('petty-cash/spj', 'local');

            PettyCashLedgerService::verifyExpense($expense, [
                'spj_receipt' => $storedReceipt,
                'spj_request_document' => $storedDocument,
                'verification_note' => $this->verificationNote,
            ], $user);

            AdminActivity::log('verified', 'SPJ kas kecil diverifikasi', $expense, [
                'expense_number' => $expense->expense_number,
                'amount' => $expense->amount,
            ]);
        } catch (ValidationException $exception) {
            $this->cleanup($storedReceipt, $storedDocument);

            foreach ($exception->errors() as $key => $messages) {
                $this->addError('verificationNote', $messages[0]);
            }

            return;
        } catch (Throwable $exception) {
            $this->cleanup($storedReceipt, $storedDocument);

            throw $exception;
        }

        $this->cancelVerify();

        $this->flashType = 'success';
        $this->flashMessage = 'SPJ '.$expense->expense_number.' berhasil diverifikasi.';
    }

    public function render()
    {
        $query = PettyCashExpense::query()
            ->with(['category', 'user'])
            ->where('status', PettyCashExpense::STATUS_BON)
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('expense_number', 'like', $term)
                    ->orWhere('recipient', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->when($this->category !== '', fn ($query) => $query->where('category_id', $this->category));

        $bonTotal = (float) (clone $query)->sum('amount');
        $expenses = $query->orderBy('date')->orderBy('id')->paginate(10);

        $verifyingExpense = $this->verifyingId !== null
            ? PettyCashExpense::query()->with(['category', 'user'])->find($this->verifyingId)
            : null;

        return view('livewire.petty-cash.spj-verification-index', [
            'expenses' => $expenses,
            'categories' => PettyCashCategory::query()->orderBy('name')->get(),
            'bonTotal' => $bonTotal,
            'verifyingExpense' => $verifyingExpense,
        ]);
    }

    private function cleanup(?string $receipt, ?string $document): void
    {
        foreach ([$receipt, $document] as $path) {
            if ($path !== null) {
                Storage::disk('local')->delete($path);
            }
        }
    }
}
