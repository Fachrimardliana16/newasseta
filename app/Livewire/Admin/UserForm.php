<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Settings\MailSettings;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Form Pengguna')]
class UserForm extends Component
{
    use WithFileUploads;

    public ?User $user = null;

    public bool $canManageRoles = false;

    public bool $isSelf = false;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $password = '';

    public string $passwordConfirmation = '';

    public string $adminPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(?User $user = null): void
    {
        $actor = auth()->user();
        $this->user = $user;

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

    public function save(): void
    {
        $isEditing = (bool) ($this->user?->exists);
        abort_unless(auth()->user()?->can($isEditing ? 'update_user' : 'create_user'), 403);

        $currentRoleId = $isEditing ? $this->user?->roles->first()?->getKey() : null;
        $requestedRoleId = $this->canManageRoles ? ($this->form['role_id'] ?? null) : $currentRoleId;
        $roleWillChange = $this->canManageRoles && (string) $requestedRoleId !== (string) $currentRoleId;

        $rules = [
            'form.username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($this->user?->id)],
            'form.email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user?->id)],
            'form.firstname' => ['required', 'string', 'max:255'],
            'form.lastname' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($this->canManageRoles) {
            $rules['form.role_id'] = ['nullable', 'integer', Rule::in($this->allowedRoles()->pluck('id')->all())];
        }

        if (! $isEditing) {
            $rules['form.password'] = ['required', 'string', 'min:8', 'same:form.password_confirmation'];
            $rules['form.password_confirmation'] = ['required', 'string'];
        }

        if ($roleWillChange) {
            $rules['adminPassword'] = ['required', 'current_password'];
        }

        $this->validate($rules, [], [
            'adminPassword' => 'password Anda',
        ]);

        $data = [
            'username' => $this->form['username'],
            'email' => $this->form['email'],
            'firstname' => $this->form['firstname'],
            'lastname' => $this->form['lastname'],
        ];

        if (! $isEditing) {
            $data['password'] = $this->form['password'];
            $data['email_verified_at'] = $this->form['verify_email_now'] ? now() : null;
        }

        $user = $isEditing ? $this->user : new User;
        $user->fill($data);

        if ($isEditing && $this->form['verify_email_now'] && ! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        try {
            $user->save();
        } catch (QueryException) {
            $this->addError('form.username', 'Data pengguna gagal disimpan. Periksa kembali username dan email.');

            return;
        }

        $oldRoles = $user->getRoleNames()->all();

        if ($this->canManageRoles) {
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

        if (! $isEditing && ! $user->email_verified_at && ! $this->sendVerificationEmail($user)) {
            session()->flash('error', $this->flashMessage);
        }

        $this->redirectRoute('app.admin.users.index', navigate: true);
    }

    public function resendVerification(): void
    {
        abort_unless(auth()->user()?->can('update_user') && $this->user, 403);

        if ($this->user->email_verified_at) {
            $this->flashType = 'success';
            $this->flashMessage = 'Email pengguna sudah terverifikasi.';

            return;
        }

        if ($this->sendVerificationEmail($this->user)) {
            AdminActivity::log('verification_resent', 'Email verifikasi dikirim ulang', $this->user, [
                'email' => $this->user->email,
            ]);
            $this->flashType = 'success';
            $this->flashMessage = 'Email verifikasi berhasil dikirim ke '.$this->user->email.'.';
        }
    }

    public function updatePassword(): void
    {
        abort_unless(auth()->user()?->can('update_user'), 403);

        $this->validate([
            'password' => ['required', 'string', 'min:8', 'same:passwordConfirmation'],
            'passwordConfirmation' => ['required', 'string'],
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

    private function sendVerificationEmail(User $user): bool
    {
        try {
            app(MailSettings::class)->loadMailSettingsToConfig();
            $user->sendEmailVerificationNotification();

            return true;
        } catch (\Throwable $exception) {
            $this->flashType = 'error';
            $this->flashMessage = 'Email verifikasi gagal dikirim: '.$exception->getMessage();

            return false;
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Role>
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
            'needsRolePassword' => $needsRolePassword,
            'currentRoleName' => $this->user?->roles->first()?->getAttribute('name'),
            'roleLabel' => fn (?string $name) => $name ? Str::headline($name) : 'Tanpa role',
        ]);
    }
}
