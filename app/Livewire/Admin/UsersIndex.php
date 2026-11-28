<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Support\AdminActivity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Pengguna')]
class UsersIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $tab = 'all';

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
    }

    public function verifyEmail(string $id): void
    {
        abort_unless(auth()->user()?->can('update_user'), 403);

        $user = User::query()->findOrFail($id);
        $user->forceFill(['email_verified_at' => now()])->save();

        AdminActivity::log('verification_verified', 'Email pengguna diverifikasi admin', $user, [
            'username' => $user->username,
        ]);

        $this->flashType = 'success';
        $this->flashMessage = 'Email '.$user->username.' berhasil diverifikasi.';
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

        $users = User::query()
            ->with(['roles', 'employee', 'media'])
            ->whereKeyNot($actor->getKey())
            ->when(! $actor->isSuperAdmin(), fn ($query) => $query->whereDoesntHave(
                'roles',
                fn ($query) => $query->where('name', config('app.super_admin_role', 'super_admin')),
            ))
            ->when($this->tab === 'admin', fn ($query) => $query->whereHas(
                'roles',
                fn ($query) => $query->where('name', 'admin'),
            ))
            ->when($this->tab === 'superadmin' && $actor->isSuperAdmin(), fn ($query) => $query->whereHas(
                'roles',
                fn ($query) => $query->where('name', config('app.super_admin_role', 'super_admin')),
            ))
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('username', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('firstname', 'like', $term)
                    ->orWhere('lastname', 'like', $term)
                    ->orWhereHas('employee', fn ($query) => $query->where('name', 'like', $term)));
            })
            ->orderBy('username')
            ->paginate(10);

        return view('livewire.admin.users-index', [
            'users' => $users,
            'isSuperAdmin' => $actor->isSuperAdmin(),
            'roleLabel' => fn (?string $name) => $name ? Str::headline($name) : '-',
        ]);
    }
}
