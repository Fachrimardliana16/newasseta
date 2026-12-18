<?php

namespace App\Livewire\Admin;

use App\Models\Employee;
use App\Models\MasterCabangUnit;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
use App\Models\MasterSubDepartments;
use App\Models\User;
use App\Support\AdminActivity;
use App\Support\MasterOptions;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Form Pegawai')]
class EmployeeForm extends Component
{
    #[Locked]
    public ?Employee $employee = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public bool $showPositionModal = false;

    /** @var array<string, mixed> */
    public array $positionForm = [];

    public bool $showUserModal = false;

    public bool $showPasswordModal = false;

    public string $adminPassword = '';

    /** @var array<string, mixed> */
    public array $userForm = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(?Employee $employee = null): void
    {
        $this->employee = $employee;

        if ($this->employee) {
            abort_unless(auth()->user()?->can('update_employee'), 403);

            $this->form = [
                'nippam' => $this->employee->nippam,
                'name' => $this->employee->name,
                'work_location_type' => $this->employee->work_location_type ?: 'pusat',
                'departments_id' => $this->employee->departments_id,
                'sub_department_id' => $this->employee->sub_department_id,
                'cabang_unit_id' => $this->employee->cabang_unit_id,
                'employee_position_id' => $this->employee->employee_position_id,
                'users_id' => $this->employee->users_id,
            ];
        } else {
            abort_unless(auth()->user()?->can('create_employee'), 403);

            $this->form = [
                'nippam' => '',
                'name' => '',
                'work_location_type' => 'pusat',
                'departments_id' => '',
                'sub_department_id' => '',
                'cabang_unit_id' => '',
                'employee_position_id' => '',
                'users_id' => '',
            ];
        }

        $this->resetPositionForm();
        $this->resetUserForm();
    }

    public function updated(string $property): void
    {
        if ($property === 'form.work_location_type') {
            $this->form['departments_id'] = '';
            $this->form['sub_department_id'] = '';
            $this->form['cabang_unit_id'] = '';
        }

        if ($property === 'form.departments_id') {
            $this->form['sub_department_id'] = '';
        }
    }

    public function openPositionModal(): void
    {
        $this->resetPositionForm();
        $this->resetValidation();
        $this->showPositionModal = true;
    }

    public function closePositionModal(): void
    {
        $this->showPositionModal = false;
        $this->resetPositionForm();
    }

    public function openUserModal(): void
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->can('create_user'), 403);

        $this->resetUserForm();
        $this->adminPassword = '';
        $this->showPasswordModal = false;
        $this->resetValidation();
        $this->showUserModal = true;
    }

    public function closeUserModal(): void
    {
        $this->showUserModal = false;
        $this->showPasswordModal = false;
        $this->resetUserForm();
        $this->adminPassword = '';
        $this->resetValidation();
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function saveUser(): void
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->can('create_user'), 403);

        $rules = [
            'userForm.username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')],
            'userForm.email' => ['required', 'bail', 'safe_email', Rule::unique('users', 'email')],
            'userForm.firstname' => ['required', 'string', 'max:255'],
            'userForm.lastname' => ['required', 'string', 'max:255'],
            'userForm.role_id' => ['required', 'integer', Rule::in($this->allowedRoles()->pluck('id')->all())],
            'userForm.password' => ['required', 'string', 'min:8', 'same:userForm.password_confirmation'],
            'userForm.password_confirmation' => ['required', 'string'],
        ];

        if ($this->adminPassword === '') {
            $this->validate($rules);
            $this->showPasswordModal = true;

            return;
        }

        $validated = $this->validate($rules + [
            'adminPassword' => ['required', 'current_password'],
        ]);

        $this->showPasswordModal = false;
        $this->adminPassword = '';

        $role = Role::query()->findOrFail($validated['userForm']['role_id']);

        $user = User::query()->create([
            'username' => $validated['userForm']['username'],
            'email' => $validated['userForm']['email'],
            'firstname' => $validated['userForm']['firstname'],
            'lastname' => $validated['userForm']['lastname'],
            'password' => $validated['userForm']['password'],
            'email_verified_at' => $actor->isSuperAdmin() ? now() : null,
        ]);

        $user->syncRoles([$role->name]);

        AdminActivity::log('created', 'Pengguna dibuat dari form pegawai', $user, [
            'username' => $user->username,
            'roles' => [$role->name],
        ]);

        $this->form['users_id'] = $user->id;
        $this->adminPassword = '';
        $this->showUserModal = false;
        $this->resetUserForm();
        $this->flashType = 'success';
        $this->flashMessage = 'Akun user baru berhasil dibuat dan dipilih.';
    }

    public function savePosition(): void
    {
        // Creating a master position is a master-data write, not an employee
        // write; enforce the matching permission on the action itself.
        abort_unless(auth()->user()?->can('create_master::employee::position'), 403);

        $validated = $this->validate([
            'positionForm.name' => ['required', 'string', 'max:255', Rule::unique('master_employee_position', 'name')],
            'positionForm.desc' => ['nullable', 'string', 'max:500'],
        ]);

        $position = MasterEmployeePosition::query()->create([
            'name' => $validated['positionForm']['name'],
            'desc' => $validated['positionForm']['desc'] ?: null,
            'users_id' => auth()->id(),
        ]);

        AdminActivity::log('created', 'Jabatan dibuat dari form pegawai', $position, [
            'name' => $position->name,
        ]);

        $this->form['employee_position_id'] = $position->id;
        $this->showPositionModal = false;
        $this->resetPositionForm();
        $this->flashType = 'success';
        $this->flashMessage = 'Jabatan baru berhasil ditambahkan dan dipilih.';
    }

    public function save(): void
    {
        $isEditing = (bool) ($this->employee?->exists);
        abort_unless(auth()->user()?->can($isEditing ? 'update_employee' : 'create_employee'), 403);

        $validated = $this->validate([
            'form.nippam' => ['required', 'string', 'max:20', Rule::unique('employees', 'nippam')->ignore($this->employee?->id)],
            'form.name' => ['required', 'string', 'max:255'],
            'form.work_location_type' => ['required', 'in:pusat,cabang'],
            'form.departments_id' => [
                'nullable',
                'required_if:form.work_location_type,pusat',
                'exists:master_departments,id',
            ],
            'form.sub_department_id' => [
                'nullable',
                'exists:master_sub_departments,id',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $value || $this->form['departments_id'] === '') {
                        return;
                    }

                    $belongsToDepartment = MasterSubDepartments::query()
                        ->whereKey($value)
                        ->where('departments_id', $this->form['departments_id'])
                        ->exists();

                    if (! $belongsToDepartment) {
                        $fail('Sub bagian tidak sesuai dengan bagian yang dipilih.');
                    }
                },
            ],
            'form.cabang_unit_id' => [
                'nullable',
                'required_if:form.work_location_type,cabang',
                'exists:master_cabang_unit,id',
            ],
            'form.employee_position_id' => ['required', 'exists:master_employee_position,id'],
            'form.users_id' => ['nullable', 'exists:users,id'],
        ]);

        $data = $validated['form'];
        $data['departments_id'] = $data['work_location_type'] === 'pusat' ? ($data['departments_id'] ?: null) : null;
        $data['sub_department_id'] = $data['work_location_type'] === 'pusat' ? ($data['sub_department_id'] ?: null) : null;
        $data['cabang_unit_id'] = $data['work_location_type'] === 'cabang' ? ($data['cabang_unit_id'] ?: null) : null;
        $data['users_id'] = $data['users_id'] ?: null;

        $employee = $isEditing ? $this->employee : new Employee;

        if (! $isEditing && auth()->id()) {
            $data['created_by'] = auth()->id();
        }

        $data['updated_by'] = auth()->id();

        $wasExisting = (bool) $employee->exists;

        try {
            $employee->fill($data)->save();
        } catch (QueryException) {
            $this->addError('form.nippam', 'Data pegawai gagal disimpan. Periksa kembali data yang dimasukkan.');

            return;
        }

        AdminActivity::log(
            $wasExisting ? 'updated' : 'created',
            $wasExisting ? 'Pegawai diperbarui' : 'Pegawai dibuat',
            $employee,
            array_intersect_key($employee->getChanges(), array_flip(['nippam', 'name', 'work_location_type', 'departments_id', 'sub_department_id', 'cabang_unit_id', 'employee_position_id', 'users_id'])),
        );

        MasterOptions::forget();

        $this->redirectRoute('app.admin.employees.index', navigate: true);
    }

    public function deleteEmployee(): void
    {
        abort_unless(auth()->user()?->can('delete_employee'), 403);

        try {
            if ($this->employee?->exists) {
                $snapshot = $this->employee->only(['nippam', 'name', 'employee_position_id', 'departments_id', 'cabang_unit_id']);
                $this->employee->delete();
                AdminActivity::log('deleted', 'Pegawai dihapus', $this->employee, $snapshot);
            }

            MasterOptions::forget();

            $this->redirectRoute('app.admin.employees.index', navigate: true);
        } catch (QueryException) {
            $this->flashType = 'error';
            $this->flashMessage = 'Pegawai tidak bisa dihapus karena masih terhubung dengan data lain.';
        }
    }

    public function render()
    {
        $subDepartments = $this->form['departments_id']
            ? MasterSubDepartments::query()->where('departments_id', $this->form['departments_id'])->orderBy('name')->pluck('name', 'id')
            : collect();

        return view('livewire.admin.employee-form', [
            'departments' => MasterDepartments::query()->orderBy('name')->pluck('name', 'id'),
            'subDepartments' => $subDepartments,
            'positions' => MasterEmployeePosition::query()->orderBy('name')->pluck('name', 'id'),
            'cabangs' => MasterCabangUnit::query()->orderBy('nama')->pluck('nama', 'id'),
            'users' => User::query()->orderBy('username')->get(['id', 'username', 'email', 'firstname', 'lastname']),
            'roles' => $this->allowedRoles(),
            'editing' => (bool) ($this->employee?->exists),
        ]);
    }

    /**
     * @return Collection<int, Role>
     */
    private function allowedRoles()
    {
        return Role::query()
            ->when(! auth()->user()?->isSuperAdmin(), fn ($query) => $query->where('name', '!=', config('app.super_admin_role', 'super_admin')))
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function resetPositionForm(): void
    {
        $this->positionForm = [
            'name' => '',
            'desc' => '',
        ];
    }

    private function resetUserForm(): void
    {
        $this->userForm = [
            'username' => '',
            'email' => '',
            'firstname' => '',
            'lastname' => '',
            'role_id' => '',
            'password' => '',
            'password_confirmation' => '',
        ];
    }
}
