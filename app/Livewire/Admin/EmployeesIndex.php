<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Models\Asset;
use App\Models\AtkStockMovement;
use App\Models\Employee;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\MasterCabangUnit;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
use App\Models\PettyCashExpense;
use App\Support\AdminActivity;
use App\Support\MasterOptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Pegawai')]
class EmployeesIndex extends Component
{
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $location = '';

    #[Url]
    public string $department = '';

    #[Url]
    public string $position = '';

    #[Url]
    public string $cabang = '';

    #[Url]
    public string $sort = 'name';

    #[Url]
    public string $direction = 'asc';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    #[Locked]
    public ?Employee $viewing = null;

    public bool $readOnly = false;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_employee'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'location', 'department', 'position', 'cabang', 'sort', 'direction'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! array_key_exists($column, $this->sortableColumns())) {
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

    public function bulkDelete(): void
    {
        abort_if($this->readOnly, 403);
        abort_unless(auth()->user()?->can('delete_employee'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;
        $skipped = 0;

        foreach (Employee::query()->whereIn('id', $this->selected)->get() as $employee) {
            try {
                $employee->delete();
                AdminActivity::log('deleted', 'Pegawai dihapus (massal)', $employee, ['nippam' => $employee->nippam, 'name' => $employee->name]);
                $deleted++;
            } catch (QueryException) {
                $skipped++;
            }
        }

        $this->clearSelection();
        $this->flashType = $skipped > 0 ? 'error' : 'success';
        $this->flashMessage = $deleted.' pegawai dihapus'.($skipped > 0 ? ', '.$skipped.' dilewati.' : '.');
    }

    public function openView(string $id): void
    {
        abort_unless(auth()->user()?->can('view_any_employee'), 403);

        $this->viewing = Employee::query()
            ->with(['department', 'subDepartment', 'position', 'cabangUnit', 'user'])
            ->findOrFail($id);
    }

    public function closeView(): void
    {
        $this->viewing = null;
    }

    public function delete(string $id): void
    {
        abort_if($this->readOnly, 403);
        abort_unless(auth()->user()?->can('delete_employee'), 403);

        try {
            $employee = Employee::query()->findOrFail($id);
            $snapshot = $employee->only(['nippam', 'name', 'employee_position_id', 'departments_id', 'cabang_unit_id']);
            $employee->delete();
            AdminActivity::log('deleted', 'Pegawai dihapus', $employee, $snapshot);
            $this->flashType = 'success';
            MasterOptions::forget();
            $this->flashMessage = 'Pegawai berhasil dihapus.';
        } catch (QueryException) {
            $this->flashType = 'error';
            $this->flashMessage = 'Pegawai tidak bisa dihapus karena masih terhubung dengan data lain.';
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'location', 'department', 'position', 'cabang']);
        $this->resetPage();
    }

    public function render()
    {
        $sort = array_key_exists($this->sort, $this->sortableColumns()) ? $this->sort : 'name';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'asc';

        $employees = Employee::query()
            ->with(['department', 'subDepartment', 'position', 'cabangUnit', 'user'])
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('nippam', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhereHas('position', fn ($query) => $query->where('name', 'like', $term))
                    ->orWhereHas('department', fn ($query) => $query->where('name', 'like', $term))
                    ->orWhereHas('user', fn ($query) => $query->where('username', 'like', $term)));
            })
            ->when($this->location !== '', fn ($query) => $query->where('work_location_type', $this->location))
            ->when($this->department !== '', fn ($query) => $query->where('departments_id', $this->department))
            ->when($this->position !== '', fn ($query) => $query->where('employee_position_id', $this->position))
            ->when($this->cabang !== '', fn ($query) => $query->where('cabang_unit_id', $this->cabang))
            ->orderBy($sort, $direction)
            ->paginate(10);

        $this->pageIds = $employees->getCollection()
            ->map(fn (Employee $employee): string => (string) $employee->getKey())
            ->all();

        $filtersActive = collect([$this->q, $this->location, $this->department, $this->position, $this->cabang])
            ->filter(fn ($value) => $value !== '')
            ->count();

        return view('livewire.admin.employees-index', [
            'employees' => $employees,
            'filtersActive' => $filtersActive,
            'departments' => MasterDepartments::query()->orderBy('name')->pluck('name', 'id'),
            'positions' => MasterEmployeePosition::query()->orderBy('name')->pluck('name', 'id'),
            'cabangs' => MasterCabangUnit::query()->orderBy('nama')->pluck('nama', 'id'),
            'sortable' => $this->sortableColumns(),
            'history' => $this->viewing ? $this->employeeHistory($this->viewing) : null,
            'readOnly' => $this->readOnly,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function employeeHistory(Employee $employee): array
    {
        $name = mb_strtolower(trim((string) $employee->name));
        $userId = filled($employee->users_id) ? (string) $employee->users_id : null;
        $limit = 30;

        $assetQuery = Asset::query()->whereHas('latestMutation', function (Builder $query) use ($employee): void {
            $query->where('employees_id', $employee->getKey())
                ->whereHas('transactionStatus', fn (Builder $status) => $status->where('name', 'Transaksi Keluar'));
        });
        $assetTotal = (clone $assetQuery)->count();
        $assets = (clone $assetQuery)
            ->with([
                'categoryAsset',
                'conditionAsset',
                'latestMutation.AssetsMutationlocation',
                'latestMutation.AssetsMutationsubLocation',
            ])
            ->orderBy('assets_number')
            ->limit($limit)
            ->get();

        $atkQuery = AtkStockMovement::query()
            ->where('type', 'out')
            ->where(function (Builder $query) use ($employee, $name): void {
                $query->where('employee_id', $employee->getKey());

                if ($name !== '') {
                    $query->orWhere(function (Builder $query) use ($name): void {
                        $query->whereNull('employee_id')
                            ->whereRaw('LOWER(TRIM(recipient_name)) = ?', [$name]);
                    });
                }
            });
        $atkTotal = (clone $atkQuery)->count();
        $atkPickups = (clone $atkQuery)
            ->with(['item'])
            ->orderByDesc('movement_date')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        $pettyQuery = PettyCashExpense::query();

        if ($name !== '') {
            $pettyQuery->whereRaw('LOWER(TRIM(recipient)) = ?', [$name]);
        } else {
            $pettyQuery->whereRaw('1 = 0');
        }

        $pettyTotal = (clone $pettyQuery)->count();
        $pettyExpenses = (clone $pettyQuery)
            ->with(['category'])
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        $fuelRequestQuery = FuelBalance::query();

        if ($userId !== null) {
            $fuelRequestQuery->where('user_id', $userId);
        } else {
            $fuelRequestQuery->whereRaw('1 = 0');
        }

        $fuelRequestTotal = (clone $fuelRequestQuery)->count();
        $fuelRequests = (clone $fuelRequestQuery)
            ->with(['fuelType'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        $fuelTransactionQuery = FuelTransaction::query();

        if ($userId !== null || $name !== '') {
            $fuelTransactionQuery->where(function (Builder $query) use ($userId, $name): void {
                if ($userId !== null) {
                    $query->where('user_id', $userId);
                }

                if ($name !== '') {
                    if ($userId !== null) {
                        $query->orWhereRaw('LOWER(TRIM(owner)) = ?', [$name]);
                    } else {
                        $query->whereRaw('LOWER(TRIM(owner)) = ?', [$name]);
                    }
                }
            });
        } else {
            $fuelTransactionQuery->whereRaw('1 = 0');
        }

        $fuelTransactionTotal = (clone $fuelTransactionQuery)->count();
        $fuelTransactions = (clone $fuelTransactionQuery)
            ->with(['fuelType', 'fuel'])
            ->orderByDesc('usage_date')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        return [
            'assets' => [
                'total' => $assetTotal,
                'items' => $assets,
                'limit' => $limit,
            ],
            'atk' => [
                'total' => $atkTotal,
                'items' => $atkPickups,
                'limit' => $limit,
            ],
            'petty_cash' => [
                'total' => $pettyTotal,
                'items' => $pettyExpenses,
                'limit' => $limit,
            ],
            'fuel' => [
                'total' => $fuelRequestTotal + $fuelTransactionTotal,
                'request_total' => $fuelRequestTotal,
                'requests' => $fuelRequests,
                'transaction_total' => $fuelTransactionTotal,
                'transactions' => $fuelTransactions,
                'limit' => $limit,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'nippam' => 'NIPPAM',
            'name' => 'Nama',
            'email' => 'Email',
            'work_location_type' => 'Lokasi',
        ];
    }
}
