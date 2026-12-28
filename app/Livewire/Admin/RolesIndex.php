<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesPageSelection;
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
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $sort = 'name';

    #[Url]
    public string $direction = 'asc';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_shield::role'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'sort', 'direction'], true)) {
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
        $actor = auth()->user();
        abort_unless($actor?->isSuperAdmin() && $actor->can('delete_shield::role'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;
        $skipped = 0;

        foreach (Role::query()->whereIn('id', $this->selected)->get() as $role) {
            if ($role->name === config('app.super_admin_role', 'super_admin')) {
                $skipped++;

                continue;
            }

            try {
                $role->delete();
                AdminActivity::log('deleted', 'Role dihapus (massal)', null, ['name' => $role->name]);
                $deleted++;
            } catch (\Throwable) {
                $skipped++;
            }
        }

        $this->clearSelection();
        $this->flashType = $skipped > 0 ? 'error' : 'success';
        $this->flashMessage = $deleted.' role dihapus'.($skipped > 0 ? ', '.$skipped.' dilewati.' : '.');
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
        $sort = array_key_exists($this->sort, $this->sortableColumns()) ? $this->sort : 'name';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'asc';

        $roles = Role::query()
            ->withCount(['permissions', 'users'])
            ->when($this->q !== '', fn ($query) => $query->where('name', 'like', '%'.$this->q.'%'))
            ->orderBy($sort, $direction)
            ->paginate(10);

        $this->pageIds = $roles->getCollection()
            ->map(fn (Role $role): string => (string) $role->getKey())
            ->all();

        return view('livewire.admin.roles-index', [
            'sortable' => $this->sortableColumns(),
            'roles' => $roles,
            'roleLabel' => fn (string $name) => Str::headline($name),
            'superAdminName' => config('app.super_admin_role', 'super_admin'),
            'canManageRoles' => (bool) auth()->user()?->isSuperAdmin(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'name' => 'Role',
            'guard_name' => 'Guard',
            'permissions_count' => 'Permission',
            'users_count' => 'Pengguna',
        ];
    }
}
