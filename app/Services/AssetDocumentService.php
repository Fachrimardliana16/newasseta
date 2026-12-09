<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetDocument;
use App\Models\User;
use App\Support\AdminActivity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class AssetDocumentService
{
    public const MAX_KB = 10240;

    public const MIMES = 'pdf,jpg,jpeg,png,webp';

    public function store(
        Asset $asset,
        UploadedFile $file,
        ?string $title = null,
        ?string $type = null,
        ?User $actor = null,
    ): AssetDocument {
        $path = $file->store('asset-documents/'.$asset->getKey(), 'local');

        if ($path === false) {
            throw ValidationException::withMessages([
                'document' => 'Dokumen gagal disimpan. Silakan coba lagi.',
            ]);
        }

        $document = AssetDocument::query()->create([
            'asset_id' => $asset->getKey(),
            'title' => $title ?: $file->getClientOriginalName(),
            'type' => $type ?: null,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => 'local',
            'uploaded_by' => $actor?->getKey() ?? auth()->id(),
        ]);

        AdminActivity::log('uploaded', 'Dokumen aset diunggah', $document, [
            'asset_id' => $asset->getKey(),
            'title' => $document->title,
        ]);

        return $document;
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @return array<int, AssetDocument>
     */
    public function storeMany(Asset $asset, array $files, ?User $actor = null): array
    {
        $stored = [];
        $paths = [];

        try {
            foreach ($files as $file) {
                $document = $this->store($asset, $file, $file->getClientOriginalName(), null, $actor);
                $stored[] = $document;
                $paths[] = $document->file_path;
            }
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($paths);

            throw $exception;
        }

        return $stored;
    }

    public function delete(AssetDocument $document): void
    {
        Storage::disk($document->disk)->delete($document->file_path);
        $document->delete();

        AdminActivity::log('deleted', 'Dokumen aset dihapus', $document, [
            'asset_id' => $document->asset_id,
            'title' => $document->title,
        ]);
    }
}
