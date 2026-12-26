<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\AdminActivity;
use App\Support\TwoFactorAuth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Milon\Barcode\Facades\DNS2DFacade;

#[Layout('layouts.app')]
#[Title('Aktifkan 2FA — Asseta')]
class TwoFactorSetup extends Component
{
    public string $code = '';

    public string $secret = '';

    public string $qrSvg = '';

    /** @var array<int, string> */
    public array $recoveryCodes = [];

    public function mount(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $this->redirectRoute('app.dashboard');

            return;
        }

        $this->secret = (string) session('2fa.setup_secret');

        if ($this->secret === '') {
            $this->secret = TwoFactorAuth::generateSecret();
            session()->put('2fa.setup_secret', $this->secret);
        }

        try {
            $this->qrSvg = DNS2DFacade::getBarcodeSVG(
                TwoFactorAuth::provisioningUri($this->secret, $user->username ?: $user->email),
                'QRCODE',
                4,
                4,
            );
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    public function confirm(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $this->redirectRoute('app.dashboard');

            return;
        }

        $this->validate([
            'code' => ['required', 'string', 'max:10'],
        ], [
            'code.required' => 'Kode autentikator wajib diisi.',
        ]);

        if (! TwoFactorAuth::verify($this->secret, $this->code)) {
            throw ValidationException::withMessages([
                'code' => 'Kode 2FA tidak valid. Pastikan tanggal & jam perangkat disetel otomatis, lalu masukkan kode terbaru.',
            ]);
        }

        $codes = TwoFactorAuth::generateRecoveryCodes();

        $user->forceFill([
            'two_factor_secret' => $this->secret,
            'two_factor_recovery_codes' => $codes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        session()->forget('2fa.setup_secret');
        session()->put('2fa_passed', true);

        $this->recoveryCodes = $codes;

        AdminActivity::log('updated', '2FA diaktifkan', $user, [
            'method' => 'totp',
        ]);
    }

    public function finish(): void
    {
        $this->redirectRoute('app.dashboard');
    }

    public function render()
    {
        return view('livewire.auth.two-factor-setup');
    }
}
