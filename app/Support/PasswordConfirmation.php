<?php

namespace App\Support;

final class PasswordConfirmation
{
    public const SESSION_KEY = 'sensitive_actions_confirmed_at';

    public const TTL = 120;

    public const PROTECTED_LIVEWIRE_METHODS = [
        'delete',
        'bulkDelete',
        'deleteUser',
        'deleteEmployee',
        'openEdit',
        'edit',
        'updatePassword',
        'revokeShare',
        'removeLogo',
        'removeAssignee',
        'removeCartItem',
        'removeDocument',
        'removeItem',
        'removeReceipt',
        'removeTax',
    ];

    public static function confirm(): void
    {
        session([self::SESSION_KEY => now()->timestamp]);
    }

    public static function isFresh(?int $ttl = null): bool
    {
        if (! auth()->check()) {
            return false;
        }

        $confirmedAt = session(self::SESSION_KEY);

        return is_numeric($confirmedAt)
            && (time() - (int) $confirmedAt) <= ($ttl ?? self::TTL);
    }

    public static function forget(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
