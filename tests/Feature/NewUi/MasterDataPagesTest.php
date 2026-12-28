<?php

namespace Tests\Feature\NewUi;

use App\Livewire\MasterData\MasterCategoriesIndex;
use App\Livewire\MasterData\MasterConditionsIndex;
use App\Livewire\MasterData\MasterLocationsIndex;
use App\Livewire\MasterData\MasterStatusesIndex;
use App\Livewire\MasterData\MasterTaxTypesIndex;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterTaxType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class MasterDataPagesTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();

        $this->grantAppPermissions($this->user);
    }

    public function test_every_master_data_page_renders(): void
    {
        $routes = [
            'app.master.categories',
            'app.master.conditions',
            'app.master.statuses',
            'app.master.locations',
            'app.master.sub-locations',
            'app.master.tax-types',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->user)
                ->get(route($route))
                ->assertOk();
        }
    }

    public function test_location_pages_offer_inventory_print_actions(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => 'PRINT',
            'name' => 'Lokasi Cetak',
            'users_id' => $this->user->id,
        ]);

        MasterAssetsSubLocation::create([
            'name' => 'Sub Cetak',
            'location_id' => $location->id,
            'users_id' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('app.master.locations'))
            ->assertOk()
            ->assertSee('Cetak Inventaris')
            ->assertSee('assets/inventory');

        $this->actingAs($this->user)
            ->get(route('app.master.sub-locations'))
            ->assertOk()
            ->assertSee('Cetak Inventaris')
            ->assertSee('assets/inventory');
    }

    public function test_edit_modal_is_not_hidden_behind_responsive_table_wrapper(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => 'MOD1',
            'name' => 'Lokasi Modal',
            'users_id' => $this->user->id,
        ]);

        $this->confirmSensitivePassword();

        $html = Livewire::actingAs($this->user)
            ->test(MasterLocationsIndex::class)
            ->call('openEdit', $location->id)
            ->assertSet('showModal', true)
            ->html();

        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        $xpath = new \DOMXPath($dom);
        $modals = $xpath->query('//div[contains(@class, "fixed inset-0 z-50")]');

        $this->assertGreaterThan(0, $modals->length);

        foreach ($modals as $modal) {
            $ancestor = $modal->parentNode;

            while ($ancestor instanceof \DOMElement) {
                $this->assertStringNotContainsString('2xl:block', $ancestor->getAttribute('class'));
                $ancestor = $ancestor->parentNode;
            }
        }
    }

    public function test_a_category_can_be_created_edited_and_deleted(): void
    {
        Livewire::actingAs($this->user)
            ->test(MasterCategoriesIndex::class)
            ->call('openCreate')
            ->set('form.kode', '9999')
            ->set('form.name', 'Kategori Uji')
            ->set('form.desc', 'Dibuat dari pengujian')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $category = MasterAssetsCategory::query()->where('kode', '9999')->firstOrFail();

        $this->assertSame('Kategori Uji', $category->name);
        $this->assertSame($this->user->id, $category->users_id);

        $this->confirmSensitivePassword();

        Livewire::actingAs($this->user)
            ->test(MasterCategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->assertSet('form.name', 'Kategori Uji')
            ->set('form.name', 'Kategori Diubah')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Kategori Diubah', $category->fresh()->name);

        $this->confirmSensitivePassword();

        Livewire::actingAs($this->user)
            ->test(MasterCategoriesIndex::class)
            ->call('delete', $category->id);

        $this->assertDatabaseMissing('master_assets_category', ['id' => $category->id]);
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::actingAs($this->user)
            ->test(MasterCategoriesIndex::class)
            ->call('openCreate')
            ->set('form.kode', '')
            ->set('form.name', '')
            ->call('save')
            ->assertHasErrors(['form.kode', 'form.name']);

        $this->assertDatabaseCount('master_assets_category', 0);
    }

    public function test_search_filters_master_data(): void
    {
        MasterAssetsCategory::create(['kode' => '1111', 'name' => 'Elektronik', 'users_id' => $this->user->id]);
        MasterAssetsCategory::create(['kode' => '2222', 'name' => 'Furnitur', 'users_id' => $this->user->id]);

        Livewire::actingAs($this->user)
            ->test(MasterCategoriesIndex::class)
            ->assertSee('Elektronik')
            ->assertSee('Furnitur')
            ->set('q', 'Furnitur')
            ->assertSee('Furnitur')
            ->assertDontSee('Elektronik');
    }

    public function test_master_data_supports_sorting_and_bulk_delete(): void
    {
        MasterAssetsCategory::create(['kode' => '9001', 'name' => 'Zeta', 'users_id' => $this->user->id]);
        MasterAssetsCategory::create(['kode' => '9002', 'name' => 'Alpha', 'users_id' => $this->user->id]);

        $component = Livewire::actingAs($this->user)
            ->test(MasterCategoriesIndex::class)
            ->call('sortBy', 'name');

        $records = $component->viewData('records');

        $this->assertSame('Alpha', $records->first()->name);

        $this->confirmSensitivePassword();

        $component
            ->call('toggleSelectPage')
            ->call('bulkDelete');

        $this->assertDatabaseCount('master_assets_category', 0);
    }

    public function test_status_and_condition_kpi_flags_can_be_changed(): void
    {
        $status = MasterAssetsStatus::create([
            'name' => 'Siap Pakai',
            'users_id' => $this->user->id,
            'is_active' => false,
        ]);

        $condition = MasterAssetsCondition::create([
            'name' => 'Perlu Dicek',
            'users_id' => $this->user->id,
            'requires_attention' => true,
        ]);

        $this->confirmSensitivePassword();

        Livewire::actingAs($this->user)
            ->test(MasterStatusesIndex::class)
            ->call('openEdit', $status->id)
            ->assertSet('form.is_active', false)
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue($status->fresh()->is_active);

        $this->confirmSensitivePassword();

        Livewire::actingAs($this->user)
            ->test(MasterConditionsIndex::class)
            ->call('openEdit', $condition->id)
            ->assertSet('form.requires_attention', true)
            ->set('form.requires_attention', false)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertFalse($condition->fresh()->requires_attention);
    }

    public function test_a_tax_type_can_be_created_with_linked_options(): void
    {
        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Peralatan',
            'users_id' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(MasterTaxTypesIndex::class)
            ->call('openCreate')
            ->set('form.name', 'Pajak Kendaraan')
            ->set('form.asset_category_id', $category->id)
            ->set('form.period_type', 'yearly')
            ->set('form.has_penalty', true)
            ->set('form.penalty_type', 'percentage')
            ->set('form.penalty_percentage', '2.5')
            ->set('form.penalty_period', 'monthly')
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $taxType = MasterTaxType::query()->where('name', 'Pajak Kendaraan')->firstOrFail();

        $this->assertSame($category->id, $taxType->asset_category_id);
        $this->assertTrue($taxType->has_penalty);
        $this->assertTrue($taxType->is_active);
        $this->assertSame('2.50', $taxType->penalty_percentage);
    }
}
