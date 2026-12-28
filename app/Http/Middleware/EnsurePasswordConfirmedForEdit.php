<?php

namespace App\Http\Middleware;

use App\Support\PasswordConfirmation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordConfirmedForEdit
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = (string) $request->route()?->getName();

        if ($request->user() !== null
            && $routeName !== ''
            && str_ends_with($routeName, '.edit')
            && ! PasswordConfirmation::isFresh()) {
            abort(403, 'Konfirmasi password diperlukan untuk membuka halaman edit.');
        }

        return $next($request);
    }
}
