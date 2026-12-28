<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Form Pengguna')]
class UserForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?User $user = null;

    /**
     * Server-derived capability flags. They are #[Locked] so a client cannot
     * flip them to grant itself role management.
     */
    #[Locked]
    public bool $canManageRoles = false;

    #[Locked]
    public bool $isSelf = false;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $password = '';

    public string $passwordConfirmation = '';

    public bool $showPasswordModal = false;

    public string $adminPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(?User $user = null): void
    {
        $actor = auth()->user();
        $this->user = $user?->exists ? $user : null;

        if ($this->user) {
            abort_unless($actor?->can('update_user'), 403);

            if ($this->user->hasRole('super_admin') && ! $actor->isSuperAdmin()) {
                abort(403);
            }

            $this->isSelf = $this->user->id === $actor->id;
            $this->canManageRoles = ! $this->isSelf;

            $this->form = [
                'username' => $this->user->username,
                'email' => $this->user->email,
                'firstname' => $this->user->firstname,
                'lastname' => $this->user->lastname,
                'role_id' => $this->user->roles->first()?->getKey(),
                'verify_email_now' => false,
            ];
        } else {
            abort_unless($actor?->can('create_user'), 403);

            $this->canManageRoles = (bool) $actor->can('create_user');

            $this->form = [
                'username' => '',
                'email' => '',
                'firstname' => '',
                'lastname' => '',
                'role_id' => null,
                'verify_email_now' => false,
                'password' => '',
                'password_confirmation' => '',
            ];
        }
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function save(): void
    {
        $isEditing = (bool) ($this->user?->exists);
        $actor = auth()->user();
        abort_unless($actor?->can($isEditing ? 'update_user' : 'create_user'), 403);

        if ($isEditing && $this->user !== null) {
            // Re-check on every action: a non super admin must never be able to
            // edit a super admin account, even through a forged request.
            abort_if($this->user->hasRole('super_admin') && ! $actor->isSuperAdmin(), 403);
        }

        $canVerifyAccount = $actor instanceof User && $actor->isSuperAdmin();

        // Recompute instead of trusting the locked property, in case a stale
        // payload is replayed from a different context.
        $canManageRoles = $isEditing && $this->user !== null
            ? $this->user->id !== $actor->id
            : $actor->can('create_user');

        $currentRoleId = $isEditing && $this->user !== null
            ? $this->user->roles->first()?->getKey()
            : null;
        $requestedRoleId = $canManageRoles ? ($this->form['role_id'] ?? null) : $currentRoleId;
        $roleWillChange = $canManageRoles && (string) $requestedRoleId !== (string) $currentRoleId;

        $rules = [
            'form.username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($this->user?->id)],
            'form.email' => ['required', 'bail', 'safe_email', Rule::unique('users', 'email')->ignore($this->user?->id)],
            'form.firstname' => ['required', 'string', 'max:255'],
            'form.lastname' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($canManageRoles) {
            $rules['form.role_id'] = ['nullable', 'integer', Rule::in($this->allowedRoles()->pluck('id')->all())];
        }

        if (! $isEditing) {
            $rules['form.password'] = ['required', 'string', 'max:255', 'min:8', 'same:form.password_confirmation'];
            $rules['form.password_confirmation'] = ['required', 'string', 'max:255'];
        }

        $requiresAdminPassword = $isEditing || $roleWillChange;

        if ($requiresAdminPassword && $this->adminPassword === '') {
            $this->validate($rules, [], [
                'adminPassword' => 'password Anda',
            ]);
            $this->showPasswordModal = true;

            return;
        }

        if ($requiresAdminPassword) {
            $rules['adminPassword'] = ['required', 'current_password'];
        }

        $this->validate($rules, [], [
            'adminPassword' => 'password Anda',
        ]);

        $this->showPasswordModal = false;
        $this->adminPassword = '';

        $data = [
            'username' => $this->form['username'],
            'email' => $this->form['email'],
            'firstname' => $this->form['firstname'],
            'lastname' => $this->form['lastname'],
        ];

        if (! $isEditing) {
            $data['password'] = $this->form['password'];
            $data['email_verified_at'] = $canVerifyAccount && $this->form['verify_email_now'] ? now() : null;
        }

        $user = $isEditing ? $this->user : new User;
        $user->fill($data);

        if ($isEditing && $canVerifyAccount && $this->form['verify_email_now'] && ! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        try {
            $user->save();
        } catch (QueryException) {
            $this->addError('form.username', 'Data pengguna gagal disimpan. Periksa kembali username dan email.');

            return;
        }

        $oldRoles = $user->getRoleNames()->all();

        if ($canManageRoles) {
            $role = $requestedRoleId ? Role::query()->find($requestedRoleId) : null;
            $user->syncRoles($role ? [$role->name] : []);
        }

        if ($roleWillChange) {
            AdminActivity::log('role_changed', 'Role pengguna diubah', $user, [
                'old_roles' => $oldRoles,
                'new_roles' => $user->getRoleNames()->all(),
            ]);
        }

        if (! $isEditing) {
            AdminActivity::log('created', 'Pengguna dibuat', $user, [
                'username' => $user->username,
                'roles' => $user->getRoleNames()->all(),
            ]);
        }

        if ($this->photo) {
            $user->clearMediaCollection('avatars');

            $prepared = ImageUpload::prepareForMedia($this->photo, 600, 85);

            try {
                $user->addMedia($prepared['path'])
                    ->usingFileName($prepared['name'])
                    ->toMediaCollection('avatars');
            } finally {
                if ($prepared['cleanup']) {
                    @unlink($prepared['path']);
                }
            }
        }

        if (! $isEditing && ! $user->email_verified_at) {
            session()->flash('status', 'Pengguna dibuat. Akun menunggu verifikasi Super Admin sebelum dapat digunakan.');
        }

        $this->redirectRoute('app.admin.users.index', navigate: true);
    }

    public function updatePassword(): void
    {
        $actor = auth()->user();
        abort_unless($actor?->can('update_user'), 403);
        abort_if($this->user === null, 403);

        // A non super admin must not be able to reset a super admin password.
        abort_if($this->user->hasRole('super_admin') && ! $actor->isSuperAdmin(), 403);

        $this->validate([
            'password' => ['required', 'string', 'max:255', 'min:8', 'same:passwordConfirmation'],
            'passwordConfirmation' => ['required', 'string', 'max:255'],
        ]);

        $this->user->update(['password' => $this->password]);

        AdminActivity::log('password_changed', 'Password pengguna diubah oleh admin', $this->user, [
            'username' => $this->user->username,
        ]);

        $this->reset(['password', 'passwordConfirmation']);
        $this->flashType = 'success';
        $this->flashMessage = 'Password pengguna berhasil diperbarui.';
    }

    public function deleteUser(): void
    {
        $actor = auth()->user();
        abort_unless($actor?->can('delete_user'), 403);

        abort_if(! $this->user || $this->user->id === $actor->id, 403);

        if ($this->user->hasRole('super_admin') && ! $actor->isSuperAdmin()) {
            abort(403);
        }

        $snapshot = [
            'username' => $this->user->username,
            'email' => $this->user->email,
            'roles' => $this->user->getRoleNames()->all(),
        ];

        try {
            DB::transaction(function (): void {
                $this->user->delete();
            });

            AdminActivity::log('deleted', 'Pengguna dihapus', $this->user, $snapshot);

            $this->redirectRoute('app.admin.users.index', navigate: true);
        } catch (QueryException) {
            $this->flashType = 'error';
            $this->flashMessage = 'Pengguna tidak bisa dihapus karena masih terhubung dengan data lain.';
        }
    }

    /**
     * @return Collection<int, Role>
     */
    private function allowedRoles()
    {
        return Role::query()
            ->when(! auth()->user()?->isSuperAdmin(), fn ($query) => $query->where('name', '!=', config('app.super_admin_role', 'super_admin')))
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        $currentRoleId = $this->user?->roles->first()?->getKey();
        $needsRolePassword = $this->canManageRoles
            && (! $this->user?->exists || (string) ($this->form['role_id'] ?? '') !== (string) $currentRoleId);

        return view('livewire.admin.user-form', [
            'roles' => $this->allowedRoles(),
            'avatarUrl' => $this->user?->getFirstMediaUrl('avatars', 'thumb'),
            'editing' => (bool) ($this->user?->exists),
            'canVerifyAccount' => (bool) auth()->user()?->isSuperAdmin(),
            'needsRolePassword' => $needsRolePassword,
            'currentRoleName' => $this->user?->roles->first()?->getAttribute('name'),
            'roleLabel' => fn (?string $name) => $name ? Str::headline($name) : 'Tanpa role',
        ]);
    }
}
