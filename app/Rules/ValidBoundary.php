<?php

namespace App\Rules;

use App\Support\GeoBoundary;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidBoundary implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === []) {
            return;
        }

        if (! is_array($value)) {
            $fail('Batas area tidak valid.');

            return;
        }

        foreach ($value as $point) {
            $lat = is_array($point) ? ($point['lat'] ?? $point[0] ?? null) : null;
            $lng = is_array($point) ? ($point['lng'] ?? $point[1] ?? null) : null;

            if (! is_numeric($lat) || ! is_numeric($lng)
                || (float) $lat < -90 || (float) $lat > 90
                || (float) $lng < -180 || (float) $lng > 180) {
                $fail('Setiap titik batas area harus memiliki koordinat yang valid.');

                return;
            }
        }

        $points = GeoBoundary::normalizePoints($value);

        if (count($points) < 3) {
            $fail('Batas area minimal memiliki 3 titik yang berbeda.');

            return;
        }

        if (count($points) > GeoBoundary::MAX_POINTS) {
            $fail('Batas area maksimal '.GeoBoundary::MAX_POINTS.' titik.');

            return;
        }

        if (GeoBoundary::areaSquareMeters($points) <= 0.5) {
            $fail('Titik batas area harus membentuk bidang dengan luas lebih dari nol.');
        }
    }
}
