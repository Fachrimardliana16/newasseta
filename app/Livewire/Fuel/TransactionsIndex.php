<?php

namespace App\Livewire\Fuel;

use App\Livewire\Concerns\DispatchesAppNotifications;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Services\Fuel\FuelLedgerService;
use App\Services\LowBalanceService;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Livewire\Concerns\HandlesPageSelection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[Layout('layouts.app')]
#[Title('Transaksi BBM')]
class TransactionsIndex extends Component
{
    use DispatchesAppNotifications;
    use WithFileUploads;
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $fuel_type = '';

    #[Url]
    public string $vehicle = '';

    #[Url]
    public string $vehicle_type = '';

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $end_date = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $sort = 'usage_date';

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

    #[Locked]
    public ?string $deletingId = null;

    public string $deletingNumber = '';

    public string $deleteReason = '';

    public string $deletePassword = '';

    public bool $deleteOpen = false;

    #[Url(as: 'verify')]
    #[Locked]
    public ?string $verifyingId = null;

    public $spjReceipt = null;

    public $spjRequestDocument = null;

    public string $verificationNote = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_fuel_transactions'), 403);

        if ($this->status !== '' && ! array_key_exists($this->status, FuelTransaction::STATUSES)) {
            $this->status = '';
        }
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array($this->perPage, [10, 25, 50], true)) {
            $this->perPage = 10;
        }

        if ($property === 'status' && $this->status !== '' && ! array_key_exists($this->status, FuelTransaction::STATUSES)) {
            $this->status = '';
        }

        if (in_array($property, ['q', 'fuel_type', 'vehicle', 'vehicle_type', 'start_date', 'end_date', 'status', 'perPage'], true)) {
            $this->clearSelection();
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['transaction_number', 'usage_date', 'amount', 'volume', 'created_at'], true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'desc';
        }

        $this->clearSelection();
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'fuel_type', 'vehicle', 'vehicle_type', 'start_date', 'end_date', 'status');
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
        abort_unless(auth()->user()?->can('delete_fuel::transaction'), 403);

        $transaction = FuelTransaction::query()->findOrFail($id);
        $this->deletingId = (string) $transaction->getKey();
        $this->deletingNumber = (string) ($transaction->transaction_number ?: '#'.$transaction->getKey());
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

        if ($this->deletingId === null) {
            return;
        }

        $transaction = FuelTransaction::query()->findOrFail($this->deletingId);
        $number = $transaction->transaction_number;
        FuelLedgerService::deleteTransaction($transaction, auth()->user(), $this->deleteReason);
        AdminActivity::log('deleted', 'Transaksi BBM dihapus', $transaction, [
            'transaction_number' => $number,
            'reason' => $this->deleteReason,
        ]);

        $this->cancelDelete();
        $this->resetPage();
        $this->notify('Transaksi '.($number ?: '#'.$transaction->getKey()).' dihapus dan saldo dikembalikan.');
    }

    public function requestBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::transaction'), 403);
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
        abort_unless(auth()->user()?->can('delete_fuel::transaction'), 403);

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

        foreach (FuelTransaction::query()->whereIn('id', $this->selected)->get() as $transaction) {
            FuelLedgerService::deleteTransaction($transaction, auth()->user(), $this->bulkReason);
            AdminActivity::log('deleted', 'Transaksi BBM dihapus massal', $transaction, [
                'reason' => $this->bulkReason,
            ]);
            $deleted++;
        }

        $this->cancelBulkDelete();
        $this->clearSelection();
        $this->resetPage();
        $this->notify($deleted.' transaksi dihapus dan saldo sudah dikembalikan.');
    }

    public function openVerify(string $id): void
    {
        abort_unless(auth()->user()?->can('verify_fuel::transaction'), 403);

        $transaction = FuelTransaction::query()->findOrFail($id);
        abort_unless($transaction->isBon(), 403);

        $this->verifyingId = (string) $transaction->getKey();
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
        abort_unless($user?->can('verify_fuel::transaction'), 403);
        abort_if($this->verifyingId === null, 403);

        $transaction = FuelTransaction::query()->findOrFail($this->verifyingId);
        abort_unless($transaction->isBon(), 403);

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
            $storedReceipt = ImageUpload::store($this->spjReceipt, 'fuel/spj', 'local', 1800);
            $storedDocument = $this->spjRequestDocument->store('fuel/spj', 'local');

            FuelLedgerService::verifyTransaction($transaction, [
                'spj_receipt' => $storedReceipt,
                'spj_request_document' => $storedDocument,
                'verification_note' => $this->verificationNote,
            ], $user);

            AdminActivity::log('verified', 'SPJ BBM diverifikasi', $transaction, [
                'transaction_number' => $transaction->transaction_number,
                'amount' => $transaction->amount,
            ]);
        } catch (ValidationException $exception) {
            $this->cleanup($storedReceipt, $storedDocument);

            foreach ($exception->errors() as $messages) {
                $this->addError('verificationNote', $messages[0]);
            }

            return;
        } catch (Throwable $exception) {
            $this->cleanup($storedReceipt, $storedDocument);

            throw $exception;
        }

        $this->cancelVerify();
        $this->resetPage();

        $this->notify('SPJ '.$transaction->transaction_number.' berhasil diverifikasi.');
    }

    public function render()
    {
        $sort = in_array($this->sort, ['transaction_number', 'usage_date', 'amount', 'volume', 'created_at'], true) ? $this->sort : 'usage_date';
        $direction = $this->direction === 'asc' ? 'asc' : 'desc';
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;
        $status = array_key_exists($this->status, FuelTransaction::STATUSES) ? $this->status : '';

        $base = FuelTransaction::query()
            ->with(['fuelType', 'fuel', 'vehicle', 'user'])
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('transaction_number', 'like', $term)
                        ->orWhere('license_plate', 'like', $term)
                        ->orWhere('owner', 'like', $term)
                        ->orWhere('usage_description', 'like', $term);
                });
            })
            ->when($this->fuel_type !== '', fn ($query) => $query->where('fuel_type_id', $this->fuel_type))
            ->when($this->vehicle !== '', fn ($query) => $query->where('fuel_vehicle_id', $this->vehicle))
            ->when($this->vehicle_type !== '', fn ($query) => $query->where('fuel_vehicle_type_id', $this->vehicle_type))
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('usage_date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('usage_date', '<=', $this->end_date))
            ->when($status !== '', fn ($query) => $query->where('status', $status));

        $stats = (clone $base)
            ->selectRaw('count(*) as transactions_count, coalesce(sum(amount), 0) as amount_total, coalesce(sum(volume), 0) as volume_total')
            ->first();

        $transactions = (clone $base)->orderBy($sort, $direction)->paginate($perPage);

        $this->pageIds = $transactions->getCollection()
            ->map(fn (FuelTransaction $transaction): string => (string) $transaction->getKey())
            ->all();

        $bonStats = FuelTransaction::query()
            ->where('status', FuelTransaction::STATUS_BON)
            ->selectRaw('count(*) as bon_count, coalesce(sum(amount), 0) as bon_total')
            ->first();

        $canVerify = (bool) auth()->user()?->can('verify_fuel::transaction');
        $verifyingTransaction = $canVerify && $this->verifyingId !== null
            ? FuelTransaction::query()->with(['fuelType', 'fuel', 'vehicle', 'user'])->find($this->verifyingId)
            : null;

        if ($verifyingTransaction !== null && ! $verifyingTransaction->isBon()) {
            $verifyingTransaction = null;
        }

        return view('livewire.fuel.transactions-index', [
            'transactions' => $transactions,
            'stats' => $stats,
            'fuelTypes' => FuelType::query()->orderBy('name')->get(),
            'vehicles' => FuelVehicle::query()->orderBy('license_plate')->get(),
            'vehicleTypes' => FuelVehicleType::query()->orderBy('name')->get(),
            'bonTotal' => (float) ($bonStats->bon_total ?? 0),
            'bonCount' => (int) ($bonStats->bon_count ?? 0),
            'verifyingTransaction' => $verifyingTransaction,
            'lowBalances' => app(LowBalanceService::class)->fuelAlerts(),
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
