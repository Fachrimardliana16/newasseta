<?php

namespace App\Support;

use App\Settings\InternalFormSettings;
use Illuminate\Support\Facades\DB;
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
     * Read the bearer token straight from the settings table. This deliberately
     * bypasses the settings cache so a rotated token is rejected everywhere on
     * the very next request, including Livewire update requests.
     *
     * @return array{0: bool, 1: string}
     */
    private static function credentials(string $form): array
    {
        $tokenKey = match ($form) {
            'complaint' => 'complaint_token',
            'atk' => 'atk_token',
            default => null,
        };

        if ($tokenKey === null) {
            return [false, ''];
        }

        $enabledKey = $form === 'complaint' ? 'complaint_enabled' : 'atk_enabled';

        try {
            $rows = DB::table('settings')
                ->where('group', 'internal_forms')
                ->whereIn('name', [$tokenKey, $enabledKey])
                ->pluck('payload', 'name');

            if ($rows->has($tokenKey)) {
                $token = json_decode((string) $rows->get($tokenKey), true);
                $enabled = json_decode((string) $rows->get($enabledKey, 'true'), true);

                return [
                    $enabled !== false,
                    is_string($token) ? $token : '',
                ];
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        // Fallback for non-database repositories or a not-yet-migrated table.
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
