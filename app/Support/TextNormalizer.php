<?php

namespace App\Support;

final class TextNormalizer
{
    /**
     * Common abbreviations that should stay fully uppercase in display names.
     *
     * @var array<int, string>
     */
    private const ACRONYMS = [
        'AC', 'APAR', 'APD', 'ASN', 'ATK', 'BBM', 'BHP', 'BUMN', 'BUMD', 'BPKB',
        'CCTV', 'CV', 'GA', 'HP', 'HR', 'IT', 'KM', 'KTP', 'LCD', 'LED', 'OB',
        'P3K', 'PC', 'PDAM', 'PK', 'PLN', 'PNS', 'POLRI', 'PPPK', 'PT', 'RKA',
        'RKAP', 'RT', 'RW', 'SD', 'SIM', 'SMA', 'SMK', 'SMP', 'SOP', 'SPBU',
        'STNK', 'TBK', 'TNI', 'TV', 'UPT', 'UPTD', 'UPS', 'VIP', 'WA', 'WC',
    ];

    public static function titleCase(?string $value): string
    {
        $normalized = trim((string) preg_replace('/\s+/u', ' ', (string) $value));

        if ($normalized === '') {
            return '';
        }

        return implode(' ', array_map(static function (string $word): string {
            $letters = preg_replace('/[^\p{L}]/u', '', $word) ?? '';

            if ($letters !== '' && in_array(mb_strtoupper($letters, 'UTF-8'), self::ACRONYMS, true)) {
                return mb_strtoupper($word, 'UTF-8');
            }

            $lower = mb_strtolower($word, 'UTF-8');

            return preg_replace_callback(
                '/(^|[^\p{L}\p{N}\'’])(\p{L})/u',
                static fn (array $matches): string => $matches[1].mb_strtoupper($matches[2], 'UTF-8'),
                $lower,
            ) ?? $lower;
        }, explode(' ', $normalized)));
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
