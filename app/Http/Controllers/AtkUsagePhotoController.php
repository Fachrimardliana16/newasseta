<?php

namespace App\Http\Controllers;

use App\Models\AtkStockMovement;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AtkUsagePhotoController extends Controller
{
    public function __invoke(AtkStockMovement $movement): StreamedResponse
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $path = $movement->photo;

        abort_if(! is_string($path) || $path === '', 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }
}
