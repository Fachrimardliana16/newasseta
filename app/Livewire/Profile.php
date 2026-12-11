<?php

namespace App\Livewire;

use App\Models\User;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Profil Saya')]
class Profile extends Component
{
    use WithFileUploads;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    public string $profileMessage = '';

    public string $passwordMessage = '';

    public string $profileMessageType = 'success';

    public string $passwordMessageType = 'success';

    public string $recoveryPassword = '';

    public string $recoveryMessage = '';

    /** @var array<int, string> */
    public array $newRecoveryCodes = [];

    public function mount(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $this->form = [
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'username' => $user->username,
            'email' => $user->email,
        ];
    }

    public function saveProfile(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $validated = $this->validate([
            'form.firstname' => ['required', 'string', 'max:100'],
            'form.lastname' => ['nullable', 'string', 'max:100'],
            'form.username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'form.email' => ['required', 'bail', 'safe_email', Rule::unique('users', 'email')->ignore($user->id)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->update($validated['form']);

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

        $this->photo = null;
        $this->profileMessage = 'Profil berhasil diperbarui.';
        $this->profileMessageType = 'success';
    }

    public function savePassword(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $this->validate([
            'currentPassword' => ['required', 'string', 'max:255'],
            'newPassword' => ['required', 'string', 'max:255', 'min:8', 'same:newPasswordConfirmation'],
        ], [], [
            'currentPassword' => 'password saat ini',
            'newPassword' => 'password baru',
        ]);

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Password saat ini tidak sesuai.');
            $this->passwordMessageType = 'error';
            $this->passwordMessage = 'Password gagal diubah.';

            return;
        }

        $user->update(['password' => $this->newPassword]);

        // Rotate the session and remember token so any other device that was
        // signed in with the old password is logged out.
        $user->forceFill(['remember_token' => Str::random(60)])->save();
        session()->invalidate();
        session()->regenerateToken();
        Auth::login($user);
        session()->regenerate();

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->newPasswordConfirmation = '';
        $this->passwordMessage = 'Password berhasil diubah.';
        $this->passwordMessageType = 'success';
    }

    public function regenerateRecoveryCodes(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User && $user->hasEnabledTwoFactorAuthentication(), 403);

        $this->validate([
            'recoveryPassword' => ['required', 'current_password'],
        ], [
            'recoveryPassword.required' => 'Password wajib diisi untuk membuat kode pemulihan baru.',
            'recoveryPassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $codes = TwoFactorAuth::generateRecoveryCodes();

        $user->forceFill(['two_factor_recovery_codes' => $codes])->save();

        AdminActivity::log('updated', 'Kode pemulihan 2FA dibuat ulang', $user);

        $this->newRecoveryCodes = $codes;
        $this->recoveryPassword = '';
        $this->recoveryMessage = 'Kode pemulihan baru dibuat. Simpan sekarang; kode lama tidak berlaku.';
    }

    public function render()
    {
        return view('livewire.profile', [
            'user' => auth()->user(),
            'avatarUrl' => auth()->user()?->getFirstMediaUrl('avatars', 'thumb'),
        ]);
    }
}
