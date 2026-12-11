<?php

namespace App\Support;

use App\Settings\InternalFormSettings;
use Illuminate\Support\Facades\Route;
use Throwable;

final class InternalFormAccess
{
    public static function isTokenValid(string $form, string $token): bool
    {
        [$enabled, $expected] = self::credentials($form);

        return $enabled
            && is_string($expected)
            && $expected !== ''
            && hash_equals($expected, $token);
    }

    public static function ipIsAllowed(?string $ip = null): bool
    {
        $allowed = config('internal-forms.allowed_ips', []);

        if (! is_array($allowed) || $allowed === []) {
            return true;
        }

        $ip ??= request()->ip();

        return is_string($ip) && in_array($ip, $allowed, true);
    }

    public static function url(string $form): ?string
    {
        [, $token] = self::credentials($form);

        if (! is_string($token) || $token === '') {
            return null;
        }

        $route = match ($form) {
            'complaint' => 'internal.complaints.show',
            'atk' => 'internal.atk.show',
            default => null,
        };

        return $route !== null && Route::has($route)
            ? route($route, ['token' => $token])
            : null;
    }

    /**
     * @return array{0: bool, 1: string}
     */
    private static function credentials(string $form): array
    {
        try {
            $settings = app(InternalFormSettings::class);
        } catch (Throwable $exception) {
            report($exception);

            return [false, ''];
        }

        return match ($form) {
            'complaint' => [(bool) $settings->complaint_enabled, (string) $settings->complaint_token],
            'atk' => [(bool) $settings->atk_enabled, (string) $settings->atk_token],
            default => [false, ''],
        };
    }
}
