<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Support\ExportProgress;
use Illuminate\Http\Request;

class AssetBarcodeController extends Controller
{
    public function printBarcode(Request $request, $id)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $asset = Asset::with(['categoryAsset', 'conditionAsset', 'assetsStatus'])->findOrFail($id);

        return view('assets.print-barcode', compact('asset'));
    }

    /**
     * Print multiple barcodes/labels at once
     */
    public function printBarcodeBulk(Request $request)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $ids = $request->input('ids');

        if (! $ids) {
            return redirect()->back()->with('error', 'Tidak ada asset yang dipilih');
        }

        // Convert comma-separated string to array
        $idsArray = collect(is_array($ids) ? $ids : explode(',', (string) $ids))
            ->map(fn ($id): string => trim((string) $id))
            ->filter()
            ->unique()
            ->take(500)
            ->values()
            ->all();

        // Get all assets
        $assets = Asset::with(['categoryAsset', 'conditionAsset', 'assetsStatus'])
            ->whereIn('id', $idsArray)
            ->get();

        if ($assets->isEmpty()) {
            return redirect()->back()->with('error', 'Asset tidak ditemukan');
        }

        $progressKey = is_string($request->input('progress_key')) ? (string) $request->input('progress_key') : null;
        ExportProgress::start($progressKey, $assets->count(), 'Menyiapkan label…');

        $response = response()->view('assets.print-barcode-bulk', compact('assets', 'progressKey'));
        ExportProgress::finish($progressKey, 'Menyelesaikan label…');

        return $response;
    }

    /**
     * Handle QR Code scan - redirect ke halaman monitoring
     * Jika belum login, akan redirect ke login dulu
     */
    public function scanRedirect($id)
    {
        abort_unless(auth()->check(), 403);

        $asset = Asset::find($id);

        if (! $asset) {
            // Jika aset tidak ditemukan, redirect ke halaman error
            return redirect()->route('app.monitorings.scan')
                ->with('error', 'Aset tidak ditemukan');
        }

        // Redirect ke halaman monitoring dengan parameter asset
        // Authentication is handled by route middleware.
        return redirect()->route('app.monitorings.scan', [
            'asset' => $asset->assets_number,
        ]);
    }
}
