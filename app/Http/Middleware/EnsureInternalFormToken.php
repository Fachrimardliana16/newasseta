<?php

namespace App\Http\Middleware;

use App\Support\InternalFormAccess;
use App\Support\InternalFormMonitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInternalFormToken
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $form): Response
    {
        $token = (string) $request->route('token');

        if (! InternalFormAccess::ipIsAllowed() || ! InternalFormAccess::isTokenValid($form, $token)) {
            InternalFormMonitor::blocked($form, $request);

            abort(404);
        }

        InternalFormMonitor::access($form, $request);

        $response = $next($request);

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $response->headers->set('Cache-Control', 'no-store, private, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
