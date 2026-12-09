<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Assets\AssetForm;
use App\Livewire\Assets\AssetShow;
use App\Livewire\MasterData\AssetCategoryFieldsIndex;
use App\Models\Asset;
use App\Models\AssetCategoryField;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsStatus;
use App\Models\User;
use App\Support\GeoBoundary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class AssetCategoryFieldsTest extends TestCase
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

    public function test_an_admin_can_define_a_category_field_and_use_it_on_an_asset(): void
    {
        Livewire::test(AssetCategoryFieldsIndex::class)
            ->call('openCreate')
            ->set('form.key', 'luas_tanah')
            ->set('form.label', 'Luas Tanah')
            ->set('form.type', 'number')
            ->set('form.unit', 'm2')
            ->set('form.is_required', true)
            ->call('save')
            ->assertHasNoErrors();

        $field = AssetCategoryField::query()->where('category_id', $this->category->id)->firstOrFail();
        $this->assertSame('luas_tanah', $field->key);

        Livewire::test(AssetForm::class)
            ->set('form.assets_number', 'TANAH-001')
            ->set('form.name', 'Tanah Kantor')
            ->set('form.category_id', $this->category->getKey())
            ->set('form.status_id', $this->status->getKey())
            ->set('form.condition_id', $this->condition->getKey())
            ->set('form.purchase_date', '2025-01-01')
            ->set('form.price', 100_000_000)
            ->set('form.funding_source', 'RKA')
            ->set('form.brand', 'Tanah')
            ->set('form.book_value', 100_000_000)
            ->set('form.book_value_expiry', '2030-01-01')
            ->set('form.metadata.luas_tanah', 250)
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-001')->firstOrFail();
        $this->assertSame(250, (int) ($asset->metadata['luas_tanah'] ?? 0));

        Livewire::test(AssetShow::class, ['asset' => $asset])
            ->assertSee('Luas Tanah')
            ->assertSee('250');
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

    /**
     * @return array<string, mixed>
     */
    private function baseForm(string $number): array
    {
        return [
            'form.assets_number' => $number,
            'form.name' => 'Tanah '.$number,
            'form.category_id' => $this->category->getKey(),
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

    private function luasTanahField(): AssetCategoryField
    {
        return AssetCategoryField::query()->create([
            'category_id' => $this->category->id,
            'key' => 'luas_tanah',
            'label' => 'Luas Tanah',
            'type' => 'number',
            'unit' => 'm²',
            'is_required' => false,
            'show_in_detail' => true,
            'show_in_pdf' => true,
            'sort_order' => 0,
        ]);
    }

    public function test_luas_tanah_is_auto_filled_from_the_polygon_when_left_empty(): void
    {
        $this->category->update(['boundary_enabled' => true]);
        $this->luasTanahField();
        $points = $this->square();

        Livewire::test(AssetForm::class)
            ->set($this->baseForm('TANAH-LUAS-001'))
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', $points)
            ->assertSeeHtml('id="asset-field-luas_tanah"')
            ->assertSeeHtml('type="text" inputmode="decimal"')
            ->assertDontSee('Data Tambahan Kategori')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-LUAS-001')->firstOrFail();
        $expected = round(GeoBoundary::areaSquareMeters($points), 2);

        $this->assertGreaterThan(0, $expected);
        $this->assertSame($expected, (float) $asset->metadata['luas_tanah']);
    }

    public function test_a_manual_luas_tanah_wins_over_the_polygon_area(): void
    {
        $this->category->update(['boundary_enabled' => true]);
        $this->luasTanahField();

        Livewire::test(AssetForm::class)
            ->set($this->baseForm('TANAH-LUAS-002'))
            ->set('boundaryMode', 'polygon')
            ->set('boundaryPoints', $this->square())
            ->set('form.metadata.luas_tanah', 321)
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-LUAS-002')->firstOrFail();

        $this->assertSame(321, (int) $asset->metadata['luas_tanah']);

        $html = view('exports.asset-profile', [
            'asset' => $asset->fresh(),
            'selectedSections' => ['asset_info'],
            'qrCode' => null,
        ])->render();

        $this->assertStringContainsString('Luas Tanah', $html);
        $this->assertStringContainsString('321', $html);
        $this->assertStringContainsString('m²', $html);
        $this->assertStringContainsString('Luas Area (Polygon)', $html);
    }

    public function test_unknown_metadata_keys_are_ignored(): void
    {
        AssetCategoryField::query()->create([
            'category_id' => $this->category->id,
            'key' => 'luas_tanah',
            'label' => 'Luas Tanah',
            'type' => 'number',
            'is_required' => false,
            'sort_order' => 0,
        ]);

        Livewire::test(AssetForm::class)
            ->set('form.assets_number', 'TANAH-002')
            ->set('form.name', 'Tanah Kedua')
            ->set('form.category_id', $this->category->getKey())
            ->set('form.status_id', $this->status->getKey())
            ->set('form.condition_id', $this->condition->getKey())
            ->set('form.purchase_date', '2025-01-01')
            ->set('form.price', 10_000_000)
            ->set('form.funding_source', 'RKA')
            ->set('form.brand', 'Tanah')
            ->set('form.book_value', 10_000_000)
            ->set('form.book_value_expiry', '2030-01-01')
            ->set('form.metadata.luas_tanah', 50)
            ->set('form.metadata.unknown_field', 'should be ignored')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'TANAH-002')->firstOrFail();

        $this->assertArrayHasKey('luas_tanah', $asset->metadata);
        $this->assertArrayNotHasKey('unknown_field', $asset->metadata);
    }
}
