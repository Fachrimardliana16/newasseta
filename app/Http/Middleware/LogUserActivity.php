<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log only authenticated user activities
        if (auth()->check()) {
            $user = auth()->user();

            // Log sensitive operations
            if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
                Log::channel('activity')->info('User Activity', [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'ip' => $request->ip(),
                    'method' => $request->method(),
                    'url' => $this->safeUrl($request),
                    'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
                    'timestamp' => now(),
                ]);
            }
        }

        return $response;
    }

    /**
     * Strip credentials and one-time tokens from the logged URL so secrets never
     * end up in a log file that admins can read.
     */
    private function safeUrl(Request $request): string
    {
        $sensitive = ['password', 'token', 'signature', 'secret', 'api_key', 'key', 'code'];

        $query = collect($request->query())
            ->map(fn ($value, $key) => in_array(strtolower((string) $key), $sensitive, true) ? '[redacted]' : $value)
            ->all();

        $url = $request->url();

        return $query === [] ? $url : $url.'?'.http_build_query($query);
    }
}
