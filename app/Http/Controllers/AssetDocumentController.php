<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetDocument;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\HeaderUtils;

class AssetDocumentController extends Controller
{
    public function show(Asset $asset, AssetDocument $document): Response
    {
        abort_unless(auth()->user()?->can('view_asset'), 403);
        abort_unless($document->asset_id === $asset->getKey(), 404);

        $disk = Storage::disk($document->disk);
        abort_unless($disk->exists($document->file_path), 404);

        $mime = $document->mime_type ?: ($disk->mimeType($document->file_path) ?: 'application/octet-stream');

        return response($disk->get($document->file_path), 200, [
            'Content-Type' => $this->safeMime($mime),
            // makeDisposition() encodes the filename safely and prevents
            // header injection from client supplied names.
            'Content-Disposition' => HeaderUtils::makeDisposition(
                HeaderUtils::DISPOSITION_INLINE,
                basename((string) $document->file_name),
                'document',
            ),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * Force a safe, non-executable content type. Uploaded files must never be
     * served as HTML or SVG, otherwise they become stored XSS on our origin.
     */
    private function safeMime(string $mime): string
    {
        $mime = strtolower(trim(explode(';', $mime)[0]));

        return match (true) {
            $mime === 'application/pdf' => 'application/pdf',
            str_starts_with($mime, 'image/') && $mime !== 'image/svg+xml' => $mime,
            default => 'application/octet-stream',
        };
    }
}
