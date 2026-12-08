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

                return [
                    'id' => (string) $asset->getKey(),
                    'name' => $asset->name,
                    'assets_number' => $asset->assets_number,
                    'category' => $asset->categoryAsset?->getAttribute('display_name'),
                    'condition' => $asset->conditionAsset?->name,
                    'status' => $asset->assetsStatus?->name,
                    'holder' => $holder,
                    'address' => $asset->map_address,
                    'latitude' => $asset->latitude !== null && $asset->longitude !== null ? (float) $asset->latitude : null,
                    'longitude' => $asset->latitude !== null && $asset->longitude !== null ? (float) $asset->longitude : null,
                    'boundary' => $boundary,
                    'area' => count($boundary) >= 3 ? GeoBoundary::areaSquareMeters($boundary) : null,
                    'url' => route('app.assets.show', $asset),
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
