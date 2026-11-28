<?php

namespace App\Livewire\Admin;

use App\Models\Employee;
use App\Models\MasterCabangUnit;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
use App\Support\AdminActivity;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Pegawai')]
class EmployeesIndex extends Component
{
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

    public ?Employee $viewing = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_employee'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'location', 'department', 'position', 'cabang'], true)) {
            $this->resetPage();
        }
    }

    public function openView(string $id): void
    {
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
        abort_unless(auth()->user()?->can('delete_employee'), 403);

        try {
            $employee = Employee::query()->findOrFail($id);
            $snapshot = $employee->only(['nippam', 'name', 'employee_position_id', 'departments_id', 'cabang_unit_id']);
            $employee->delete();
            AdminActivity::log('deleted', 'Pegawai dihapus', $employee, $snapshot);
            $this->flashType = 'success';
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
            ->orderBy('name')
            ->paginate(10);

        $filtersActive = collect([$this->q, $this->location, $this->department, $this->position, $this->cabang])
            ->filter(fn ($value) => $value !== '')
            ->count();

        return view('livewire.admin.employees-index', [
            'employees' => $employees,
            'filtersActive' => $filtersActive,
            'departments' => MasterDepartments::query()->orderBy('name')->pluck('name', 'id'),
            'positions' => MasterEmployeePosition::query()->orderBy('name')->pluck('name', 'id'),
            'cabangs' => MasterCabangUnit::query()->orderBy('nama')->pluck('nama', 'id'),
        ]);
    }
}
