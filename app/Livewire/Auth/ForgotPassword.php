<?php

namespace App\Livewire\Auth;

use App\Settings\MailSettings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Lupa Password — Asseta')]
class ForgotPassword extends Component
{
    public string $email = '';

    public string $statusMessage = '';

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute('app.dashboard');
        }
    }

    public function send(): void
    {
        $ipKey = 'password-email-ip:'.request()->ip();

        // Without this an attacker can use the reset form as an email bomb and
        // as an oracle to probe which addresses are registered.
        if (RateLimiter::tooManyAttempts($ipKey, 5)) {
            $this->addError('email', 'Terlalu banyak permintaan reset password. Coba lagi dalam '.RateLimiter::availableIn($ipKey).' detik.');

            return;
        }

        RateLimiter::hit($ipKey, 600);

        $validated = $this->validate([
            'email' => ['required', 'bail', 'safe_email'],
        ]);

        try {
            app(MailSettings::class)->loadMailSettingsToConfig();
        } catch (\Throwable $exception) {
            report($exception);
        }

        try {
            $status = Password::sendResetLink($validated);
        } catch (\Throwable $exception) {
            report($exception);
            $status = Password::RESET_LINK_SENT;
        }

        if ($status === Password::RESET_THROTTLED) {
            $this->addError('email', 'Terlalu banyak permintaan. Coba lagi beberapa saat lagi.');

            return;
        }

        // Do not reveal whether an email address exists.
        $this->statusMessage = 'Jika email terdaftar, tautan reset password telah dikirim. Periksa kotak masuk dan folder spam.';
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
