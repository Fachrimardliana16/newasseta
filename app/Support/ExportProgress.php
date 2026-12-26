<?php

namespace App\Support;

/**
 * Tracks per-item progress of long-running export/print requests.
 *
 * Progress is stored as a small JSON file so the polling request can read
 * updates made by the rendering request regardless of the cache driver.
 */
final class ExportProgress
{
    private const TTL = 900;

    private const PRUNE_AFTER = 1800;

    /** @var array<string, array{done: int, total: int, stage: string, updated_at: int}> */
    private static array $state = [];

    public static function start(?string $key, int $total, string $stage = 'Menyiapkan dokumen…'): void
    {
        $key = self::normalize($key);

        if ($key === null) {
            return;
        }

        self::prune();

        $state = [
            'done' => 0,
            'total' => max(1, $total),
            'stage' => $stage,
            'updated_at' => time(),
        ];

        self::$state[$key] = $state;
        self::write($key, $state);
    }

    public static function advance(?string $key, int $amount = 1, ?string $stage = null): void
    {
        $key = self::normalize($key);

        if ($key === null || $amount <= 0) {
            return;
        }

        $state = self::$state[$key] ?? self::read($key);

        if ($state === null) {
            return;
        }

        $state['done'] = min((int) $state['total'], (int) $state['done'] + $amount);

        if ($stage !== null) {
            $state['stage'] = $stage;
        }

        $state['updated_at'] = time();
        self::$state[$key] = $state;
        self::write($key, $state);
    }

    public static function finish(?string $key, string $stage = 'Selesai'): void
    {
        $key = self::normalize($key);

        if ($key === null) {
            return;
        }

        $state = self::$state[$key] ?? self::read($key);

        if ($state === null) {
            return;
        }

        $state['done'] = (int) $state['total'];
        $state['stage'] = $stage;
        $state['updated_at'] = time();
        self::$state[$key] = $state;
        self::write($key, $state);
    }

    /**
     * @return array{done: int, total: int, percent: int, stage: string}|null
     */
    public static function get(?string $key): ?array
    {
        $key = self::normalize($key);

        if ($key === null) {
            return null;
        }

        $state = self::read($key);

        if ($state === null || time() - (int) ($state['updated_at'] ?? 0) > self::TTL) {
            return null;
        }

        $total = max(1, (int) $state['total']);
        $done = max(0, min($total, (int) $state['done']));

        return [
            'done' => $done,
            'total' => $total,
            'percent' => (int) floor(($done / $total) * 100),
            'stage' => (string) ($state['stage'] ?? ''),
        ];
    }

    public static function forget(?string $key): void
    {
        $key = self::normalize($key);

        if ($key === null) {
            return;
        }

        unset(self::$state[$key]);
        @unlink(self::path($key));
    }

    private static function normalize(?string $key): ?string
    {
        if (! is_string($key)) {
            return null;
        }

        $key = trim($key);

        return preg_match('/^[A-Za-z0-9_-]{8,80}$/', $key) === 1 ? $key : null;
    }

    private static function path(string $key): string
    {
        return storage_path('app/export-progress/'.$key.'.json');
    }

    /**
     * @param  array{done: int, total: int, stage: string, updated_at: int}  $state
     */
    private static function write(string $key, array $state): void
    {
        $path = self::path($key);
        $directory = dirname($path);

        if (! is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        @file_put_contents($path, json_encode($state), LOCK_EX);
    }

    /**
     * @return array{done: int, total: int, stage: string, updated_at: int}|null
     */
    private static function read(string $key): ?array
    {
        $path = self::path($key);

        if (! is_file($path)) {
            return null;
        }

        $raw = @file_get_contents($path);

        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);

        return is_array($data) && isset($data['done'], $data['total']) ? $data : null;
    }

    private static function prune(): void
    {
        $directory = storage_path('app/export-progress');

        if (! is_dir($directory)) {
            return;
        }

        foreach (glob($directory.'/*.json') ?: [] as $file) {
            if (is_file($file) && time() - (int) @filemtime($file) > self::PRUNE_AFTER) {
                @unlink($file);
            }
        }
    }
}
