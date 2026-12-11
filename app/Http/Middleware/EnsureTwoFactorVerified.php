<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return $next($request);
        }

        if ($user->hasEnabledTwoFactorAuthentication()) {
            if ($request->session()->get('2fa_passed') !== true) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('app.login')
                    ->with('status', 'Sesi berakhir. Silakan masuk kembali dan verifikasi 2FA.');
            }

            return $next($request);
        }

        if ($user->requiresTwoFactorAuthentication() && ! $request->routeIs('app.two-factor.setup')) {
            return redirect()->route('app.two-factor.setup');
        }

        return $next($request);
    }
}
