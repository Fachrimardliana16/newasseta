<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashDeposit;
use App\Services\Fuel\PettyCashLedgerService;
use App\Services\LowBalanceService;
use App\Support\AdminActivity;
use Illuminate\Validation\ValidationException;
use App\Livewire\Concerns\HandlesPageSelection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Pengisian Kas Kecil')]
class DepositsIndex extends Component
{
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $end_date = '';

    #[Url]
    public string $sort = 'date';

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

    public string $bulkPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_petty_cash::deposit'), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array($this->perPage, [10, 25, 50], true)) {
            $this->perPage = 10;
        }

        if (in_array($property, ['q', 'start_date', 'end_date', 'perPage'], true)) {
            $this->clearSelection();
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['date', 'amount', 'created_at'], true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'desc';
        }

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'start_date', 'end_date');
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

    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::deposit'), 403);

        $deposit = PettyCashDeposit::query()->findOrFail($id);

        try {
            PettyCashLedgerService::deleteDeposit($deposit);
        } catch (ValidationException $exception) {
            $this->flashType = 'error';
            $this->flashMessage = $exception->errors()['deposit'][0] ?? 'Pengisian kas tidak bisa dihapus.';

            return;
        }

        AdminActivity::log('deleted', 'Pengisian kas kecil dihapus', $deposit, [
            'deposit_number' => $deposit->deposit_number,
            'amount' => $deposit->amount,
        ]);

        $this->flashType = 'success';
        $this->flashMessage = 'Pengisian kas berhasil dihapus.';
        $this->resetPage();
    }

    public function requestBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::deposit'), 403);
        abort_if($this->selected === [], 403);

        $this->bulkPassword = '';
        $this->bulkOpen = true;
        $this->resetValidation('bulkPassword');
    }

    public function cancelBulkDelete(): void
    {
        $this->bulkOpen = false;
        $this->bulkPassword = '';
        $this->resetValidation('bulkPassword');
    }

    public function confirmBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_petty_cash::deposit'), 403);

        $this->validate([
            'bulkPassword' => ['required', 'current_password'],
        ], [
            'bulkPassword.required' => 'Password wajib diisi.',
            'bulkPassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $deleted = 0;
        $skipped = 0;

        foreach (PettyCashDeposit::query()->whereIn('id', $this->selected)->get() as $deposit) {
            try {
                PettyCashLedgerService::deleteDeposit($deposit);
                $deleted++;
            } catch (ValidationException) {
                $skipped++;
            }
        }

        $this->cancelBulkDelete();
        $this->clearSelection();
        $this->resetPage();
        $this->flashType = $skipped > 0 ? 'error' : 'success';
        $this->flashMessage = $deleted.' pengisian kas dihapus'.($skipped > 0 ? ', '.$skipped.' dilewati karena saldo akan negatif.' : '.');
    }

    public function render()
    {
        $sort = in_array($this->sort, ['date', 'amount', 'created_at'], true) ? $this->sort : 'date';
        $direction = $this->direction === 'asc' ? 'asc' : 'desc';
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $base = PettyCashDeposit::query()
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('deposit_number', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('user', function ($query) use ($term): void {
                            $query->where('firstname', 'like', $term)
                                ->orWhere('lastname', 'like', $term)
                                ->orWhere('username', 'like', $term);
                        });
                });
            })
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('date', '<=', $this->end_date));

        $stats = (clone $base)
            ->selectRaw('count(*) as deposits_count, coalesce(sum(amount), 0) as amount_total')
            ->first();

        $deposits = (clone $base)
            ->with('user')
            ->orderBy($sort, $direction)
            ->paginate($perPage);

        $this->pageIds = $deposits->getCollection()
            ->map(fn (PettyCashDeposit $deposit): string => (string) $deposit->getKey())
            ->all();

        return view('livewire.petty-cash.deposits-index', [
            'deposits' => $deposits,
            'stats' => $stats,
            'balance' => PettyCashLedgerService::balance(),
            'lowBalances' => app(LowBalanceService::class)->pettyCashAlerts(),
        ]);
    }
}
