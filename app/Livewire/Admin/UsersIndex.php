<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Models\User;
use App\Support\AdminActivity;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Manajemen Pengguna')]
class UsersIndex extends Component
{
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $tab = 'all';

    #[Url]
    public string $sort = 'username';

    #[Url]
    public string $direction = 'asc';

    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_user'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'tab'], true)) {
            $this->resetPage();
        }

        if ($property === 'tab' && $this->tab !== 'all' && ! $this->availableRoles()->contains('name', $this->tab)) {
            $this->tab = 'all';
        }

        if ($property === 'sort' && ! array_key_exists($this->sort, $this->sortableColumns())) {
            $this->sort = 'username';
        }

        if ($property === 'direction' && ! in_array($this->direction, ['asc', 'desc'], true)) {
            $this->direction = 'asc';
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
        abort_unless($actor?->can('delete_user'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;
        $skipped = 0;

        foreach (User::query()->with('roles')->whereIn('id', $this->selected)->get() as $user) {
            if ($user->id === $actor->id || ($user->hasRole('super_admin') && ! $actor->isSuperAdmin())) {
                $skipped++;

                continue;
            }

            try {
                DB::transaction(fn () => $user->delete());
                AdminActivity::log('deleted', 'Pengguna dihapus (massal)', $user, [
                    'username' => $user->username,
                    'email' => $user->email,
                    'roles' => $user->getRoleNames()->all(),
                ]);
                $deleted++;
            } catch (\Throwable) {
                $skipped++;
            }
        }

        $this->clearSelection();

        $this->flashType = $skipped > 0 ? 'error' : 'success';
        $this->flashMessage = $deleted.' pengguna dihapus'.($skipped > 0 ? ', '.$skipped.' dilewati.' : '.');
    }

    public function verifyEmail(string $id): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $user = User::query()->findOrFail($id);

        if ($user->hasVerifiedEmail()) {
            $this->flashType = 'success';
            $this->flashMessage = 'Akun '.$user->username.' sudah diverifikasi.';

            return;
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        if ($user->roles()->count() === 0) {
            $staffRole = Role::query()
                ->where('name', 'staff')
                ->where('guard_name', 'web')
                ->first();

            if ($staffRole !== null) {
                $user->assignRole($staffRole);
            }
        }

        AdminActivity::log('verification_verified', 'Akun pengguna diverifikasi super admin', $user, [
            'username' => $user->username,
        ]);

        $this->flashType = 'success';
        $this->flashMessage = 'Akun '.$user->username.' berhasil diverifikasi.';
    }

    public function delete(string $id): void
    {
        $actor = auth()->user();
        abort_unless($actor?->can('delete_user'), 403);

        $user = User::query()->with('roles')->findOrFail($id);

        abort_if($user->id === $actor->id, 403);

        if ($user->hasRole('super_admin') && ! $actor->isSuperAdmin()) {
            abort(403);
        }

        $snapshot = [
            'username' => $user->username,
            'email' => $user->email,
            'roles' => $user->getRoleNames()->all(),
        ];

        try {
            DB::transaction(function () use ($user): void {
                $user->delete();
            });

            AdminActivity::log('deleted', 'Pengguna dihapus', $user, $snapshot);

            $this->flashType = 'success';
            $this->flashMessage = 'Pengguna berhasil dihapus.';
        } catch (\Throwable) {
            $this->flashType = 'error';
            $this->flashMessage = 'Pengguna tidak bisa dihapus karena masih terhubung dengan data lain.';
        }
    }

    public function render()
    {
        $actor = auth()->user();

        $base = User::query()
            ->with(['roles', 'employee', 'media'])
            ->whereKeyNot($actor->getKey())
            ->when(! $actor->isSuperAdmin(), fn ($query) => $query->whereDoesntHave(
                'roles',
                fn ($query) => $query->where('name', config('app.super_admin_role', 'super_admin')),
            ));

        $roles = $this->availableRoles();

        // One grouped query for all role counts (was one count() per role).
        $roleCounts = \Illuminate\Support\Facades\DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->whereIn('model_has_roles.role_id', $roles->pluck('id'))
            ->where('model_has_roles.model_type', User::class)
            ->when(! $actor->isSuperAdmin(), fn ($query) => $query->whereNotIn(
                'model_has_roles.model_id',
                \Illuminate\Support\Facades\DB::table('model_has_roles')
                    ->join('roles as super_roles', 'super_roles.id', '=', 'model_has_roles.role_id')
                    ->where('super_roles.name', config('app.super_admin_role', 'super_admin'))
                    ->where('model_has_roles.model_type', User::class)
                    ->select('model_has_roles.model_id'),
            ))
            ->where('model_has_roles.model_id', '!=', $actor->getKey())
            ->groupBy('roles.name')
            ->pluck(\Illuminate\Support\Facades\DB::raw('count(*)'), 'roles.name');

        // Single aggregate pass for the three user counters (was 3 count() queries).
        $statsRow = (clone $base)
            ->selectRaw('count(*) as total, sum(case when email_verified_at is not null then 1 else 0 end) as verified')
            ->first();

        $stats = [
            'total' => (int) ($statsRow->total ?? 0),
            'verified' => (int) ($statsRow->verified ?? 0),
            'unverified' => (int) ($statsRow->total ?? 0) - (int) ($statsRow->verified ?? 0),
        ];

        $sort = array_key_exists($this->sort, $this->sortableColumns()) ? $this->sort : 'username';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'asc';

        $users = $base
            ->when($this->tab !== 'all', fn ($query) => $query->whereHas('roles', fn ($query) => $query->where('name', $this->tab)))
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('username', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('firstname', 'like', $term)
                    ->orWhere('lastname', 'like', $term)
                    ->orWhereHas('employee', fn ($query) => $query->where('name', 'like', $term)));
            })
            ->orderBy($sort, $direction)
            ->paginate(10);

        $this->pageIds = $users->getCollection()->pluck('id')->map(fn ($id): string => (string) $id)->all();

        return view('livewire.admin.users-index', [
            'users' => $users,
            'isSuperAdmin' => $actor->isSuperAdmin(),
            'roleLabel' => fn (?string $name) => $name ? Str::headline($name) : '-',
            'roleTabs' => $roles,
            'roleCounts' => $roleCounts,
            'stats' => $stats,
            'sortable' => $this->sortableColumns(),
        ]);
    }

    /**
     * @return Collection<int, Role>
     */
    private function availableRoles(): Collection
    {
        return Role::query()
            ->withCount('users')
            ->when(! auth()->user()?->isSuperAdmin(), fn ($query) => $query->where('name', '!=', config('app.super_admin_role', 'super_admin')))
            ->orderBy('name')
            ->get()
            ->filter(fn (Role $role): bool => $role->users_count > 0)
            ->values();
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'username' => 'Pengguna',
            'email' => 'Email',
            'last_login_at' => 'Login Terakhir',
            'email_verified_at' => 'Email Verified',
        ];
    }
}
