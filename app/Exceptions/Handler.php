<?php

namespace App\Exceptions;

use App\Models\ExceptionRecord;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e): void {
            if (! $this->shouldReport($e)) {
                return;
            }

            try {
                if (! Schema::hasTable('exception_records')) {
                    return;
                }

                $request = app()->runningInConsole() ? null : request();

                ExceptionRecord::query()->create([
                    'type' => Str::limit($e::class, 255, ''),
                    'code' => Str::limit((string) $e->getCode(), 50, ''),
                    'message' => Str::limit($e->getMessage(), 60000, ''),
                    'file' => Str::limit($e->getFile(), 255, ''),
                    'line' => $e->getLine(),
                    'trace' => Str::limit($e->getTraceAsString(), 60000, ''),
                    'method' => $request?->method() ?? 'CLI',
                    'path' => Str::limit($request?->path() ?? 'console', 255, ''),
                    'query' => $this->encodeRequestData($request?->query() ?? []),
                    'body' => $this->encodeRequestData($request?->except([
                        '_token',
                        'current_password',
                        'password',
                        'password_confirmation',
                    ]) ?? []),
                    'cookies' => '[]',
                    'headers' => '[]',
                    'ip' => $request?->ip(),
                ]);
            } catch (Throwable) {
                // Never let exception logging break error handling.
            }
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function encodeRequestData(array $data): string
    {
        $encoded = json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);

        return is_string($encoded) ? Str::limit($encoded, 60000, '') : '[]';
    }
}
