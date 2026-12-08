<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
use App\Models\AssetDocument;
use App\Support\AdminActivity;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class AssetDocuments extends Component
{
    use WithFileUploads;

    public Asset $asset;

    public string $title = '';

    public string $type = '';

    public $document = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(Asset $asset): void
    {
        abort_unless(auth()->user()?->can('view_asset'), 403);

        $this->asset = $asset;
    }

    public function upload(): void
    {
        abort_unless(auth()->user()?->can('update_asset'), 403);

        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:50'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $this->document;
        $path = $file->store('asset-documents/'.$this->asset->getKey(), 'local');

        if ($path === false) {
            $this->addError('document', 'Dokumen gagal disimpan. Silakan coba lagi.');

            return;
        }

        $assetDocument = AssetDocument::query()->create([
            'asset_id' => $this->asset->getKey(),
            'title' => $this->title,
            'type' => $this->type ?: null,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => 'local',
            'uploaded_by' => auth()->id(),
        ]);

        AdminActivity::log('uploaded', 'Dokumen aset diunggah', $assetDocument, [
            'asset_id' => $this->asset->getKey(),
            'title' => $this->title,
        ]);

        $this->reset('title', 'type', 'document');
        $this->flashType = 'success';
        $this->flashMessage = 'Dokumen berhasil diunggah.';
    }

    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('update_asset'), 403);

        $document = AssetDocument::query()
            ->where('asset_id', $this->asset->getKey())
            ->findOrFail($id);

        Storage::disk($document->disk)->delete($document->file_path);
        $document->delete();

        $this->flashType = 'success';
        $this->flashMessage = 'Dokumen dihapus.';
    }

    public function render()
    {
        return view('livewire.assets.asset-documents', [
            'documents' => AssetDocument::query()
                ->where('asset_id', $this->asset->getKey())
                ->orderBy('created_at')
                ->get(),
            'canUpload' => auth()->user()?->can('update_asset') ?? false,
        ]);
    }
}
