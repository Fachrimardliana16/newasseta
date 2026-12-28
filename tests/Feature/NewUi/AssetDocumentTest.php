<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Assets\AssetDocuments;
use App\Models\Asset;
use App\Models\AssetDocument;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class AssetDocumentTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    private Asset $asset;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
        $this->actingAs($this->user);

        $category = MasterAssetsCategory::query()->create([
            'kode' => '3101',
            'name' => 'Tanah',
            'users_id' => $this->user->getKey(),
        ]);
        $condition = MasterAssetsCondition::query()->create([
            'name' => 'Baik',
            'users_id' => $this->user->getKey(),
            'requires_attention' => false,
        ]);
        $status = MasterAssetsStatus::query()->create([
            'name' => 'Aktif',
            'users_id' => $this->user->getKey(),
            'is_active' => true,
        ]);

        $this->asset = Asset::query()->create([
            'assets_number' => 'TANAH-DOC-001',
            'name' => 'Tanah Dokumen',
            'category_id' => $category->id,
            'purchase_date' => '2025-01-01',
            'condition_id' => $condition->id,
            'price' => 100_000_000,
            'funding_source' => 'RKA',
            'brand' => 'Tanah',
            'book_value' => 100_000_000,
            'book_value_expiry' => '2030-01-01',
            'status_id' => $status->id,
            'users_id' => $this->user->getKey(),
        ]);
    }

    public function test_an_asset_document_can_be_uploaded_downloaded_and_deleted(): void
    {
        Livewire::test(AssetDocuments::class, ['asset' => $this->asset])
            ->set('title', 'Sertifikat Tanah')
            ->set('type', 'Sertifikat')
            ->set('document', UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'))
            ->call('upload')
            ->assertHasNoErrors();

        $document = AssetDocument::query()->where('asset_id', $this->asset->id)->firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);

        $this->get(route('app.assets.documents.download', [$this->asset, $document]))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->confirmSensitivePassword();

        Livewire::test(AssetDocuments::class, ['asset' => $this->asset])
            ->call('delete', $document->id)
            ->assertHasNoErrors();

        $this->assertSoftDeleted('asset_documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing($document->file_path);
    }

    public function test_a_user_without_view_permission_cannot_download_an_asset_document(): void
    {
        $document = AssetDocument::query()->create([
            'asset_id' => $this->asset->id,
            'title' => 'Sertifikat',
            'file_path' => 'asset-documents/test.pdf',
            'file_name' => 'test.pdf',
            'mime_type' => 'application/pdf',
            'size' => 10,
            'disk' => 'local',
            'uploaded_by' => $this->user->getKey(),
        ]);
        Storage::disk('local')->put($document->file_path, 'pdf');

        $plain = User::factory()->create();
        $this->actingAs($plain);

        $this->get(route('app.assets.documents.download', [$this->asset, $document]))
            ->assertForbidden();
    }
}
