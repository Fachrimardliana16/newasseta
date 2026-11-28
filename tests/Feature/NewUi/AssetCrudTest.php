<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Assets\AssetForm;
use App\Livewire\Assets\AssetIndex;
use App\Livewire\Assets\AssetShow;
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

class AssetCrudTest extends TestCase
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

        $this->user = User::factory()->create();

        $this->grantAppPermissions($this->user);

        $this->category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Peralatan',
            'users_id' => $this->user->id,
        ]);

        $this->condition = MasterAssetsCondition::create([
            'name' => 'Baik',
            'users_id' => $this->user->id,
            'requires_attention' => false,
        ]);

        $this->status = MasterAssetsStatus::create([
            'name' => 'Active',
            'users_id' => $this->user->id,
            'is_active' => true,
        ]);
    }

    public function test_create_and_edit_pages_render(): void
    {
        $this->actingAs($this->user)->get(route('app.assets.create'))->assertOk();

        $asset = $this->makeAsset();

        $this->actingAs($this->user)->get(route('app.assets.edit', $asset))->assertOk();
    }

    public function test_an_asset_can_be_created(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-NEW-0001')
            ->set('form.name', 'Laptop Baru')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '12000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Dell')
            ->set('form.book_value', '9000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('form.desc', 'Laptop untuk staf baru')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-NEW-0001')->firstOrFail();

        $this->assertSame('Laptop Baru', $asset->name);
        $this->assertSame($this->user->id, $asset->users_id);
        $this->assertSame($this->user->id, $asset->created_by);
    }

    public function test_asset_number_must_be_unique_and_required_fields_are_validated(): void
    {
        $this->makeAsset();

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-EXISTING')
            ->set('form.name', '')
            ->set('form.category_id', '')
            ->call('save')
            ->assertHasErrors(['form.name', 'form.category_id', 'form.assets_number']);
    }

    public function test_an_asset_can_be_updated(): void
    {
        $asset = $this->makeAsset();

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->assertSet('form.name', 'Aset Lama')
            ->set('form.name', 'Aset Diperbarui')
            ->set('form.brand', 'Lenovo')
            ->call('save')
            ->assertHasNoErrors();

        $asset->refresh();

        $this->assertSame('Aset Diperbarui', $asset->name);
        $this->assertSame('Lenovo', $asset->brand);
        $this->assertSame($this->user->id, $asset->updated_by);
    }

    public function test_an_asset_can_be_soft_deleted_from_the_index(): void
    {
        $asset = $this->makeAsset();

        Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->call('requestDelete', $asset->id)
            ->set('deletePassword', 'password')
            ->call('confirmDelete')
            ->assertHasNoErrors();

        $this->assertSoftDeleted('assets', ['id' => $asset->id]);
        $this->assertSame($this->user->id, Asset::withTrashed()->find($asset->id)->deleted_by);
    }

    public function test_asset_deletion_requires_the_current_password(): void
    {
        $asset = $this->makeAsset();

        Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->call('requestDelete', $asset->id)
            ->set('deletePassword', 'wrong-password')
            ->call('confirmDelete')
            ->assertHasErrors('deletePassword');

        $this->assertNotSoftDeleted('assets', ['id' => $asset->id]);

        Livewire::actingAs($this->user)
            ->test(AssetShow::class, ['asset' => $asset])
            ->call('requestDelete')
            ->set('deletePassword', 'password')
            ->call('confirmDelete')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.assets.index'));

        $this->assertSoftDeleted('assets', ['id' => $asset->id]);
    }

    public function test_asset_photo_upload_is_private_and_old_files_are_removed_after_save(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $asset = $this->makeAsset(['img' => 'asset-photos/old.jpg']);
        Storage::disk('local')->put('asset-photos/old.jpg', 'old');
        Storage::disk('public')->put('asset-photos/old.jpg', 'old');

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->set('photo', UploadedFile::fake()->image('new.jpg', 320, 240))
            ->call('save')
            ->assertHasNoErrors();

        $asset->refresh();

        $this->assertStringStartsWith('asset-photos/', $asset->img);
        $this->assertNotSame('asset-photos/old.jpg', $asset->img);
        Storage::disk('local')->assertExists($asset->img);
        Storage::disk('local')->assertMissing('asset-photos/old.jpg');
        Storage::disk('public')->assertMissing('asset-photos/old.jpg');
    }

    public function test_asset_photo_is_served_only_through_the_authorized_route(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('asset-photos/laptop.jpg', 'private-photo');

        $asset = $this->makeAsset(['img' => 'asset-photos/laptop.jpg']);

        $this->actingAs($this->user)
            ->get(route('app.assets.photo', $asset))
            ->assertOk();

        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('app.assets.photo', $asset))
            ->assertForbidden();
    }

    public function test_invalid_asset_update_keeps_the_old_photo(): void
    {
        Storage::fake('local');

        $asset = $this->makeAsset(['img' => 'asset-photos/old.jpg']);
        Storage::disk('local')->put('asset-photos/old.jpg', 'old');

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->set('form.name', '')
            ->set('photo', UploadedFile::fake()->image('new.jpg', 320, 240))
            ->call('save')
            ->assertHasErrors('form.name');

        $asset->refresh();

        $this->assertSame('asset-photos/old.jpg', $asset->img);
        Storage::disk('local')->assertExists('asset-photos/old.jpg');
    }

    private function makeAsset(array $overrides = []): Asset
    {
        return Asset::create(array_merge([
            'assets_number' => 'AST-EXISTING',
            'name' => 'Aset Lama',
            'category_id' => $this->category->id,
            'purchase_date' => '2025-01-10',
            'condition_id' => $this->condition->id,
            'price' => 10000000,
            'funding_source' => 'RKA 2025',
            'brand' => 'HP',
            'book_value' => '5000000',
            'book_value_expiry' => '2030-01-10',
            'status_id' => $this->status->id,
            'users_id' => $this->user->id,
        ], $overrides));
    }
}
