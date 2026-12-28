<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Assets\AssetForm;
use App\Models\Asset;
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

class AssetFormDocumentTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    private MasterAssetsCategory $category;

    private MasterAssetsCondition $condition;

    private MasterAssetsStatus $status;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->confirmSensitivePassword();
        Storage::fake('local');

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
        $this->actingAs($this->user);

        $this->category = MasterAssetsCategory::query()->create([
            'kode' => '3107',
            'name' => 'Peralatan',
            'users_id' => $this->user->getKey(),
        ]);
        $this->condition = MasterAssetsCondition::query()->create([
            'name' => 'Baik',
            'users_id' => $this->user->getKey(),
            'requires_attention' => false,
        ]);
        $this->status = MasterAssetsStatus::query()->create([
            'name' => 'Aktif',
            'users_id' => $this->user->getKey(),
            'is_active' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function baseForm(string $number): array
    {
        return [
            'form.assets_number' => $number,
            'form.name' => 'Aset '.$number,
            'form.category_id' => $this->category->getKey(),
            'form.status_id' => $this->status->getKey(),
            'form.condition_id' => $this->condition->getKey(),
            'form.purchase_date' => '2025-01-01',
            'form.price' => 5_000_000,
            'form.funding_source' => 'RKA',
            'form.brand' => 'Uji',
            'form.book_value' => 4_000_000,
            'form.book_value_expiry' => '2030-01-01',
        ];
    }

    private function makeAsset(string $number = 'AST-DOC-001'): Asset
    {
        return Asset::query()->create(array_merge([
            'assets_number' => $number,
            'name' => 'Aset Dokumen',
            'category_id' => $this->category->getKey(),
            'condition_id' => $this->condition->getKey(),
            'status_id' => $this->status->getKey(),
            'purchase_date' => '2025-01-01',
            'price' => 5_000_000,
            'funding_source' => 'RKA',
            'brand' => 'Uji',
            'book_value' => 4_000_000,
            'book_value_expiry' => '2030-01-01',
            'users_id' => $this->user->getKey(),
        ]));
    }

    public function test_an_asset_can_be_created_with_supporting_documents(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->baseForm('AST-DOC-001'))
            ->set('documentUploads', [
                UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
                UploadedFile::fake()->image('foto-tanah.jpg', 200, 200),
            ])
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-DOC-001')->firstOrFail();
        $documents = $asset->documents()->orderBy('title')->get();

        $this->assertCount(2, $documents);
        $this->assertSame(['foto-tanah.jpg', 'sertifikat.pdf'], $documents->pluck('title')->all());
        $this->assertSame($this->user->getKey(), $documents->first()->uploaded_by);
        $this->assertSame('local', $documents->first()->disk);

        foreach ($documents as $document) {
            Storage::disk('local')->assertExists($document->file_path);
        }
    }

    public function test_editing_an_asset_can_add_more_documents(): void
    {
        $asset = $this->makeAsset();

        Livewire::test(AssetForm::class, ['asset' => $asset])
            ->set('documentUploads', [
                UploadedFile::fake()->create('bukti-kepemilikan.pdf', 80, 'application/pdf'),
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('asset_documents', 1);
        $this->assertSame('bukti-kepemilikan.pdf', $asset->documents()->firstOrFail()->title);
    }

    public function test_disallowed_document_types_are_rejected(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->baseForm('AST-DOC-002'))
            ->set('documentUploads', [
                UploadedFile::fake()->create('script.exe', 10, 'application/x-msdownload'),
            ])
            ->call('save')
            ->assertHasErrors('documentUploads.0');

        $this->assertDatabaseCount('assets', 0);
        $this->assertDatabaseCount('asset_documents', 0);
    }

    public function test_oversized_documents_are_rejected(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->baseForm('AST-DOC-003'))
            ->set('documentUploads', [
                UploadedFile::fake()->create('besar.pdf', 10241, 'application/pdf'),
            ])
            ->call('save')
            ->assertHasErrors('documentUploads.0');

        $this->assertDatabaseCount('asset_documents', 0);
    }
}
