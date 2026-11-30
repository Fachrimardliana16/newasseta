<?php

namespace App\Support;

final class Terbilang
{
    private const SATUAN = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

    public static function convert(float|int $nilai): string
    {
        $nilai = abs((int) round($nilai));

        if ($nilai === 0) {
            return 'nol';
        }

        return trim(preg_replace('/\s+/', ' ', self::spell($nilai)));
    }

    private static function spell(int $nilai): string
    {
        if ($nilai < 12) {
            return self::SATUAN[$nilai];
        }

        if ($nilai < 20) {
            return self::spell($nilai - 10).' belas';
        }

        if ($nilai < 100) {
            return self::spell(intdiv($nilai, 10)).' puluh '.self::spell($nilai % 10);
        }

        if ($nilai < 200) {
            return 'seratus '.self::spell($nilai - 100);
        }

        if ($nilai < 1000) {
            return self::spell(intdiv($nilai, 100)).' ratus '.self::spell($nilai % 100);
        }

        if ($nilai < 2000) {
            return 'seribu '.self::spell($nilai - 1000);
        }

        if ($nilai < 1_000_000) {
            return self::spell(intdiv($nilai, 1000)).' ribu '.self::spell($nilai % 1000);
        }

        if ($nilai < 1_000_000_000) {
            return self::spell(intdiv($nilai, 1_000_000)).' juta '.self::spell($nilai % 1_000_000);
        }

        if ($nilai < 1_000_000_000_000) {
            return self::spell(intdiv($nilai, 1_000_000_000)).' miliar '.self::spell($nilai % 1_000_000_000);
        }

        return self::spell(intdiv($nilai, 1_000_000_000_000)).' triliun '.self::spell($nilai % 1_000_000_000_000);
    }
}
