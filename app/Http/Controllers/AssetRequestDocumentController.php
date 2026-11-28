<?php

namespace App\Http\Controllers;

use App\Models\AssetRequests;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssetRequestDocumentController extends Controller
{
    public function __invoke(AssetRequests $assetRequest): StreamedResponse
    {
        abort_unless(auth()->user()?->can('view_asset::requests'), 403);
        abort_unless(auth()->user() !== null && $assetRequest->isVisibleTo(auth()->user()), 403);

        $path = $assetRequest->docs;

        abort_if(! is_string($path) || $path === '', 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }
}
