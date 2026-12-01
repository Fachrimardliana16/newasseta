<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsSubLocation;
use App\Settings\GeneralSettings;
use App\Support\AssetInventoryWordDocument;
use App\Support\Wib;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetInventoryReportController extends Controller
{
    public function __invoke(Request $request): View|BinaryFileResponse|Response
    {
        abort_unless($request->user()?->can('view_any_asset'), 403);

        $locationId = trim((string) $request->query('location', ''));
        $subLocationId = trim((string) $request->query('sub_location', ''));

        $assets = Asset::query()
            ->with([
                'categoryAsset',
                'conditionAsset',
                'assetsStatus',
                'latestMutation.AssetsMutationemployee',
                'latestMutation.AssetsMutationlocation',
                'latestMutation.AssetsMutationsubLocation',
            ])
            ->whereHas('latestMutation')
            ->when($locationId !== '', fn ($query) => $query->whereHas(
                'latestMutation',
                fn ($query) => $query->where('location_id', $locationId),
            ))
            ->when($subLocationId !== '', fn ($query) => $query->whereHas(
                'latestMutation',
                fn ($query) => $query->where('sub_location_id', $subLocationId),
            ))
            ->orderBy('assets_number')
            ->get();

        $grouped = $this->groupByPlacement($assets);
        $assetCount = $assets->count();
        $totalValue = (float) $assets->sum(fn (Asset $asset): float => (float) $asset->price);
        $filterLocation = $locationId !== '' ? MasterAssetsLocation::query()->find($locationId) : null;
        $filterSubLocation = $subLocationId !== '' ? MasterAssetsSubLocation::query()->find($subLocationId) : null;
        $brandName = (string) (app(GeneralSettings::class)->brand_name ?: config('app.name'));
        $generatedAt = Wib::now();

        $viewData = [
            'grouped' => $grouped,
            'assetCount' => $assetCount,
            'totalValue' => $totalValue,
            'locations' => MasterAssetsLocation::query()->orderBy('name')->get(),
            'subLocations' => MasterAssetsSubLocation::query()->orderBy('name')->get(),
            'locationId' => $locationId,
            'subLocationId' => $subLocationId,
            'filterLocation' => $filterLocation,
            'filterSubLocation' => $filterSubLocation,
            'brandName' => $brandName,
            'generatedAt' => $generatedAt,
        ];

        if ($request->query('download') === 'pdf') {
            return Pdf::loadView('assets.inventory-report', array_merge($viewData, ['forPdf' => true]))
                ->setPaper('a4', 'landscape')
                ->download('inventaris-aset-'.now()->format('Ymd-His').'.pdf');
        }

        if ($request->boolean('download')) {
            $path = (new AssetInventoryWordDocument(
                grouped: $grouped,
                assetCount: $assetCount,
                totalValue: $totalValue,
                brandName: $brandName,
                generatedAt: $generatedAt,
                filterLocation: $filterLocation,
                filterSubLocation: $filterSubLocation,
            ))->build();

            return response()->download(
                $path,
                'inventaris-aset-'.now()->format('Ymd-His').'.docx',
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            )->deleteFileAfterSend(true);
        }

        return view('assets.inventory-report', $viewData);
    }

    /**
     * @param  Collection<int, Asset>  $assets
     * @return Collection<string, Collection<string, Collection<int, Asset>>>
     */
    private function groupByPlacement(Collection $assets): Collection
    {
        return $assets
            ->groupBy(fn (Asset $asset): string => $asset->latestMutation?->AssetsMutationlocation?->name ?? 'Tanpa Lokasi')
            ->map(fn (Collection $group): Collection => $group
                ->groupBy(fn (Asset $asset): string => $asset->latestMutation?->AssetsMutationsubLocation?->name ?? 'Tanpa Sub Lokasi')
                ->sortKeys())
            ->sortKeys();
    }
}
