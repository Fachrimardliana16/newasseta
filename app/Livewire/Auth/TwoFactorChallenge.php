<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Verifikasi 2FA — Asseta')]
class TwoFactorChallenge extends Component
{
    public string $code = '';

    public bool $recoveryMode = false;

    public string $account = '';

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute('app.dashboard');

            return;
        }

        $user = $this->pendingUser();

        if ($user === null) {
            $this->redirectRoute('app.login');

            return;
        }

        $this->account = $user->username;
    }

    public function toggleRecoveryMode(): void
    {
        $this->recoveryMode = ! $this->recoveryMode;
        $this->code = '';
        $this->resetValidation();
    }

    public function verify()
    {
        $user = $this->requirePendingUser();

        $throttleKey = '2fa-verify:'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            throw ValidationException::withMessages([
                'code' => 'Terlalu banyak percobaan. Coba lagi dalam '.max(1, (int) ceil(RateLimiter::availableIn($throttleKey) / 60)).' menit.',
            ]);
        }

        RateLimiter::hit($throttleKey, 300);

        $this->validate([
            'code' => ['required', 'string', 'max:20'],
        ], [
            'code.required' => 'Kode verifikasi wajib diisi.',
        ]);

        if ($this->recoveryMode) {
            $code = TwoFactorAuth::normalizeRecoveryCode($this->code);
            $codes = $user->twoFactorRecoveryCodes();
            $index = array_search($code, $codes, true);

            if ($index === false) {
                throw ValidationException::withMessages([
                    'code' => 'Kode pemulihan tidak valid.',
                ]);
            }

            unset($codes[$index]);
            $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();
        } elseif (! TwoFactorAuth::verify((string) $user->two_factor_secret, $this->code)) {
            throw ValidationException::withMessages([
                'code' => 'Kode 2FA tidak valid. Pastikan tanggal & jam perangkat disetel otomatis, lalu masukkan kode terbaru.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $remember = (bool) session('2fa.remember', false);
        $intended = session('2fa.intended');

        session()->forget(['2fa.pending_user_id', '2fa.remember', '2fa.expires_at', '2fa.intended']);

        Auth::login($user, $remember);
        session()->regenerate();
        session()->put('2fa_passed', true);

        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        $home = $user->hasRole('staff_ob') && ! $user->hasAnyRole(['super_admin', 'admin', 'staff_administrasi'])
            ? route('app.ob-reports')
            : route('app.dashboard');

        if (is_string($intended) && str_starts_with($intended, url('/'))) {
            return redirect()->to($intended);
        }

        return redirect()->to($home);
    }

    public function render()
    {
        return view('livewire.auth.two-factor-challenge');
    }

    private function pendingUser(): ?User
    {
        $userId = session('2fa.pending_user_id');
        $expiresAt = (int) session('2fa.expires_at', 0);

        if (! is_string($userId) || $userId === '' || $expiresAt < now()->timestamp) {
            return null;
        }

        $user = User::query()->find($userId);

        if (! $user instanceof User || ! $user->hasEnabledTwoFactorAuthentication()) {
            return null;
        }

        return $user;
    }

    private function requirePendingUser(): User
    {
        $user = $this->pendingUser();

        abort_if($user === null, 403);

        return $user;
    }
}
