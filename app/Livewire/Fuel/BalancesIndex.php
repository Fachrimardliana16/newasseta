<?php

namespace App\Livewire\Fuel;

use App\Models\FuelBalance;
use App\Models\FuelType;
use App\Services\Fuel\FuelLedgerService;
use App\Services\LowBalanceService;
use App\Support\AdminActivity;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Saldo Bahan Bakar')]
class BalancesIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $fuel_type = '';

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

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_fuel::balance'), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array($this->perPage, [10, 25, 50], true)) {
            $this->perPage = 10;
        }

        if (in_array($property, ['q', 'fuel_type', 'start_date', 'end_date', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['date', 'deposit_amount', 'remaining_balance', 'created_at'], true)) {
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
        $this->reset('q', 'fuel_type', 'start_date', 'end_date');
        $this->resetPage();
    }

    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::balance'), 403);

        $balance = FuelBalance::query()->findOrFail($id);

        if ($balance->transactions()->exists()) {
            $this->flashType = 'error';
            $this->flashMessage = 'Deposit tidak bisa dihapus karena sudah dipakai oleh transaksi.';

            return;
        }

        $snapshot = $balance->only(['fuel_type_id', 'date', 'deposit_amount', 'remaining_balance']);

        try {
            FuelLedgerService::deleteDeposit($balance);
        } catch (ValidationException $exception) {
            $this->flashType = 'error';
            $this->flashMessage = $exception->errors()['deposit'][0] ?? 'Deposit tidak bisa dihapus.';

            return;
        }

        AdminActivity::log('deleted', 'Deposit BBM dihapus', $balance, $snapshot);

        $this->flashType = 'success';
        $this->flashMessage = 'Deposit berhasil dihapus.';
        $this->resetPage();
    }

    public function render()
    {
        $sort = in_array($this->sort, ['date', 'deposit_amount', 'remaining_balance', 'created_at'], true) ? $this->sort : 'date';
        $direction = $this->direction === 'asc' ? 'asc' : 'desc';
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $base = FuelBalance::query()
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->whereHas('fuelType', fn ($query) => $query->where('name', 'like', $term))
                        ->orWhereHas('user', function ($query) use ($term): void {
                            $query->where('firstname', 'like', $term)
                                ->orWhere('lastname', 'like', $term)
                                ->orWhere('username', 'like', $term);
                        });
                });
            })
            ->when($this->fuel_type !== '', fn ($query) => $query->where('fuel_type_id', $this->fuel_type))
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('date', '<=', $this->end_date));

        $stats = (clone $base)
            ->selectRaw('count(*) as deposits_count, coalesce(sum(deposit_amount), 0) as deposits_total')
            ->first();

        $balances = (clone $base)
            ->with(['fuelType', 'user'])
            ->withCount('transactions')
            ->withSum('transactions', 'amount')
            ->orderBy($sort, $direction)
            ->paginate($perPage);

        $fuelTypes = FuelType::query()->orderBy('name')->get();
        $latestByType = $fuelTypes->mapWithKeys(fn (FuelType $type): array => [
            $type->getKey() => FuelLedgerService::latestBalance($type->getKey()),
        ]);

        return view('livewire.fuel.balances-index', [
            'balances' => $balances,
            'stats' => $stats,
            'fuelTypes' => $fuelTypes,
            'latestByType' => $latestByType,
            'lowBalances' => app(LowBalanceService::class)->fuelAlerts(),
        ]);
    }
}
