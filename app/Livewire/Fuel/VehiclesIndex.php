<?php

namespace App\Livewire\Fuel;

use App\Models\DeletedFuelTransaction;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Services\Fuel\FuelVehicleImporter;
use App\Support\AdminActivity;
use App\Support\VehicleSpreadsheetReader;
use App\Livewire\Concerns\HandlesPageSelection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use RuntimeException;
use Throwable;

#[Layout('layouts.app')]
#[Title('Kendaraan BBM')]
class VehiclesIndex extends Component
{
    use WithFileUploads;
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $vehicle_type = '';

    #[Url]
    public string $ownership = '';

    #[Url]
    public string $active = '';

    #[Url]
    public string $sort = 'license_plate';

    #[Url]
    public string $direction = 'asc';

    #[Url]
    public int $perPage = 10;

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public $importFile = null;

    public bool $importOpen = false;

    /** @var array<int, string> */
    public array $importErrors = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_fuel::vehicle'), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array($this->perPage, [10, 25, 50], true)) {
            $this->perPage = 10;
        }

        if (in_array($property, ['q', 'vehicle_type', 'ownership', 'active', 'perPage'], true)) {
            $this->clearSelection();
            $this->resetPage();
        }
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

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['license_plate', 'owner', 'brand', 'created_at'], true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'asc';
        }

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'vehicle_type', 'ownership', 'active');
        $this->resetPage();
    }

    public function openImport(): void
    {
        abort_unless(
            auth()->user()->can('create_fuel::vehicle') && auth()->user()->can('update_fuel::vehicle'),
            403,
        );

        $this->reset('importFile', 'importErrors');
        $this->resetValidation();
        $this->importOpen = true;
    }

    public function closeImport(): void
    {
        $this->importOpen = false;
        $this->importErrors = [];
        $this->reset('importFile');
        $this->resetValidation();
    }

    public function importVehicles(): void
    {
        abort_unless(
            auth()->user()->can('create_fuel::vehicle') && auth()->user()->can('update_fuel::vehicle'),
            403,
        );

        $this->validate([
            'importFile' => ['required', 'file', 'extensions:xlsx,csv,txt', 'max:10240'],
        ], [
            'importFile.required' => 'Pilih file Excel atau CSV terlebih dahulu.',
            'importFile.extensions' => 'Format file harus .xlsx atau .csv.',
            'importFile.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        try {
            $rows = VehicleSpreadsheetReader::read($this->importFile);
            $result = (new FuelVehicleImporter)->import($rows);
        } catch (RuntimeException $exception) {
            $this->importErrors = [$exception->getMessage()];

            return;
        } catch (Throwable $exception) {
            report($exception);
            $this->importErrors = ['Import gagal diproses. Periksa format file lalu coba lagi.'];

            return;
        }

        if ($result['errors'] !== []) {
            $this->importErrors = $result['errors'];

            return;
        }

        AdminActivity::log('imported', 'Kendaraan BBM diimpor', null, [
            'created' => $result['created'],
            'updated' => $result['updated'],
        ]);

        $this->importOpen = false;
        $this->importFile = null;
        $this->importErrors = [];
        $this->flashType = 'success';
        $this->flashMessage = $result['created'].' kendaraan ditambahkan, '.$result['updated'].' kendaraan diperbarui.';
        $this->resetPage();
    }

    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::vehicle'), 403);

        $vehicle = FuelVehicle::query()->findOrFail($id);

        if (! $this->deleteVehicle($vehicle)) {
            $this->flashType = 'error';
            $this->flashMessage = 'Kendaraan tidak bisa dihapus karena memiliki riwayat transaksi. Nonaktifkan saja.';

            return;
        }

        $this->flashType = 'success';
        $this->flashMessage = 'Kendaraan berhasil dihapus.';
        $this->resetPage();
    }

    public function bulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_fuel::vehicle'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;
        $skipped = 0;

        foreach (FuelVehicle::query()->whereIn('id', $this->selected)->get() as $vehicle) {
            $this->deleteVehicle($vehicle) ? $deleted++ : $skipped++;
        }

        $this->clearSelection();
        $this->resetPage();

        $this->flashType = $skipped > 0 ? 'error' : 'success';
        $this->flashMessage = $deleted.' kendaraan dihapus.'.($skipped > 0 ? ' '.$skipped.' dilewati karena memiliki riwayat transaksi.' : '');
    }

    private function deleteVehicle(FuelVehicle $vehicle): bool
    {
        $used = $vehicle->transactions()->withTrashed()->exists()
            || DeletedFuelTransaction::query()->where('fuel_vehicle_id', $vehicle->getKey())->exists();

        if ($used) {
            return false;
        }

        $snapshot = $vehicle->only(['license_plate', 'owner', 'vehicle_type_id', 'fuel_type_id']);
        $vehicle->delete();
        AdminActivity::log('deleted', 'Kendaraan BBM dihapus', $vehicle, $snapshot);

        return true;
    }

    public function render()
    {
        $sort = in_array($this->sort, ['license_plate', 'owner', 'brand', 'created_at'], true) ? $this->sort : 'license_plate';
        $direction = $this->direction === 'asc' ? 'asc' : 'desc';
        $perPage = in_array($this->perPage, [10, 25, 50], true) ? $this->perPage : 10;

        $base = FuelVehicle::query()
            ->when($this->q !== '', function ($query): void {
                $term = '%'.$this->q.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('license_plate', 'like', $term)
                        ->orWhere('owner', 'like', $term)
                        ->orWhere('brand', 'like', $term)
                        ->orWhere('vehicle_model', 'like', $term)
                        ->orWhere('detail', 'like', $term);
                });
            })
            ->when($this->vehicle_type !== '', fn ($query) => $query->where('vehicle_type_id', $this->vehicle_type))
            ->when($this->ownership !== '', fn ($query) => $query->where('ownership_type', $this->ownership))
            ->when($this->active !== '', fn ($query) => $query->where('is_active', $this->active === '1'));

        $stats = (clone $base)
            ->selectRaw("count(*) as total, sum(case when is_active = 1 then 1 else 0 end) as active_count, sum(case when ownership_type = 'Inventaris' then 1 else 0 end) as inventory_count, sum(case when ownership_type = 'Pribadi' then 1 else 0 end) as private_count")
            ->first();

        $vehicles = (clone $base)
            ->with(['vehicleType', 'fuelType'])
            ->withCount('transactions')
            ->withSum('transactions', 'amount')
            ->orderBy($sort, $direction)
            ->paginate($perPage);

        $this->pageIds = $vehicles->getCollection()
            ->map(fn (FuelVehicle $vehicle): string => (string) $vehicle->getKey())
            ->all();

        return view('livewire.fuel.vehicles-index', [
            'vehicles' => $vehicles,
            'stats' => $stats,
            'vehicleTypes' => FuelVehicleType::query()->orderBy('name')->get(),
        ]);
    }
}
