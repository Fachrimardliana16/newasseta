<?php

namespace App\Livewire\Admin;

use App\Support\AdminActivity;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.app')]
#[Title('Form Role')]
class RoleForm extends Component
{
    #[Locked]
    public ?Role $role = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public bool $showPasswordModal = false;

    public string $adminPassword = '';

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function mount(?Role $role = null): void
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->isSuperAdmin(), 403);

        $this->role = $role;

        if ($this->role) {
            abort_unless($actor->can('update_shield::role'), 403);
            abort_if($this->role->name === config('app.super_admin_role', 'super_admin'), 403);

            $this->form = [
                'name' => $this->role->name,
                'guard_name' => $this->role->guard_name,
                'permissions' => $this->role->permissions()->pluck('name')->all(),
            ];
        } else {
            abort_unless($actor->can('create_shield::role'), 403);

            $this->form = [
                'name' => '',
                'guard_name' => config('auth.defaults.guard', 'web'),
                'permissions' => [],
            ];
        }
    }

    public function selectAll(): void
    {
        $this->form['permissions'] = Permission::query()
            ->where('guard_name', $this->form['guard_name'] ?: 'web')
            ->pluck('name')
            ->all();
    }

    public function clearAll(): void
    {
        $this->form['permissions'] = [];
    }

    public function save(): void
    {
        $isEditing = (bool) ($this->role?->exists);
        $actor = auth()->user();

        // Route middleware is not re-applied to Livewire requests, so repeat the
        // same guards mount() uses before mutating roles.
        abort_unless($actor && $actor->isSuperAdmin(), 403);
        abort_unless($actor->can($isEditing ? 'update_shield::role' : 'create_shield::role'), 403);
        abort_if($isEditing && $this->role->name === config('app.super_admin_role', 'super_admin'), 403);

        $rules = [
            'form.name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', $this->form['guard_name'] ?: 'web')
                    ->ignore($this->role?->id),
            ],
            'form.guard_name' => ['required', 'string', 'max:255'],
            'form.permissions' => ['array'],
            'form.permissions.*' => ['string', 'exists:permissions,name'],
        ];

        if ($this->adminPassword === '') {
            $this->validate($rules);
            $this->showPasswordModal = true;

            return;
        }

        $validated = $this->validate($rules + [
            'adminPassword' => ['required', 'current_password'],
        ]);

        $guard = $validated['form']['guard_name'];
        $role = $isEditing ? $this->role : new Role;

        $oldPermissions = $role->exists ? $role->permissions()->pluck('name')->all() : [];

        $role->fill([
            'name' => $validated['form']['name'],
            'guard_name' => $guard,
        ]);
        $role->save();

        $permissions = Permission::query()
            ->where('guard_name', $guard)
            ->whereIn('name', $validated['form']['permissions'] ?? [])
            ->pluck('name')
            ->all();

        $role->syncPermissions($permissions);

        AdminActivity::log($isEditing ? 'updated' : 'created', $isEditing ? 'Role diperbarui' : 'Role dibuat', $role, [
            'name' => $role->name,
            'guard_name' => $role->guard_name,
            'permissions_added' => array_values(array_diff($permissions, $oldPermissions)),
            'permissions_removed' => array_values(array_diff($oldPermissions, $permissions)),
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->showPasswordModal = false;
        $this->adminPassword = '';

        $this->redirectRoute('app.admin.roles.index', navigate: true);
    }

    public function render()
    {
        $guard = $this->form['guard_name'] ?: 'web';

        $permissions = Permission::query()
            ->where('guard_name', $guard)
            ->orderBy('name')
            ->get(['name']);

        return view('livewire.admin.role-form', [
            'permissionGroups' => $this->groupPermissions($permissions),
            'selectedPermissions' => $this->form['permissions'] ?? [],
            'editing' => (bool) ($this->role?->exists),
            'isSystemRole' => $this->role?->name === config('app.super_admin_role', 'super_admin'),
        ]);
    }

    /**
     * @return array<int, array{label: string, items: array<int, array{name: string, label: string}>}>
     */
    private function groupPermissions(Collection $permissions): array
    {
        $groups = [];
        $actions = [
            'view_any' => 'Lihat Semua',
            'force_delete_any' => 'Hapus Permanen Semua',
            'force_delete' => 'Hapus Permanen',
            'restore_any' => 'Pulihkan Semua',
            'restore' => 'Pulihkan',
            'delete_any' => 'Hapus Semua',
            'delete' => 'Hapus',
            'view' => 'Lihat',
            'create' => 'Tambah',
            'update' => 'Ubah',
            'replicate' => 'Duplikat',
            'reorder' => 'Urutkan',
        ];

        foreach ($permissions as $permission) {
            $name = $permission->name;
            $actionLabel = $name;
            $groupLabel = 'Lainnya';

            if (str_starts_with($name, 'page_')) {
                $groupLabel = 'Halaman';
                $actionLabel = Str::headline(substr($name, 5));
            } elseif (str_starts_with($name, 'widget_')) {
                $groupLabel = 'Widget';
                $actionLabel = Str::headline(substr($name, 7));
            } else {
                foreach ($actions as $prefix => $label) {
                    if (str_starts_with($name, $prefix.'_')) {
                        $resource = substr($name, strlen($prefix) + 1);
                        $groupLabel = Str::headline(str_replace(['::', '_'], [' / ', ' '], $resource));
                        $actionLabel = $label;
                        break;
                    }
                }
            }

            $groups[$groupLabel]['label'] = $groupLabel;
            $groups[$groupLabel]['items'][] = [
                'name' => $name,
                'label' => $actionLabel,
            ];
        }

        ksort($groups);

        return array_values($groups);
    }
}
