<?php

namespace App\Livewire\Fuel;

use App\Models\DeletedFuelTransaction;
use App\Models\FuelTransaction;
use App\Models\FuelVehicle;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Detail Kendaraan BBM')]
class VehicleShow extends Component
{
    use WithPagination;

    #[Locked]
    public FuelVehicle $vehicle;

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $end_date = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(FuelVehicle $vehicle): void
    {
        abort_unless(auth()->user()?->can('view_fuel::vehicle'), 403);

        $this->vehicle = $vehicle->load(['vehicleType', 'fuelType']);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['start_date', 'end_date'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset('start_date', 'end_date');
        $this->resetPage();
    }

    public function delete(): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::vehicle'), 403);

        $used = $this->vehicle->transactions()->withTrashed()->exists()
            || DeletedFuelTransaction::query()->where('fuel_vehicle_id', $this->vehicle->getKey())->exists();

        if ($used) {
            $this->flashType = 'error';
            $this->flashMessage = 'Kendaraan tidak bisa dihapus karena memiliki riwayat transaksi. Nonaktifkan saja.';

            return;
        }

        $snapshot = $this->vehicle->only(['license_plate', 'owner', 'vehicle_type_id', 'fuel_type_id']);
        $this->vehicle->delete();
        AdminActivity::log('deleted', 'Kendaraan BBM dihapus', $this->vehicle, $snapshot);

        session()->flash('status', 'Kendaraan berhasil dihapus.');

        $this->redirectRoute('app.fuel.vehicles.index');
    }

    public function render()
    {
        $base = FuelTransaction::query()
            ->where('fuel_vehicle_id', $this->vehicle->getKey())
            ->when($this->start_date !== '', fn ($query) => $query->whereDate('usage_date', '>=', $this->start_date))
            ->when($this->end_date !== '', fn ($query) => $query->whereDate('usage_date', '<=', $this->end_date));

        $stats = (clone $base)
            ->selectRaw('count(*) as transactions_count, coalesce(sum(amount), 0) as amount_total, coalesce(sum(volume), 0) as volume_total')
            ->first();

        $transactions = (clone $base)
            ->with(['fuel', 'fuelType', 'user'])
            ->orderByDesc('usage_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.fuel.vehicle-show', [
            'transactions' => $transactions,
            'stats' => $stats,
            'lastTransaction' => FuelTransaction::query()
                ->where('fuel_vehicle_id', $this->vehicle->getKey())
                ->latest('usage_date')
                ->first(),
        ]);
    }
}
