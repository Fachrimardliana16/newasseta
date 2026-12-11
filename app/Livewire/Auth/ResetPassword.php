<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Reset Password — Asseta')]
class ResetPassword extends Component
{
    public string $token = '';

    public string $email = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public function mount(string $token): void
    {
        if (Auth::check()) {
            $this->redirectRoute('app.dashboard');

            return;
        }

        $this->token = $token;
        $this->email = (string) request()->query('email', '');
    }

    public function resetPassword()
    {
        $throttleKey = 'password-reset:'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $this->addError('email', 'Terlalu banyak percobaan reset password. Coba lagi dalam '.RateLimiter::availableIn($throttleKey).' detik.');

            return;
        }

        RateLimiter::hit($throttleKey, 600);

        $this->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'bail', 'safe_email'],
            'password' => ['required', 'string', 'max:255', 'min:8', 'same:passwordConfirmation'],
            'passwordConfirmation' => ['required', 'string', 'max:255'],
        ]);

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->passwordConfirmation,
                'token' => $this->token,
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            session()->flash('status', 'Password berhasil diubah. Silakan masuk dengan password baru Anda.');

            return $this->redirectRoute('app.login');
        }

        $this->addError('email', match ($status) {
            Password::INVALID_TOKEN => 'Tautan reset tidak valid atau sudah kedaluwarsa.',
            // Do not confirm whether an address is registered.
            Password::INVALID_USER => 'Tautan reset tidak valid atau sudah kedaluwarsa.',
            Password::RESET_THROTTLED => 'Terlalu banyak percobaan. Coba lagi beberapa saat lagi.',
            default => 'Password tidak dapat direset. Silakan minta tautan baru.',
        });
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
