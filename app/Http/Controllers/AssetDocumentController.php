<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetDocument;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class AssetDocumentController extends Controller
{
    public function show(Asset $asset, AssetDocument $document): Response
    {
        abort_unless(auth()->user()?->can('view_asset'), 403);
        abort_unless($document->asset_id === $asset->getKey(), 404);

        $disk = Storage::disk($document->disk);
        abort_unless($disk->exists($document->file_path), 404);

        return response($disk->get($document->file_path), 200, [
            'Content-Type' => $document->mime_type ?: ($disk->mimeType($document->file_path) ?: 'application/octet-stream'),
            'Content-Disposition' => 'inline; filename="'.basename($document->file_name).'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
