<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
use App\Support\GeoBoundary;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Peta Aset')]
class AssetMapIndex extends Component
{
    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_asset'), 403);
    }

    public function render()
    {
        $mapAssets = Asset::query()
            ->with([
                'categoryAsset',
                'conditionAsset',
                'assetsStatus',
                'latestMutation.AssetsMutationemployee',
                'latestMutation.AssetsMutationlocation',
            ])
            ->where(function ($query): void {
                $query->where(function ($query): void {
                    $query->whereNotNull('latitude')->whereNotNull('longitude');
                })->orWhereNotNull('boundary_geojson');
            })
            ->orderBy('name')
            ->get()
            ->map(function (Asset $asset): array {
                $mutation = $asset->latestMutation;
                $holder = $mutation?->AssetsMutationemployee?->name
                    ?? $mutation?->AssetsMutationlocation?->name
                    ?? 'Di Gudang';
                $boundary = $asset->boundaryPoints();
                $hasPoint = $asset->latitude !== null && $asset->longitude !== null;
                $hasArea = count($boundary) >= 3;
                $centerLat = $hasPoint ? (float) $asset->latitude : null;
                $centerLng = $hasPoint ? (float) $asset->longitude : null;

                if (! $hasPoint && $boundary !== []) {
                    $centerLat = array_sum(array_column($boundary, 'lat')) / count($boundary);
                    $centerLng = array_sum(array_column($boundary, 'lng')) / count($boundary);
                }

                $mapsQuery = $centerLat !== null && $centerLng !== null
                    ? number_format($centerLat, 7, '.', '').','.number_format($centerLng, 7, '.', '')
                    : null;

                return [
                    'id' => (string) $asset->getKey(),
                    'name' => $asset->name,
                    'assets_number' => $asset->assets_number,
                    'category' => $asset->categoryAsset?->getAttribute('display_name'),
                    'condition' => $asset->conditionAsset?->name,
                    'status' => $asset->assetsStatus?->name,
                    'holder' => $holder,
                    'address' => $asset->map_address,
                    'latitude' => $hasPoint ? (float) $asset->latitude : null,
                    'longitude' => $hasPoint ? (float) $asset->longitude : null,
                    'center_latitude' => $centerLat,
                    'center_longitude' => $centerLng,
                    'boundary' => $boundary,
                    'area' => $hasArea ? GeoBoundary::areaSquareMeters($boundary) : null,
                    'has_point' => $hasPoint,
                    'has_area' => $hasArea,
                    'photo_url' => $asset->photoUrl(),
                    'url' => route('app.assets.show', $asset),
                    'edit_url' => route('app.assets.edit', $asset),
                    'google_maps_url' => $mapsQuery !== null ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($mapsQuery) : null,
                    'google_maps_directions_url' => $mapsQuery !== null ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($mapsQuery) : null,
                ];
            })
            ->values();

        return view('livewire.assets.asset-map-index', [
            'mapAssets' => $mapAssets,
            'unmappedCount' => Asset::query()
                ->where(fn ($query) => $query->whereNull('latitude')->orWhereNull('longitude'))
                ->whereNull('boundary_geojson')
                ->count(),
        ]);
    }
}
