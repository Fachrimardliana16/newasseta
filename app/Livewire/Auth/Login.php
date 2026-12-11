<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
            'password' => ['required', 'string', 'max:255'],
        ]);

        $ipKey = 'app-login-ip:'.request()->ip();
        $throttleKey = 'app-login:'.Str::transliterate(Str::lower($this->username).'|'.request()->ip());

        // Two independent limiters: one slows password spraying against many
        // accounts from a single IP, the other slows guessing on one account.
        if (RateLimiter::tooManyAttempts($ipKey, 20) || RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipKey),
            );

            Log::warning('Login diblokir sementara karena terlalu banyak percobaan.', [
                'username' => $this->username,
                'ip' => request()->ip(),
                'retry_after' => $seconds,
            ]);

            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan. Coba lagi dalam '.$seconds.' detik.',
            ]);
        }

        RateLimiter::hit($ipKey, 300);

        if (! Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($throttleKey, 60);

            Log::warning('Login gagal.', [
                'username' => $this->username,
                'ip' => request()->ip(),
            ]);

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
        RateLimiter::clear($ipKey);

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $intended = session('url.intended');
            $remember = $this->remember;

            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            session()->put('2fa.pending_user_id', $user->getKey());
            session()->put('2fa.remember', $remember);
            session()->put('2fa.expires_at', now()->addMinutes(10)->timestamp);

            if (is_string($intended) && $intended !== '') {
                session()->put('2fa.intended', $intended);
            }

            return redirect()->route('app.two-factor.challenge');
        }

        session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        if ($user->requiresTwoFactorAuthentication()) {
            return redirect()->route('app.two-factor.setup');
        }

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
