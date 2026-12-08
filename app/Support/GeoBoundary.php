<?php

namespace App\Support;

/**
 * Helpers for a single, simple GeoJSON polygon boundary (WGS84).
 *
 * Polygons are stored as GeoJSON in a JSON column so they work on any MySQL
 * version without spatial types or axis-order surprises.
 */
class GeoBoundary
{
    public const MAX_POINTS = 500;

    private const EARTH_RADIUS = 6378137.0;

    /**
     * @param  array<int, mixed>  $points
     * @return array<int, array{lat: float, lng: float}>
     */
    public static function normalizePoints(array $points): array
    {
        $normalized = [];

        foreach ($points as $point) {
            if (! is_array($point)) {
                continue;
            }

            $lat = $point['lat'] ?? $point[0] ?? null;
            $lng = $point['lng'] ?? $point[1] ?? null;

            if (! is_numeric($lat) || ! is_numeric($lng)) {
                continue;
            }

            $lat = (float) $lat;
            $lng = (float) $lng;

            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                continue;
            }

            $last = end($normalized);

            if ($last !== false && abs($last['lat'] - $lat) < 1e-9 && abs($last['lng'] - $lng) < 1e-9) {
                continue;
            }

            $normalized[] = ['lat' => $lat, 'lng' => $lng];
        }

        if (count($normalized) > 2) {
            $first = $normalized[0];
            $last = end($normalized);

            if (abs($first['lat'] - $last['lat']) < 1e-9 && abs($first['lng'] - $last['lng']) < 1e-9) {
                array_pop($normalized);
            }
        }

        return $normalized;
    }

    /**
     * @param  array<int, mixed>  $points
     * @return array{type: string, coordinates: array<int, array<int, array{0: float, 1: float}>>}|null
     */
    public static function toGeoJson(array $points): ?array
    {
        $points = self::normalizePoints($points);

        if (count($points) < 3) {
            return null;
        }

        $ring = array_map(fn (array $point): array => [$point['lng'], $point['lat']], $points);
        $ring[] = $ring[0];

        return ['type' => 'Polygon', 'coordinates' => [$ring]];
    }

    /**
     * @return array<int, array{lat: float, lng: float}>
     */
    public static function fromGeoJson(mixed $geojson): array
    {
        if (! is_array($geojson) || ($geojson['type'] ?? null) !== 'Polygon') {
            return [];
        }

        $ring = $geojson['coordinates'][0] ?? null;

        if (! is_array($ring)) {
            return [];
        }

        $points = [];

        foreach ($ring as $coordinate) {
            if (! is_array($coordinate) || count($coordinate) < 2) {
                continue;
            }

            $points[] = ['lat' => $coordinate[1], 'lng' => $coordinate[0]];
        }

        return self::normalizePoints($points);
    }

    /**
     * Approximate area in square metres using an equirectangular projection
     * around the polygon's mean latitude. Accurate enough for land parcels.
     *
     * @param  array<int, mixed>  $points
     */
    public static function areaSquareMeters(array $points): float
    {
        $points = self::normalizePoints($points);
        $count = count($points);

        if ($count < 3) {
            return 0.0;
        }

        $meanLat = array_sum(array_column($points, 'lat')) / $count;
        $cos = cos(deg2rad($meanLat));

        $projected = array_map(fn (array $point): array => [
            deg2rad($point['lng']) * self::EARTH_RADIUS * $cos,
            deg2rad($point['lat']) * self::EARTH_RADIUS,
        ], $points);

        $area = 0.0;

        for ($index = 0; $index < $count; $index++) {
            $next = ($index + 1) % $count;
            $area += $projected[$index][0] * $projected[$next][1]
                - $projected[$next][0] * $projected[$index][1];
        }

        return abs($area) / 2;
    }
}
