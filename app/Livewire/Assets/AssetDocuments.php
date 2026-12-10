<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
use App\Models\AssetDocument;
use App\Services\AssetDocumentService;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class AssetDocuments extends Component
{
    use WithFileUploads;

    #[Locked]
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

        app(AssetDocumentService::class)->store(
            $this->asset,
            $this->document,
            $this->title,
            $this->type ?: null,
            auth()->user(),
        );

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

        app(AssetDocumentService::class)->delete($document);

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
