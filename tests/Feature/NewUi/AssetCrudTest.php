<?php

namespace Tests\Feature\NewUi;

use App\Actions\RecordAssetMutationAction;
use App\Data\RecordAssetMutationData;
use App\Livewire\Assets\AssetForm;
use App\Livewire\Assets\AssetIndex;
use App\Livewire\Assets\AssetShow;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\AssetTax;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterAssetsTransactionStatus;
use App\Models\MasterTaxType;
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

        $this->confirmSensitivePassword();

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

        $this->confirmSensitivePassword();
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

    public function test_asset_can_be_created_with_accounting_fields(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-ACC-0001')
            ->set('form.name', 'Aset Akuntansi')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '12000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Dell')
            ->set('form.book_value', '9000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('form.account_number', '1.1.01.04')
            ->set('form.accounting_transaction_date', '2026-02-01')
            ->set('form.accounting_proof', 'Kuitansi No. 123')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-ACC-0001')->firstOrFail();

        $this->assertSame('1.1.01.04', $asset->account_number);
        $this->assertSame('2026-02-01', $asset->accounting_transaction_date->format('Y-m-d'));
        $this->assertSame('Kuitansi No. 123', $asset->accounting_proof);
    }

    public function test_accounting_fields_are_optional_and_empty_values_are_stored_as_null(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-ACC-0002')
            ->set('form.name', 'Aset Tanpa Akuntansi')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '12000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Dell')
            ->set('form.book_value', '9000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('form.account_number', '   ')
            ->set('form.accounting_transaction_date', '')
            ->set('form.accounting_proof', '')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-ACC-0002')->firstOrFail();

        $this->assertNull($asset->account_number);
        $this->assertNull($asset->accounting_transaction_date);
        $this->assertNull($asset->accounting_proof);
    }

    public function test_accounting_transaction_date_must_be_a_valid_date(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-ACC-0003')
            ->set('form.name', 'Aset Tanggal Salah')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '12000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Dell')
            ->set('form.book_value', '9000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('form.accounting_transaction_date', 'bukan-tanggal')
            ->call('save')
            ->assertHasErrors('form.accounting_transaction_date');
    }

    public function test_edit_form_prefills_accounting_fields(): void
    {
        $asset = $this->makeAsset([
            'account_number' => '1.1.01.04',
            'accounting_transaction_date' => '2026-02-01',
            'accounting_proof' => 'Kuitansi No. 123',
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->assertSet('form.account_number', '1.1.01.04')
            ->assertSet('form.accounting_transaction_date', '2026-02-01')
            ->assertSet('form.accounting_proof', 'Kuitansi No. 123');
    }

    public function test_asset_can_be_created_with_map_coordinates(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-MAP-0001')
            ->set('form.name', 'Aset Dengan Peta')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '3000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Uji')
            ->set('form.book_value', '2500000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('mapPickerEnabled', true)
            ->set('form.latitude', '-7.3881234')
            ->set('form.longitude', '109.3634567')
            ->set('form.map_address', 'Gedung A, Lantai 2')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-MAP-0001')->firstOrFail();

        $this->assertSame(-7.3881234, $asset->latitude);
        $this->assertSame(109.3634567, $asset->longitude);
        $this->assertSame('Gedung A, Lantai 2', $asset->map_address);
    }

    public function test_map_picker_is_off_by_default_and_clears_when_disabled(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->assertSet('mapPickerEnabled', false)
            ->set('mapPickerEnabled', true)
            ->set('form.latitude', '-7.3881234')
            ->set('form.longitude', '109.3634567')
            ->set('form.map_address', 'Gedung A')
            ->set('mapPickerEnabled', false)
            ->assertSet('form.latitude', '')
            ->assertSet('form.longitude', '')
            ->assertSet('form.map_address', '');
    }

    public function test_map_coordinates_must_be_complete_and_valid(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('mapPickerEnabled', true)
            ->set('form.latitude', '91')
            ->set('form.longitude', '109.36')
            ->call('save')
            ->assertHasErrors(['form.latitude']);
    }

    public function test_asset_creation_shows_and_saves_taxes_for_taxed_category(): void
    {
        $taxType = MasterTaxType::create([
            'name' => 'PBB Uji',
            'code' => 'PBB-UJI',
            'asset_category_id' => $this->category->id,
            'period_type' => 'yearly',
            'has_penalty' => true,
            'penalty_percentage' => 2,
            'penalty_type' => 'percentage',
            'penalty_period' => 'monthly',
            'reminder_days' => 30,
            'is_active' => true,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.category_id', $this->category->id)
            ->assertSee('PBB Uji')
            ->set('form.assets_number', 'AST-TAX-0001')
            ->set('form.name', 'Aset Berpajak')
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '10000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Toyota')
            ->set('form.book_value', '8000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('taxes.0.tax_amount', '1500000')
            ->set('taxes.0.due_date', '2027-01-15')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-TAX-0001')->firstOrFail();

        $this->assertDatabaseHas('asset_taxes', [
            'asset_id' => $asset->id,
            'tax_type_id' => $taxType->id,
            'tax_year' => 2027,
            'tax_amount' => 1500000,
            'payment_status' => 'pending',
            'approval_status' => 'pending',
        ]);
    }

    public function test_asset_tax_form_requires_amount_and_due_date_when_enabled(): void
    {
        MasterTaxType::create([
            'name' => 'Pajak Wajib Uji',
            'code' => 'TAX-REQ',
            'asset_category_id' => $this->category->id,
            'period_type' => 'yearly',
            'is_active' => true,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.category_id', $this->category->id)
            ->assertSee('Pajak Wajib Uji')
            ->set('form.assets_number', 'AST-TAX-0002')
            ->set('form.name', 'Aset Validasi Pajak')
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '1000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Uji')
            ->set('form.book_value', '800000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('taxes.0.due_date', '')
            ->call('save')
            ->assertHasErrors(['taxes.0.tax_amount', 'taxes.0.due_date']);
    }

    public function test_asset_can_be_created_with_initial_location_placement(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => 'LOC-IT',
            'name' => 'Kantor Pusat',
            'users_id' => $this->user->id,
        ]);

        $subLocation = MasterAssetsSubLocation::create([
            'name' => 'Ruang IT',
            'location_id' => $location->id,
            'users_id' => $this->user->id,
        ]);

        $employee = Employee::create(['name' => 'Petugas IT']);

        $outgoing = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-PLACED-0001')
            ->set('form.name', 'Laptop Ditempatkan')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '9000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Lenovo')
            ->set('form.book_value', '7000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('advancedPlacement', true)
            ->set('form.location_id', $location->id)
            ->set('form.sub_location_id', $subLocation->id)
            ->set('form.employees_id', $employee->id)
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-PLACED-0001')->firstOrFail();

        $this->assertDatabaseHas('assets_mutation', [
            'assets_id' => $asset->id,
            'location_id' => $location->id,
            'sub_location_id' => $subLocation->id,
            'employees_id' => $employee->id,
            'transaction_status_id' => $outgoing->id,
        ]);
        $this->assertSame($outgoing->id, $asset->fresh()->transaction_status_id);
        $this->assertSame('Ruang IT', $asset->fresh()->latestMutation?->AssetsMutationsubLocation?->name);
    }

    public function test_initial_placement_requires_responsible_employee_but_not_sub_location(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => 'LOC-VALID',
            'name' => 'Kantor Validasi',
            'users_id' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-PLACED-0002')
            ->set('form.name', 'Aset Validasi')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '1000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Acer')
            ->set('form.book_value', '800000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('advancedPlacement', true)
            ->set('form.location_id', $location->id)
            ->call('save')
            ->assertHasErrors(['form.employees_id'])
            ->assertHasNoErrors(['form.sub_location_id']);
    }

    public function test_initial_placement_saves_without_sub_location(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => 'LOC-TANPA-SUB',
            'name' => 'Kantor Tanpa Sub',
            'users_id' => $this->user->id,
        ]);

        $employee = Employee::create(['name' => 'Petugas Tanpa Sub']);

        $outgoing = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-PLACED-0003')
            ->set('form.name', 'Aset Tanpa Sub Lokasi')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '2000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Asus')
            ->set('form.book_value', '1500000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('advancedPlacement', true)
            ->set('form.location_id', $location->id)
            ->set('form.sub_location_id', '')
            ->set('form.employees_id', $employee->id)
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-PLACED-0003')->firstOrFail();

        $this->assertDatabaseHas('assets_mutation', [
            'assets_id' => $asset->id,
            'location_id' => $location->id,
            'sub_location_id' => null,
            'employees_id' => $employee->id,
            'transaction_status_id' => $outgoing->id,
        ]);
    }

    public function test_adding_asset_data_does_not_create_agenda_entries(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => 'LOC-NO-AGENDA',
            'name' => 'Kantor Tanpa Agenda',
            'users_id' => $this->user->id,
        ]);

        $employee = Employee::create(['name' => 'Petugas Tanpa Agenda']);

        MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        MasterTaxType::create([
            'name' => 'Pajak Tanpa Agenda',
            'code' => 'PJK-NO-AGENDA',
            'asset_category_id' => $this->category->id,
            'period_type' => 'yearly',
            'is_active' => true,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.category_id', $this->category->id)
            ->set('form.assets_number', 'AST-NO-AGENDA')
            ->set('form.name', 'Aset Tanpa Agenda')
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '3000000')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Asus')
            ->set('form.book_value', '2500000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->set('advancedPlacement', true)
            ->set('form.location_id', $location->id)
            ->set('form.employees_id', $employee->id)
            ->set('taxes.0.tax_amount', '100000')
            ->set('taxes.0.due_date', '2027-01-15')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::query()->where('assets_number', 'AST-NO-AGENDA')->firstOrFail();

        $this->assertDatabaseHas('asset_taxes', ['asset_id' => $asset->id]);
        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_initial_placement_lists_all_active_employees(): void
    {
        Employee::create(['name' => 'Pegawai Pilihan Satu']);
        Employee::create(['name' => 'Pegawai Pilihan Dua']);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('advancedPlacement', true)
            ->assertSee('Pegawai Pilihan Satu')
            ->assertSee('Pegawai Pilihan Dua');
    }

    public function test_initial_placement_is_off_by_default_and_resets_when_disabled(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->assertSet('advancedPlacement', false)
            ->assertDontSee('Pilih sub lokasi…');

        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('advancedPlacement', true)
            ->set('form.location_id', 'some-location')
            ->set('form.sub_location_id', 'some-sub-location')
            ->set('form.employees_id', 'some-employee')
            ->set('advancedPlacement', false)
            ->assertSet('form.location_id', '')
            ->assertSet('form.sub_location_id', '')
            ->assertSet('form.employees_id', '');
    }

    public function test_asset_create_page_offers_direct_camera_capture(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.assets.create'))
            ->assertOk()
            ->assertSee('capture="environment"', false)
            ->assertSee('wire:model.live="form.category_id"', false)
            ->assertSee('Ambil Foto');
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

    public function test_validation_failure_dispatches_the_tab_containing_the_first_error(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetForm::class)
            ->set('form.assets_number', 'AST-TAB-TEST')
            ->set('form.name', 'Aset Tab')
            ->set('form.category_id', $this->category->id)
            ->set('form.status_id', $this->status->id)
            ->set('form.condition_id', $this->condition->id)
            ->set('form.purchase_date', '2026-01-15')
            ->set('form.price', '')
            ->set('form.funding_source', 'RKA 2026')
            ->set('form.brand', 'Asus')
            ->set('form.book_value', '1000000')
            ->set('form.book_value_expiry', '2031-01-15')
            ->call('save')
            ->assertHasErrors(['form.price'])
            ->assertDispatched('asset-form-validation-failed', tab: 'nilai');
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

    public function test_edit_form_prefills_placement_and_records_a_new_mutation_on_change(): void
    {
        $locationA = MasterAssetsLocation::create([
            'kode' => 'LOC-A',
            'name' => 'Gudang A',
            'users_id' => $this->user->id,
        ]);

        $locationB = MasterAssetsLocation::create([
            'kode' => 'LOC-B',
            'name' => 'Gudang B',
            'users_id' => $this->user->id,
        ]);

        $subLocation = MasterAssetsSubLocation::create([
            'name' => 'Rak A1',
            'location_id' => $locationA->id,
            'users_id' => $this->user->id,
        ]);

        $employeeA = Employee::create(['name' => 'Pemegang A']);
        $employeeB = Employee::create(['name' => 'Pemegang B']);

        $outgoing = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Masuk',
            'users_id' => $this->user->id,
        ]);

        $asset = $this->makeAsset();

        RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: (string) $asset->id,
            mutationsNumber: 'MUT-TEST-INIT',
            mutationDate: '2026-01-20',
            transactionStatusId: $outgoing->id,
            employeesId: $employeeA->id,
            locationId: $locationA->id,
            subLocationId: $subLocation->id,
            conditionId: $asset->condition_id,
            desc: 'Penempatan awal',
            userId: $this->user->id,
        ));

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->assertSee('Penempatan & Kepemilikan')
            ->assertSet('form.location_id', $locationA->id)
            ->assertSet('form.sub_location_id', $subLocation->id)
            ->assertSet('form.employees_id', $employeeA->id)
            ->set('form.location_id', $locationB->id)
            ->set('form.employees_id', $employeeB->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(2, AssetMutation::query()->where('assets_id', $asset->id)->count());
        $this->assertDatabaseHas('assets_mutation', [
            'assets_id' => $asset->id,
            'location_id' => $locationB->id,
            'sub_location_id' => null,
            'employees_id' => $employeeB->id,
        ]);
        $this->assertSame($locationB->id, $asset->fresh()->latestMutation?->location_id);
        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_edit_without_placement_change_does_not_create_a_mutation(): void
    {
        $asset = $this->makeAsset();

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(0, AssetMutation::query()->where('assets_id', $asset->id)->count());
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

        Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->assertSee(route('app.assets.photo', $asset), false);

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

    public function test_asset_edit_shows_and_updates_existing_taxes(): void
    {
        $taxType = MasterTaxType::create([
            'name' => 'PBB Edit Uji',
            'code' => 'PBB-EDIT',
            'asset_category_id' => $this->category->id,
            'period_type' => 'yearly',
            'is_active' => true,
        ]);

        $asset = $this->makeAsset(['name' => 'Aset Berpajak Lama']);

        $tax = AssetTax::create([
            'asset_id' => $asset->id,
            'tax_type_id' => $taxType->id,
            'tax_year' => 2027,
            'tax_amount' => 1500000,
            'due_date' => '2027-01-15',
            'payment_status' => 'pending',
            'approval_status' => 'pending',
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetForm::class, ['asset' => $asset])
            ->assertSee('PBB Edit Uji')
            ->set('taxes.0.tax_amount', '2500000')
            ->set('taxes.0.due_date', '2028-02-01')
            ->call('save')
            ->assertHasNoErrors();

        $tax->refresh();

        $this->assertSame('2500000.00', (string) $tax->tax_amount);
        $this->assertSame('2028-02-01', $tax->due_date->format('Y-m-d'));
        $this->assertSame(2028, $tax->tax_year);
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

    public function test_assets_can_be_bulk_deleted_with_the_current_password(): void
    {
        $first = $this->makeAsset();
        $second = $this->makeAsset();

        Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->set('selected', [$first->id, $second->id])
            ->call('requestBulkDelete')
            ->set('bulkPassword', 'wrong-password')
            ->call('confirmBulkDelete')
            ->assertHasErrors('bulkPassword');

        $this->assertNotSoftDeleted('assets', ['id' => $first->id]);
        $this->assertNotSoftDeleted('assets', ['id' => $second->id]);

        Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->set('selected', [$first->id, $second->id])
            ->call('requestBulkDelete')
            ->set('bulkPassword', 'password')
            ->call('confirmBulkDelete')
            ->assertHasNoErrors();

        $this->assertSoftDeleted('assets', ['id' => $first->id]);
        $this->assertSoftDeleted('assets', ['id' => $second->id]);
    }
}
