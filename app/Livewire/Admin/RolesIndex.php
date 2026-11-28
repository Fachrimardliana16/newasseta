<?php

namespace App\Livewire\Admin;

use App\Support\AdminActivity;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Role & Permission')]
class RolesIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_shield::role'), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'q') {
            $this->resetPage();
        }
    }

    public function delete(string $id): void
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->isSuperAdmin() && $actor->can('delete_shield::role'), 403);

        $role = Role::query()->findOrFail($id);

        abort_if($role->name === config('app.super_admin_role', 'super_admin'), 403);

        $snapshot = [
            'name' => $role->name,
            'guard_name' => $role->guard_name,
            'permissions' => $role->permissions()->pluck('name')->all(),
        ];

        try {
            $role->delete();
            AdminActivity::log('deleted', 'Role dihapus', null, $snapshot);
            $this->flashType = 'success';
            $this->flashMessage = 'Role berhasil dihapus.';
        } catch (\Throwable) {
            $this->flashType = 'error';
            $this->flashMessage = 'Role tidak bisa dihapus karena masih digunakan.';
        }
    }

    public function render()
    {
        $roles = Role::query()
            ->withCount(['permissions', 'users'])
            ->when($this->q !== '', fn ($query) => $query->where('name', 'like', '%'.$this->q.'%'))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.roles-index', [
            'roles' => $roles,
            'roleLabel' => fn (string $name) => Str::headline($name),
            'superAdminName' => config('app.super_admin_role', 'super_admin'),
            'canManageRoles' => (bool) auth()->user()?->isSuperAdmin(),
        ]);
    }
}
