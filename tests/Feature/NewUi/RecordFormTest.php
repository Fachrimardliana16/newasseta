<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Purchases\PurchaseProcess;
use App\Livewire\Records\AssetDisposalForm;
use App\Livewire\Records\AssetMaintenanceForm;
use App\Livewire\Records\AssetMaintenancesIndex;
use App\Livewire\Records\AssetMonitoringForm;
use App\Livewire\Records\AssetMutationForm;
use App\Livewire\Records\AssetMutationsIndex;
use App\Livewire\Records\AssetPurchasesIndex;
use App\Livewire\Records\AssetRequestForm;
use App\Livewire\Records\AssetRequestsIndex;
use App\Livewire\Records\AssetTaxForm;
use App\Livewire\Records\MonitoringScanner;
use App\Livewire\Records\RequestApproval;
use App\Livewire\Records\TaxPayForm;
use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\AssetMaintenance;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Models\AssetPurchase;
use App\Models\AssetRequests;
use App\Models\AssetTax;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterAssetsTransactionStatus;
use App\Models\MasterCabangUnit;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
use App\Models\MasterSubDepartments;
use App\Models\MasterTaxType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class RecordFormTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    private Asset $asset;

    private Employee $employee;

    private Employee $kepala;

    private Employee $direktur;

    private MasterAssetsLocation $location;

    private MasterAssetsSubLocation $subLocation;

    private MasterAssetsCondition $goodCondition;

    private MasterAssetsCondition $newCondition;

    private MasterAssetsTransactionStatus $outStatus;

    private MasterAssetsTransactionStatus $inStatus;

    private MasterTaxType $taxType;

    private MasterDepartments $department;

    private MasterSubDepartments $subDepartment;

    private Employee $requestor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->confirmSensitivePassword();

        $this->user = User::factory()->create();

        $this->grantAppPermissions($this->user);

        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Peralatan',
            'users_id' => $this->user->id,
        ]);

        $this->goodCondition = MasterAssetsCondition::create(['name' => 'Baik', 'users_id' => $this->user->id]);
        $this->newCondition = MasterAssetsCondition::create(['name' => 'Baru', 'users_id' => $this->user->id]);

        $active = MasterAssetsStatus::create(['name' => 'Active', 'users_id' => $this->user->id, 'is_active' => true]);
        MasterAssetsStatus::create(['name' => 'Inactive', 'users_id' => $this->user->id]);

        $this->outStatus = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);
        $this->inStatus = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Masuk',
            'users_id' => $this->user->id,
        ]);

        $this->location = MasterAssetsLocation::create([
            'kode' => 'LOK1',
            'name' => 'Kantor Pusat',
            'users_id' => $this->user->id,
        ]);

        $this->subLocation = MasterAssetsSubLocation::create([
            'name' => 'Ruang IT',
            'location_id' => $this->location->id,
            'users_id' => $this->user->id,
        ]);

        $this->asset = Asset::create([
            'assets_number' => 'AST-REC-0001',
            'name' => 'Laptop Monitoring',
            'category_id' => $category->id,
            'purchase_date' => '2025-01-10',
            'condition_id' => $this->goodCondition->id,
            'price' => 10000000,
            'funding_source' => 'RKA 2025',
            'brand' => 'Lenovo',
            'book_value' => '5000000',
            'book_value_expiry' => '2030-01-10',
            'status_id' => $active->id,
            'users_id' => $this->user->id,
        ]);

        $this->employee = Employee::create(['name' => 'Petugas Uji']);
        $this->kepala = Employee::create([
            'name' => 'Kepala Uji',
            'employee_position_id' => MasterEmployeePosition::create(['name' => 'Kepala Sub Bagian Kerumahtanggaan'])->id,
        ]);
        $this->direktur = Employee::create([
            'name' => 'Direktur Uji',
            'employee_position_id' => MasterEmployeePosition::create(['name' => 'Direktur Umum'])->id,
        ]);

        $this->taxType = MasterTaxType::create([
            'name' => 'Pajak Tahunan Uji',
            'asset_category_id' => $category->id,
            'period_type' => 'yearly',
            'reminder_days' => 30,
            'is_active' => true,
        ]);

        $this->department = MasterDepartments::create([
            'name' => 'Bagian Umum',
            'users_id' => $this->user->id,
        ]);

        $this->subDepartment = MasterSubDepartments::create([
            'name' => 'Sub Bagian Rumah Tangga',
            'departments_id' => $this->department->id,
            'users_id' => $this->user->id,
        ]);

        MasterCabangUnit::create([
            'kode' => 'CBG1',
            'nama' => 'Cabang Uji',
            'users_id' => $this->user->id,
        ]);

        $this->requestor = Employee::create([
            'name' => 'Pemohon Uji',
            'departments_id' => $this->department->id,
            'sub_department_id' => $this->subDepartment->id,
            'work_location_type' => 'pusat',
        ]);
    }

    public function test_all_create_pages_render(): void
    {
        foreach ([
            'app.mutations.create',
            'app.monitorings.create',
            'app.maintenances.create',
            'app.disposals.create',
            'app.taxes.create',
        ] as $route) {
            $this->actingAs($this->user)->get(route($route))->assertOk();
        }
    }

    public function test_record_indexes_render_formatted_rows(): void
    {
        $this->makeMaintenance();
        $this->makeMutation();
        $this->makeDisposal();
        $this->makeMonitoring();
        $this->makeTax();

        $pages = [
            'app.mutations.index' => ['MUT-EXISTING-1', 'Transaksi Keluar', 'Petugas Uji'],
            'app.monitorings.index' => ['Perubahan Kondisi', 'Baik', 'Baru'],
            'app.maintenances.index' => ['Perbaikan Ringan', 'Workshop', 'Rp 100.000'],
            'app.disposals.index' => ['DSP-EXISTING-1', 'Dimusnahkan', 'Petugas Uji'],
            'app.taxes.index' => ['Pajak Tahunan Uji', 'Rp 1.000.000', '31 Des 2026'],
        ];

        foreach ($pages as $route => $expectedValues) {
            $response = $this->actingAs($this->user)->get(route($route))->assertOk();

            foreach ($expectedValues as $value) {
                $response->assertSee($value);
            }
        }
    }

    public function test_all_edit_pages_render(): void
    {
        $maintenance = $this->makeMaintenance();
        $mutation = $this->makeMutation();
        $disposal = $this->makeDisposal();
        $monitoring = $this->makeMonitoring();
        $tax = $this->makeTax();

        $pages = [
            'app.maintenances.edit' => $maintenance,
            'app.mutations.edit' => $mutation,
            'app.disposals.edit' => $disposal,
            'app.monitorings.edit' => $monitoring,
            'app.taxes.edit' => $tax,
        ];

        foreach ($pages as $route => $record) {
            $this->confirmSensitivePassword();
            $this->actingAs($this->user)
                ->get(route($route, $record))
                ->assertOk();
        }
    }

    public function test_maintenance_can_be_created_and_updated(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetMaintenanceForm::class)
            ->set('form.maintenance_date', '2026-03-01')
            ->set('form.assets_id', $this->asset->id)
            ->set('form.service_type', 'Perbaikan Ringan')
            ->set('form.location_service', 'Workshop Internal')
            ->set('form.service_cost', '250000')
            ->set('form.desc', 'Ganti keyboard')
            ->call('save')
            ->assertHasNoErrors();

        $maintenance = AssetMaintenance::query()->latest('created_at')->firstOrFail();
        $this->assertSame($this->asset->id, $maintenance->assets_id);
        $this->assertSame('250000.00', $maintenance->service_cost);

        Livewire::actingAs($this->user)
            ->test(AssetMaintenanceForm::class, ['record' => $maintenance->id])
            ->set('form.location_service', 'Bengkel Luar')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Bengkel Luar', $maintenance->fresh()->location_service);
    }

    public function test_mutation_can_be_created_and_updates_the_asset_status(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetMutationForm::class)
            ->set('form.assets_id', $this->asset->id)
            ->set('form.mutations_number', 'MUT-TEST-0001')
            ->set('form.mutation_date', '2026-03-02')
            ->set('form.employees_id', $this->employee->id)
            ->set('form.location_id', $this->location->id)
            ->set('form.sub_location_id', $this->subLocation->id)
            ->set('form.desc', 'Mutasi keluar untuk proyek')
            ->call('save')
            ->assertHasNoErrors();

        $mutation = AssetMutation::query()->where('mutations_number', 'MUT-TEST-0001')->firstOrFail();

        $this->assertSame($this->outStatus->id, $mutation->transaction_status_id);
        $this->assertSame($this->outStatus->id, $this->asset->fresh()->transaction_status_id);
    }

    public function test_disposal_can_be_created_and_deactivates_the_asset(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetDisposalForm::class)
            ->set('form.assets_id', $this->asset->id)
            ->set('form.disposals_number', 'DSP-TEST-0001')
            ->set('form.disposal_date', '2026-03-03')
            ->set('form.book_value', '5000000')
            ->set('form.disposal_value', '1000000')
            ->set('form.disposal_reason', 'Rusak berat')
            ->set('form.disposal_process', 'dijual')
            ->set('form.petugas_id', $this->employee->id)
            ->set('form.kepala_sub_bagian_id', $this->kepala->id)
            ->set('form.direktur_id', $this->direktur->id)
            ->call('save')
            ->assertHasNoErrors();

        $disposal = AssetDisposal::query()->where('disposals_number', 'DSP-TEST-0001')->firstOrFail();

        $this->assertSame($this->asset->id, $disposal->assets_id);
        $this->assertSame('Inactive', $this->asset->fresh()->assetsStatus->name);
    }

    public function test_monitoring_can_be_created_with_automatic_asset_fields(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetMonitoringForm::class)
            ->set('form.monitoring_date', '2026-03-04')
            ->set('form.assets_id', $this->asset->id)
            ->set('form.new_condition_id', $this->newCondition->id)
            ->set('form.desc', 'Pengecekan rutin')
            ->call('save')
            ->assertHasNoErrors();

        $monitoring = AssetMonitoring::query()->latest('created_at')->firstOrFail();

        $this->assertSame($this->asset->id, $monitoring->assets_id);
        $this->assertSame('AST-REC-0001', $monitoring->assets_number);
        $this->assertSame('Laptop Monitoring', $monitoring->name);
        $this->assertSame($this->goodCondition->id, $monitoring->old_condition_id);
        $this->assertSame($this->newCondition->id, $monitoring->new_condition_id);
    }

    public function test_tax_can_be_created(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetTaxForm::class)
            ->set('form.asset_id', $this->asset->id)
            ->set('form.tax_type_id', $this->taxType->id)
            ->set('form.tax_year', 2026)
            ->set('form.tax_amount', '1500000')
            ->set('form.due_date', '2026-12-31')
            ->set('form.payment_status', 'pending')
            ->call('save')
            ->assertHasNoErrors();

        $tax = AssetTax::query()->latest('created_at')->firstOrFail();

        $this->assertSame($this->asset->id, $tax->asset_id);
        $this->assertSame($this->taxType->id, $tax->tax_type_id);
        $this->assertSame('1500000.00', $tax->tax_amount);
    }

    public function test_purchase_and_tax_payment_pages_resolve_their_route_models(): void
    {
        $request = $this->makeRequest();
        $tax = $this->makeTax();

        $this->actingAs($this->user)
            ->get(route('app.purchases.process', $request))
            ->assertOk()
            ->assertSee('Proses Pembelian');

        $this->actingAs($this->user)
            ->get(route('app.taxes.pay', $tax))
            ->assertOk()
            ->assertSee($this->asset->name);
    }

    public function test_scanner_page_accepts_an_asset_query_from_a_qr_redirect(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.monitorings.scan', ['asset' => 'AST-REC-0001']))
            ->assertOk()
            ->assertSee('Laptop Monitoring')
            ->assertSee('Catat Monitoring');
    }

    public function test_the_monitoring_scanner_finds_and_records_an_asset(): void
    {
        Livewire::actingAs($this->user)
            ->test(MonitoringScanner::class)
            ->set('barcodeInput', 'AST-REC-0001')
            ->call('searchAsset')
            ->assertSet('showAssetInfo', true)
            ->assertSet('scannedAsset.id', $this->asset->id)
            ->assertSet('form.new_condition_id', $this->goodCondition->id);

        $this->assertDatabaseHas('assets_monitoring', [
            'assets_id' => $this->asset->id,
            'desc' => 'Monitoring via scan QR Code / pencarian manual',
        ]);
    }

    public function test_the_scanner_can_save_a_new_condition(): void
    {
        Livewire::actingAs($this->user)
            ->test(MonitoringScanner::class)
            ->set('barcodeInput', 'AST-REC-0001')
            ->call('searchAsset')
            ->set('form.new_condition_id', $this->newCondition->id)
            ->set('form.desc', 'Sudah diperiksa')
            ->call('saveMonitoring')
            ->assertHasNoErrors();

        $this->assertSame($this->newCondition->id, $this->asset->fresh()->condition_id);
        $this->assertDatabaseHas('assets_monitoring', [
            'assets_id' => $this->asset->id,
            'new_condition_id' => $this->newCondition->id,
            'desc' => 'Sudah diperiksa',
        ]);
        $this->assertDatabaseMissing('agendas', [
            'related_type' => AssetMonitoring::class,
        ]);
    }

    public function test_scan_qr_redirects_to_the_new_monitoring_scanner(): void
    {
        $this->actingAs($this->user)
            ->get(route('asset.scan', $this->asset->id))
            ->assertRedirect(route('app.monitorings.scan', ['asset' => $this->asset->assets_number]));
    }

    public function test_a_purchase_can_be_processed_into_assets(): void
    {
        $request = $this->makeRequest();
        $item = $request->items->first();

        Livewire::actingAs($this->user)
            ->test(PurchaseProcess::class, ['request' => $request])
            ->set('form.purchase_date', '2026-03-06')
            ->set('form.condition_id', $this->goodCondition->id)
            ->set('form.status_id', $this->asset->status_id)
            ->set('items.'.$item->id.'.units.0.brand', 'Lenovo ThinkPad')
            ->set('items.'.$item->id.'.units.0.price', '15000000')
            ->set('items.'.$item->id.'.units.0.book_value', '12000000')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('assets', [
            'name' => 'Laptop Lama',
            'brand' => 'Lenovo ThinkPad',
            'price' => 15000000,
        ]);
        $this->assertDatabaseHas('asset_purchases', [
            'asset_request_item_id' => $item->id,
            'brand' => 'Lenovo ThinkPad',
        ]);
        $this->assertSame('purchased', $request->fresh()->purchase_status);
    }

    public function test_a_purchase_unit_can_upload_a_photo(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $request = $this->makeRequest();
        $item = $request->items->first();

        Livewire::actingAs($this->user)
            ->test(PurchaseProcess::class, ['request' => $request])
            ->set('form.purchase_date', '2026-03-06')
            ->set('form.condition_id', $this->goodCondition->id)
            ->set('form.status_id', $this->asset->status_id)
            ->set('items.'.$item->id.'.units.0.brand', 'Lenovo ThinkPad')
            ->set('items.'.$item->id.'.units.0.price', '15000000')
            ->set('items.'.$item->id.'.units.0.photo', UploadedFile::fake()->image('laptop.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $created = Asset::query()->where('brand', 'Lenovo ThinkPad')->firstOrFail();
        $purchase = AssetPurchase::query()->where('brand', 'Lenovo ThinkPad')->firstOrFail();

        $this->assertNotNull($created->img);
        Storage::disk('local')->assertExists($created->img);

        $this->actingAs($this->user)
            ->get(route('app.purchases.photo', $purchase))
            ->assertOk();
    }

    public function test_tax_payment_marks_the_tax_as_paid(): void
    {
        $tax = $this->makeTax();

        Livewire::actingAs($this->user)
            ->test(TaxPayForm::class, ['tax' => $tax])
            ->set('payment_date', '2026-03-07')
            ->set('payment_notes', 'Transfer bank')
            ->call('save')
            ->assertHasNoErrors();

        $tax->refresh();

        $this->assertSame('paid', $tax->payment_status);
        $this->assertSame($this->user->id, $tax->paid_by);
        $this->assertStringContainsString('Transfer bank', $tax->notes);
    }

    public function test_maintenance_can_be_deleted_from_the_index(): void
    {
        $maintenance = $this->makeMaintenance();

        $this->confirmSensitivePassword();

        Livewire::actingAs($this->user)
            ->test(AssetMaintenancesIndex::class)
            ->call('delete', $maintenance->id);

        $this->assertSoftDeleted('assets_maintenance', ['id' => $maintenance->id]);
    }

    public function test_deleting_a_mutation_recalculates_the_asset_status(): void
    {
        $mutation = $this->makeMutation();
        $this->asset->update(['transaction_status_id' => $this->outStatus->id]);

        $this->confirmSensitivePassword();

        Livewire::actingAs($this->user)
            ->test(AssetMutationsIndex::class)
            ->call('delete', $mutation->id);

        $this->assertSoftDeleted('assets_mutation', ['id' => $mutation->id]);
        $this->assertNull($this->asset->fresh()->transaction_status_id);
    }

    public function test_a_request_without_purchases_can_be_deleted(): void
    {
        $request = $this->makeRequest();

        Livewire::actingAs($this->user)
            ->test(AssetRequestsIndex::class)
            ->call('requestDelete', $request->id)
            ->set('deletePassword', 'password')
            ->call('confirmDelete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('assets_requests', ['id' => $request->id]);
        $this->assertDatabaseMissing('asset_request_items', ['asset_request_id' => $request->id]);
    }

    public function test_request_create_and_edit_pages_render(): void
    {
        $this->actingAs($this->user)->get(route('app.requests.create'))->assertOk();

        $request = $this->makeRequest();

        $this->confirmSensitivePassword();
        $this->actingAs($this->user)->get(route('app.requests.edit', $request))->assertOk();
        $this->actingAs($this->user)->get(route('app.requests.show', $request))->assertOk()->assertSee('PR-EXISTING-0001');
        $this->actingAs($this->user)->get(route('app.requests.approve', $request))->assertOk()->assertSee('Persetujuan Permintaan');
    }

    public function test_a_request_can_be_created_with_items(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetRequestForm::class)
            ->set('form.document_number', 'PR-TEST-0001')
            ->set('form.date', '2026-03-05')
            ->set('form.request_origin_type', 'pusat')
            ->set('form.department_id', $this->department->id)
            ->set('form.sub_department_id', $this->subDepartment->id)
            ->set('form.requested_by_pusat', $this->requestor->id)
            ->set('form.desc', 'Kebutuhan operasional')
            ->set('items.0.asset_name', 'Laptop Baru')
            ->set('items.0.category_id', $this->asset->category_id)
            ->set('items.0.quantity', 2)
            ->set('items.0.purpose', 'Staf baru')
            ->set('items.0.location_id', $this->location->id)
            ->set('items.0.sub_location_id', $this->subLocation->id)
            ->call('save')
            ->assertHasNoErrors();

        $request = AssetRequests::query()->where('document_number', 'PR-TEST-0001')->firstOrFail();

        $this->assertSame(1, $request->total_items);
        $this->assertSame(2, $request->total_quantity);
        $this->assertCount(1, $request->items);
        $this->assertSame('Laptop Baru', $request->items->first()->asset_name);
        $this->assertSame($this->requestor->id, $request->requested_by);
    }

    public function test_a_request_enters_the_purchase_queue_and_purchase_creates_an_asset(): void
    {
        Livewire::actingAs($this->user)
            ->test(AssetRequestForm::class)
            ->set('form.document_number', 'PR-FLOW-0001')
            ->set('form.date', '2026-03-05')
            ->set('form.request_origin_type', 'pusat')
            ->set('form.department_id', $this->department->id)
            ->set('form.sub_department_id', $this->subDepartment->id)
            ->set('form.requested_by_pusat', $this->requestor->id)
            ->set('items.0.asset_name', 'Laptop Alur')
            ->set('items.0.category_id', $this->asset->category_id)
            ->set('items.0.quantity', 1)
            ->set('items.0.purpose', 'Kebutuhan alur pembelian')
            ->set('items.0.location_id', $this->location->id)
            ->call('save')
            ->assertHasNoErrors();

        $request = AssetRequests::query()->where('document_number', 'PR-FLOW-0001')->firstOrFail();

        $this->assertSame('pending', $request->purchase_status);
        $this->assertFalse($request->status_request);

        Livewire::actingAs($this->user)
            ->test(AssetPurchasesIndex::class)
            ->assertSee('PR-FLOW-0001')
            ->assertSee('Belum Dibeli')
            ->set('statusFilter', 'pending')
            ->assertSee('PR-FLOW-0001')
            ->set('statusFilter', 'purchased')
            ->assertDontSee('PR-FLOW-0001');

        Livewire::actingAs($this->user)
            ->test(PurchaseProcess::class, ['request' => $request])
            ->assertRedirect(route('app.purchases.index'));

        Livewire::actingAs($this->user)
            ->test(RequestApproval::class, ['assetRequest' => $request])
            ->set('approvals.kepala_sub_bagian', true)
            ->set('approvals.kepala_bagian_umum', true)
            ->set('approvals.kepala_bagian_keuangan', true)
            ->set('approvals.direktur_umum', true)
            ->set('approvals.direktur_utama', true)
            ->call('save')
            ->assertHasNoErrors();

        $request->refresh();
        $this->assertTrue($request->status_request);

        $item = $request->items->firstOrFail();

        Livewire::actingAs($this->user)
            ->test(PurchaseProcess::class, ['request' => $request])
            ->set('form.purchase_date', '2026-03-06')
            ->set('form.condition_id', $this->goodCondition->id)
            ->set('form.status_id', $this->asset->status_id)
            ->set('items.'.$item->id.'.units.0.brand', 'Lenovo Flow')
            ->set('items.'.$item->id.'.units.0.price', '9000000')
            ->set('items.'.$item->id.'.units.0.book_value', '7000000')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.assets.index'));

        $this->assertSame('purchased', $request->fresh()->purchase_status);
        $this->assertDatabaseHas('assets', [
            'name' => 'Laptop Alur',
            'brand' => 'Lenovo Flow',
            'price' => 9000000,
        ]);

        $this->actingAs($this->user)
            ->get(route('app.assets.index'))
            ->assertOk()
            ->assertSee('Laptop Alur');

        $this->actingAs($this->user)
            ->get(route('app.requests.show', $request))
            ->assertOk()
            ->assertSee('Riwayat Pembelian')
            ->assertSee('Laptop Alur')
            ->assertSee('Lenovo Flow');

        Livewire::actingAs($this->user)
            ->test(AssetPurchasesIndex::class)
            ->set('statusFilter', 'purchased')
            ->assertSee('PR-FLOW-0001')
            ->assertSee('1 / 1 unit')
            ->assertSee('Sudah Dibeli');
    }

    public function test_request_item_ids_are_preserved_and_approval_resets_when_items_change(): void
    {
        $request = $this->makeRequest();
        $item = $request->items->firstOrFail();

        $this->assertTrue($request->status_request);

        Livewire::actingAs($this->user)
            ->test(AssetRequestForm::class, ['record' => $request->id])
            ->set('items.0.asset_name', 'Laptop Revisi')
            ->set('items.0.quantity', 2)
            ->call('save')
            ->assertHasNoErrors();

        $request->refresh();
        $item->refresh();

        $this->assertSame($item->id, $request->items->firstOrFail()->id);
        $this->assertSame('Laptop Revisi', $item->asset_name);
        $this->assertFalse($request->status_request);
        $this->assertFalse($request->kepala_sub_bagian);
    }

    public function test_request_cannot_be_edited_after_purchase_has_started(): void
    {
        $request = $this->makeRequest();
        $request->update(['purchase_status' => 'in_progress']);

        $this->confirmSensitivePassword();

        $this->actingAs($this->user)
            ->get(route('app.requests.edit', $request))
            ->assertRedirect(route('app.requests.index'));
    }

    public function test_request_document_is_private_and_requires_request_permission(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('request-docs/form.pdf', 'private-document');

        $request = $this->makeRequest();
        $request->update(['docs' => 'request-docs/form.pdf']);

        $this->actingAs($this->user)
            ->get(route('app.requests.document', $request))
            ->assertOk();

        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('app.requests.document', $request))
            ->assertForbidden();
    }

    public function test_deleting_a_request_requires_password_and_removes_its_private_document(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('request-docs/form.pdf', 'private-document');

        $request = $this->makeRequest();
        $request->update(['docs' => 'request-docs/form.pdf']);

        Livewire::actingAs($this->user)
            ->test(AssetRequestsIndex::class)
            ->call('requestDelete', $request->id)
            ->set('deletePassword', 'wrong-password')
            ->call('confirmDelete')
            ->assertHasErrors('deletePassword');

        $this->assertDatabaseHas('assets_requests', ['id' => $request->id]);
        Storage::disk('local')->assertExists('request-docs/form.pdf');

        Livewire::actingAs($this->user)
            ->test(AssetRequestsIndex::class)
            ->call('requestDelete', $request->id)
            ->set('deletePassword', 'password')
            ->call('confirmDelete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('assets_requests', ['id' => $request->id]);
        Storage::disk('local')->assertMissing('request-docs/form.pdf');
    }

    public function test_requests_can_be_bulk_deleted_with_password(): void
    {
        $request = $this->makeRequest();

        Livewire::actingAs($this->user)
            ->test(AssetRequestsIndex::class)
            ->set('selected', [$request->id])
            ->call('requestBulkDelete')
            ->set('bulkPassword', 'wrong-password')
            ->call('confirmBulkDelete')
            ->assertHasErrors('bulkPassword');

        $this->assertDatabaseHas('assets_requests', ['id' => $request->id]);

        Livewire::actingAs($this->user)
            ->test(AssetRequestsIndex::class)
            ->set('selected', [$request->id])
            ->call('requestBulkDelete')
            ->set('bulkPassword', 'password')
            ->call('confirmBulkDelete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('assets_requests', ['id' => $request->id]);
    }

    public function test_a_request_can_be_updated_with_items(): void
    {
        $request = $this->makeRequest();

        Livewire::actingAs($this->user)
            ->test(AssetRequestForm::class, ['record' => $request->id])
            ->set('items.0.quantity', 3)
            ->call('addItem')
            ->set('items.1.asset_name', 'Printer Baru')
            ->set('items.1.category_id', $this->asset->category_id)
            ->set('items.1.quantity', 1)
            ->set('items.1.purpose', 'Cetak dokumen')
            ->set('items.1.location_id', $this->location->id)
            ->call('save')
            ->assertHasNoErrors();

        $request->refresh();

        $this->assertSame(2, $request->total_items);
        $this->assertSame(4, $request->total_quantity);
        $this->assertCount(2, $request->items);
        $this->assertSame('Printer Baru', $request->items->firstWhere('asset_name', 'Printer Baru')?->asset_name);
    }

    private function makeRequest(): AssetRequests
    {
        $request = AssetRequests::create([
            'document_number' => 'PR-EXISTING-0001',
            'date' => '2026-01-01',
            'request_origin_type' => 'pusat',
            'department_id' => $this->department->id,
            'sub_department_id' => $this->subDepartment->id,
            'requested_by' => $this->requestor->id,
            'desc' => 'Permintaan awal',
            'docs' => '',
            'users_id' => $this->user->id,
            'kepala_sub_bagian' => true,
            'kepala_bagian_umum' => true,
            'kepala_bagian_keuangan' => true,
            'direktur_umum' => true,
            'direktur_utama' => true,
        ]);

        $request->items()->create([
            'asset_name' => 'Laptop Lama',
            'category_id' => $this->asset->category_id,
            'location_id' => $this->location->id,
            'sub_location_id' => $this->subLocation->id,
            'quantity' => 1,
            'purpose' => 'Operasional',
        ]);

        $request->update(['total_items' => 1, 'total_quantity' => 1]);

        return $request;
    }

    private function makeMaintenance(): AssetMaintenance
    {
        return AssetMaintenance::create([
            'maintenance_date' => '2026-01-01',
            'location_service' => 'Workshop',
            'assets_id' => $this->asset->id,
            'service_type' => 'Perbaikan Ringan',
            'service_cost' => 100000,
            'users_id' => $this->user->id,
        ]);
    }

    private function makeMutation(): AssetMutation
    {
        return AssetMutation::create([
            'mutations_number' => 'MUT-EXISTING-1',
            'mutation_date' => '2026-01-01',
            'assets_id' => $this->asset->id,
            'assets_number' => $this->asset->assets_number,
            'name' => $this->asset->name,
            'condition_id' => $this->asset->condition_id,
            'employees_id' => $this->employee->id,
            'location_id' => $this->location->id,
            'sub_location_id' => $this->subLocation->id,
            'transaction_status_id' => $this->outStatus->id,
            'users_id' => $this->user->id,
        ]);
    }

    private function makeDisposal(): AssetDisposal
    {
        return AssetDisposal::create([
            'disposal_date' => '2026-01-01',
            'disposals_number' => 'DSP-EXISTING-1',
            'assets_id' => $this->asset->id,
            'book_value' => 5000000,
            'disposal_reason' => 'Rusak',
            'disposal_value' => 0,
            'disposal_process' => 'dimusnahkan',
            'petugas_id' => $this->employee->id,
            'kepala_sub_bagian_id' => $this->kepala->id,
            'direktur_id' => $this->direktur->id,
            'users_id' => $this->user->id,
        ]);
    }

    private function makeMonitoring(): AssetMonitoring
    {
        return AssetMonitoring::create([
            'monitoring_date' => '2026-01-01',
            'assets_id' => $this->asset->id,
            'name' => $this->asset->name,
            'assets_number' => $this->asset->assets_number,
            'old_condition_id' => $this->goodCondition->id,
            'new_condition_id' => $this->newCondition->id,
            'users_id' => $this->user->id,
        ]);
    }

    private function makeTax(): AssetTax
    {
        return AssetTax::create([
            'asset_id' => $this->asset->id,
            'tax_type_id' => $this->taxType->id,
            'tax_year' => 2026,
            'tax_amount' => 1000000,
            'due_date' => '2026-12-31',
            'payment_status' => 'pending',
        ]);
    }
}
