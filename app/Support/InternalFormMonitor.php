<?php

namespace App\Support;

use App\Models\InternalFormEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Throwable;

final class InternalFormMonitor
{
    public static function access(string $form, Request $request): void
    {
        self::recordOnce($form, InternalFormEvent::EVENT_ACCESS, $request, 60);
    }

    public static function blocked(string $form, Request $request): void
    {
        self::recordOnce($form, InternalFormEvent::EVENT_BLOCKED, $request, 300);
    }

    /**
     * @param  array<string, mixed>  $details
     */
    public static function submission(
        string $form,
        Request $request,
        ?string $name,
        ?string $reference,
        array $details = [],
    ): void {
        self::record($form, InternalFormEvent::EVENT_SUBMISSION, $request, $name, $reference, $details);
    }

    private static function recordOnce(string $form, string $event, Request $request, int $seconds): void
    {
        $key = 'internal-form-monitor:'.$form.':'.$event.':'.sha1((string) $request->ip());

        if (! Cache::add($key, true, $seconds)) {
            return;
        }

        self::record($form, $event, $request);
    }

    /**
     * @param  array<string, mixed>  $details
     */
    private static function record(
        string $form,
        string $event,
        Request $request,
        ?string $name = null,
        ?string $reference = null,
        array $details = [],
    ): void {
        try {
            InternalFormEvent::query()->create([
                'form' => $form,
                'event' => $event,
                'ip' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
                'name' => $name !== null ? mb_substr($name, 0, 255) : null,
                'reference' => $reference !== null ? mb_substr($reference, 0, 64) : null,
                'details' => $details === [] ? null : $details,
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
