<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Masuk — Asseta')]
class Login extends Component
{
    public string $username = '';

    public string $password = '';

    public bool $remember = false;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute('app.dashboard');
        }
    }

    public function login()
    {
        $credentials = $this->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'app-login:'.Str::transliterate(Str::lower($this->username).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($throttleKey).' detik.',
            ]);
        }

        if (! Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        $user = Auth::user();

        if (! $user instanceof User || ! $user->hasVerifiedEmail()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            throw ValidationException::withMessages([
                'username' => 'Akun Anda belum diverifikasi oleh Super Admin. Hubungi admin untuk mengaktifkan akun.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        if ($user->hasRole('staff_ob') && ! $user->hasAnyRole(['super_admin', 'admin', 'staff_administrasi'])) {
            session()->forget('url.intended');

            return redirect()->route('app.ob-reports');
        }

        return redirect()->intended(route('app.dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
