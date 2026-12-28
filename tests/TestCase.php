<?php

namespace Tests;

use App\Models\User;
use App\Support\TwoFactorAuth;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function enableTwoFactorFor(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => TwoFactorAuth::generateSecret(),
            'two_factor_recovery_codes' => [],
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->withSession(['2fa_passed' => true]);
    }

    protected function confirmSensitivePassword(): void
    {
        $now = now()->timestamp;

        session([\App\Support\PasswordConfirmation::SESSION_KEY => $now]);
        $this->withSession([\App\Support\PasswordConfirmation::SESSION_KEY => $now]);
    }
}
