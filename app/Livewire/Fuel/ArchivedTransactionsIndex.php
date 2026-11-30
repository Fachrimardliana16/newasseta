<?php

namespace App\Livewire\Fuel;

use App\Models\DeletedFuelTransaction;
use App\Models\FuelType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Arsip Transaksi BBM')]
class ArchivedTransactionsIndex extends Component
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
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_fuel::transaction'), 403);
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

    public function resetFilters(): void
    {
        $this->reset('q', 'fuel_type', 'start_date', 'end_date');
        $this->resetPage();
    }

    public function render()
    {
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $base = DeletedFuelTransaction::query()
            ->with(['user', 'deletedBy', 'vehicle', 'fuel', 'fuelType'])
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('transaction_number', 'like', $term)
                        ->orWhere('license_plate', 'like', $term)
                        ->orWhere('owner', 'like', $term)
                        ->orWhere('deletion_reason', 'like', $term);
                });
            })
            ->when($this->fuel_type !== '', fn ($query) => $query->where('fuel_type_id', $this->fuel_type))
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('usage_date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('usage_date', '<=', $this->end_date));

        $stats = (clone $base)
            ->selectRaw('count(*) as transactions_count, coalesce(sum(amount), 0) as amount_total')
            ->first();

        $transactions = (clone $base)->orderByDesc('deleted_at')->paginate($perPage);

        return view('livewire.fuel.archived-transactions-index', [
            'transactions' => $transactions,
            'stats' => $stats,
            'fuelTypes' => FuelType::query()->orderBy('name')->get(),
        ]);
    }
}
