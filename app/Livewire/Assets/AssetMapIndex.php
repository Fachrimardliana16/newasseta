<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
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
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('name')
            ->get()
            ->map(function (Asset $asset): array {
                $mutation = $asset->latestMutation;
                $holder = $mutation?->AssetsMutationemployee?->name
                    ?? $mutation?->AssetsMutationlocation?->name
                    ?? 'Di Gudang';

                return [
                    'id' => (string) $asset->getKey(),
                    'name' => $asset->name,
                    'assets_number' => $asset->assets_number,
                    'category' => $asset->categoryAsset?->getAttribute('display_name'),
                    'condition' => $asset->conditionAsset?->name,
                    'status' => $asset->assetsStatus?->name,
                    'holder' => $holder,
                    'address' => $asset->map_address,
                    'latitude' => (float) $asset->latitude,
                    'longitude' => (float) $asset->longitude,
                    'url' => route('app.assets.show', $asset),
                ];
            })
            ->values();

        return view('livewire.assets.asset-map-index', [
            'mapAssets' => $mapAssets,
            'unmappedCount' => Asset::query()
                ->where(fn ($query) => $query->whereNull('latitude')->orWhereNull('longitude'))
                ->count(),
        ]);
    }
}
