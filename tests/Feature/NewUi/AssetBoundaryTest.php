<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Assets\AssetForm;
use App\Livewire\Assets\AssetMapIndex;
use App\Livewire\Assets\AssetShow;
use App\Livewire\MasterData\AssetCategoryFieldsIndex;
use App\Models\Asset;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class AssetBoundaryTest extends TestCase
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
        $this->actingAs($this->user);

        $this->category = MasterAssetsCategory::query()->create([
            'kode' => '3101',
            'name' => 'Tanah',
            'boundary_enabled' => true,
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
     * @return array<int, array{lat: float, lng: float}>
     */
    private function square(): array
    {
        return [
            ['lat' => -7.7800, 'lng' => 110.3600],
            ['lat' => -7.7800, 'lng' => 110.3610],
            ['lat' => -7.7810, 'lng' => 110.3610],
            ['lat' => -7.7810, 'lng' => 110.3600],
        ];
    }

    private function fillBaseForm(): array
    {
        return [
            'form.assets_number' => 'TANAH-POLY-001',
            'form.name' => 'Tanah Berpolygon',
            'form.status_id' => $this->status->getKey(),
            'form.condition_id' => $this->condition->getKey(),
            'form.purchase_date' => '2025-01-01',
            'form.price' => 100_000_000,
            'form.funding_source' => 'RKA',
            'form.brand' => 'Tanah',
            'form.book_value' => 100_000_000,
            'form.book_value_expiry' => '2030-01-01',
        ];
    }

    public function test_a_boundary_is_saved_as_geojson_and_shown_on_the_detail_page(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->fillBaseForm())
            ->set('form.category_id', $this->category->getKey())
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', $this->square())
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-POLY-001')->firstOrFail();
        $this->assertSame('Polygon', $asset->boundary_geojson['type']);
        $this->assertCount(5, $asset->boundary_geojson['coordinates'][0]);
        $this->assertSame([110.36, -7.78], $asset->boundary_geojson['coordinates'][0][0]);
        $this->assertGreaterThan(1000, (float) $asset->boundaryAreaSquareMeters());

        Livewire::test(AssetShow::class, ['asset' => $asset])
            ->assertSee('Batas Area')
            ->assertSee('m²');
    }

    public function test_a_category_without_the_boundary_flag_can_still_use_polygon_mode(): void
    {
        $this->category->update(['boundary_enabled' => false]);

        Livewire::test(AssetForm::class)
            ->set($this->fillBaseForm())
            ->set('form.category_id', $this->category->getKey())
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', $this->square())
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-POLY-001')->firstOrFail();
        $this->assertSame('Polygon', $asset->boundary_geojson['type']);
        $this->assertGreaterThan(1000, (float) $asset->boundaryAreaSquareMeters());
    }

    public function test_a_polygon_needs_at_least_three_distinct_points(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->fillBaseForm())
            ->set('form.category_id', $this->category->getKey())
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', [
                ['lat' => -7.7800, 'lng' => 110.3600],
                ['lat' => -7.7800, 'lng' => 110.3610],
            ])
            ->call('save')
            ->assertHasErrors(['boundaryPoints']);

        $this->assertDatabaseMissing('assets', ['assets_number' => 'TANAH-POLY-001']);
    }

    public function test_collinear_points_are_rejected(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->fillBaseForm())
            ->set('form.category_id', $this->category->getKey())
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', [
                ['lat' => -7.7800, 'lng' => 110.3600],
                ['lat' => -7.7805, 'lng' => 110.3605],
                ['lat' => -7.7810, 'lng' => 110.3610],
            ])
            ->call('save')
            ->assertHasErrors(['boundaryPoints']);

        $this->assertDatabaseMissing('assets', ['assets_number' => 'TANAH-POLY-001']);
    }

    public function test_a_polygon_only_asset_appears_on_the_asset_map(): void
    {
        Asset::query()->create([
            'assets_number' => 'TANAH-POLY-001',
            'name' => 'Tanah Berpolygon',
            'category_id' => $this->category->getKey(),
            'condition_id' => $this->condition->getKey(),
            'status_id' => $this->status->getKey(),
            'purchase_date' => '2025-01-01',
            'price' => 100_000_000,
            'funding_source' => 'RKA',
            'brand' => 'Tanah',
            'book_value' => 100_000_000,
            'book_value_expiry' => '2030-01-01',
            'boundary_geojson' => [
                'type' => 'Polygon',
                'coordinates' => [[[110.36, -7.78], [110.361, -7.78], [110.361, -7.781], [110.36, -7.781], [110.36, -7.78]]],
            ],
            'users_id' => $this->user->getKey(),
        ]);

        $asset = Asset::query()->where('assets_number', 'TANAH-POLY-001')->firstOrFail();
        $this->assertNull($asset->latitude);
        $this->assertNull($asset->longitude);

        Livewire::test(AssetMapIndex::class)
            ->assertSee('Tanah Berpolygon')
            ->assertSee('Luas area');
    }

    public function test_an_existing_polygon_is_preserved_when_the_category_no_longer_supports_boundaries(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->fillBaseForm())
            ->set('form.category_id', $this->category->getKey())
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', $this->square())
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-POLY-001')->firstOrFail();
        $this->category->update(['boundary_enabled' => false]);

        Livewire::test(AssetForm::class, ['asset' => $asset])
            ->set('form.name', 'Tanah Diperbarui')
            ->call('save')
            ->assertHasNoErrors();

        $asset->refresh();

        $this->assertSame('Tanah Diperbarui', $asset->name);
        $this->assertSame('Polygon', $asset->boundary_geojson['type']);
        $this->assertGreaterThan(1000, (float) $asset->boundaryAreaSquareMeters());
    }

    public function test_the_form_offers_point_or_polygon_mode(): void
    {
        Livewire::test(AssetForm::class)
            ->set('form.category_id', $this->category->getKey())
            ->set('mapPickerEnabled', true)
            ->assertSee('Lokasi Peta')
            ->assertSee('Titik')
            ->assertSee('Polygon')
            ->assertSee('Peta & Area');
    }

    public function test_switching_to_point_mode_removes_the_polygon(): void
    {
        Livewire::test(AssetForm::class)
            ->set($this->fillBaseForm())
            ->set('form.category_id', $this->category->getKey())
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', $this->square())
            ->set('boundaryMode', 'point')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-POLY-001')->firstOrFail();
        $this->assertNull($asset->boundary_geojson);
    }

    public function test_point_or_polygon_mode_is_available_for_every_category(): void
    {
        $this->category->update(['boundary_enabled' => false]);

        Livewire::test(AssetForm::class)
            ->set('form.category_id', $this->category->getKey())
            ->set('mapPickerEnabled', true)
            ->assertSee('Titik')
            ->assertSee('Polygon');
    }

    public function test_only_a_category_manager_can_toggle_the_boundary_editor(): void
    {
        Livewire::test(AssetCategoryFieldsIndex::class)
            ->call('toggleBoundary')
            ->assertHasNoErrors();

        $this->assertFalse($this->category->fresh()->boundary_enabled);

        $viewer = User::factory()->create();
        $viewer->givePermissionTo('view_any_master::assets::category');
        $this->actingAs($viewer);

        Livewire::test(AssetCategoryFieldsIndex::class)
            ->call('toggleBoundary')
            ->assertForbidden();

        $this->assertFalse($this->category->fresh()->boundary_enabled);
    }
}
