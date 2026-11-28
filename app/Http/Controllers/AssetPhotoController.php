<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssetPhotoController extends Controller
{
    public function __invoke(Asset $asset): StreamedResponse
    {
        abort_unless(auth()->user()?->can('view_asset'), 403);

        $path = $asset->photoPath();

        abort_if($path === null, 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }
}
