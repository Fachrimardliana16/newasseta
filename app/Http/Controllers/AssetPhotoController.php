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
            $storage = Storage::disk($disk);

            if (! $storage->exists($path)) {
                continue;
            }

            // Uploaded photos are always raster images. Force an inert content
            // type so a mislabelled file can never be rendered as HTML/SVG.
            $mime = strtolower((string) ($storage->mimeType($path) ?: 'application/octet-stream'));
            $safeMime = str_starts_with($mime, 'image/') && $mime !== 'image/svg+xml'
                ? $mime
                : 'application/octet-stream';

            return $storage->response($path, null, [
                'Content-Type' => $safeMime,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        abort(404);
    }
}
