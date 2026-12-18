<?php

namespace App\Support;

final class TextNormalizer
{
    public static function uppercase(?string $value): string
    {
        $normalized = trim((string) preg_replace('/\s+/u', ' ', (string) $value));

        return $normalized === '' ? '' : mb_strtoupper($normalized, 'UTF-8');
    }

    public static function licensePlate(?string $value): string
    {
        $upper = mb_strtoupper(trim((string) $value), 'UTF-8');
        $compact = preg_replace('/[^A-Z0-9]/', '', $upper) ?? '';

        if (preg_match('/^([A-Z]{1,2})([0-9]{1,4})([A-Z]{1,3})$/', $compact, $matches) === 1) {
            return $matches[1].' '.$matches[2].' '.$matches[3];
        }

        return preg_replace('/\s+/', ' ', $upper) ?? $upper;
    }
}
