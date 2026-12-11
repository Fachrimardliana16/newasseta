<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent clickjacking (frame-ancestors below is the modern equivalent
        // and takes precedence in browsers that support CSP).
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Prevent MIME type sniffing. Uploaded files are served with a
        // server-derived content type, so this stops them being re-interpreted.
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Strict Transport Security (HTTPS only)
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Content Security Policy (Google Fonts is used by the app layouts).
        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self'",
            // Alpine.js and Livewire evaluate expressions, which requires
            // 'unsafe-eval'. Inline handlers are also used by the Blade views.
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "img-src 'self' data: blob: https:",
            "font-src 'self' data: https://fonts.gstatic.com",
            "connect-src 'self'",
        ]));

        // Isolate the browsing context and stop other origins from embedding
        // our responses as a subresource.
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // Referrer Policy. Route middleware may already set a stricter value
        // for internal forms, so do not overwrite it.
        if (! $response->headers->has('Referrer-Policy')) {
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }

        // Permissions Policy. Only list features the browser actually recognises
        // as Permissions-Policy directives; anything else logs
        // "Unrecognized feature" and is ignored. `interest-cohort` (FLoC) and
        // `browsing-topics` are Privacy Sandbox controls, not Permissions-Policy
        // features, so they are intentionally absent.
        $response->headers->set(
            'Permissions-Policy',
            'accelerometer=(), autoplay=(self), camera=(self), display-capture=(), encrypted-media=(), fullscreen=(self), geolocation=(self), gyroscope=(), magnetometer=(), microphone=(), midi=(), payment=(), picture-in-picture=(self), publickey-credentials-get=(self), screen-wake-lock=(), usb=(), xr-spatial-tracking=()',
        );

        // Never let a shared cache store authenticated responses.
        if ($request->user() !== null) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
