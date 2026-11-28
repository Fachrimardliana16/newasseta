<?php

namespace App\Http\Controllers;

use App\Models\AssetPurchase;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssetPurchasePhotoController extends Controller
{
    public function __invoke(AssetPurchase $purchase): StreamedResponse
    {
        abort_unless(auth()->user()?->can('view_asset::purchase'), 403);

        $request = $purchase->assetRequest;

        abort_unless(auth()->user() !== null && $request !== null && $request->isVisibleTo(auth()->user()), 403);

        $path = $purchase->img;

        abort_if(! is_string($path) || $path === '', 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }
}
