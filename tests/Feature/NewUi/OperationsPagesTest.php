<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Operations\AtkItemsIndex;
use App\Livewire\Operations\AtkRestockIndex;
use App\Livewire\Operations\FacilityComplaintIndex;
use App\Livewire\Operations\ObReportsIndex;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Models\Employee;
use App\Models\MasterDepartments;
use App\Models\MasterSubDepartments;
use App\Models\ObWorkReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class OperationsPagesTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
        $this->actingAs($this->user);
    }

    public function test_ob_report_page_renders(): void
    {
        ObWorkReport::query()->create([
            'report_date' => now()->toDateString(),
            'officer_name' => 'Budi OB',
            'location' => 'Lantai 1',
            'task' => 'Membersihkan lobi',
            'status' => 'completed',
            'users_id' => $this->user->id,
        ]);

        $this->get('/app/ob-reports')
            ->assertOk()
            ->assertSee('Laporan Facility Care')
            ->assertSee('Membersihkan lobi')
            ->assertSee('Budi OB');
    }

    public function test_ob_report_can_be_created_updated_and_deleted(): void
    {
        Livewire::test(ObReportsIndex::class)
            ->call('openCreate')
            ->set('form.report_date', now()->toDateString())
            ->set('form.officer_name', 'Siti OB')
            ->set('form.location', 'Ruang Server')
            ->set('form.task', 'Menyapu ruang server')
            ->set('form.description', 'Area server dan koridor')
            ->set('form.status', 'in_progress')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('formOpen', false);

        $report = ObWorkReport::query()->where('task', 'Menyapu ruang server')->firstOrFail();

        $this->assertSame('pending', $report->status);
        $this->assertSame($this->user->id, $report->users_id);
        $this->assertSame($this->user->name, $report->officer_name);

        Livewire::test(ObReportsIndex::class)
            ->call('openEdit', $report->id)
            ->set('form.status', 'completed')
            ->set('form.task', 'Menyapu dan mengepel ruang server')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('ob_work_reports', [
            'id' => $report->id,
            'status' => 'completed',
            'task' => 'Menyapu dan mengepel ruang server',
        ]);

        Livewire::test(ObReportsIndex::class)
            ->call('delete', $report->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('ob_work_reports', ['id' => $report->id]);
    }

    public function test_admin_can_choose_the_facility_officer(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin', 'web'));
        $this->grantAppPermissions($admin);

        $staff = User::factory()->create();
        $staff->assignRole(Role::findOrCreate('staff_ob', 'web'));

        $this->actingAs($admin);

        Livewire::test(ObReportsIndex::class)
            ->call('openCreate')
            ->assertSee('Pilih petugas…')
            ->set('form.officer_name', $staff->name)
            ->set('form.location', 'Gudang')
            ->set('form.task', 'Menata stok gudang')
            ->call('save')
            ->assertHasNoErrors();

        $report = ObWorkReport::query()->where('task', 'Menata stok gudang')->firstOrFail();

        $this->assertSame($staff->name, $report->officer_name);
    }

    public function test_staff_officer_field_is_hidden_and_auto_filled(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole(Role::findOrCreate('staff_ob', 'web'));
        $this->grantAppPermissions($staff);

        $this->actingAs($staff);

        Livewire::test(ObReportsIndex::class)
            ->call('openCreate')
            ->assertDontSee('Pilih petugas…')
            ->set('form.location', 'Lobi')
            ->set('form.task', 'Membersihkan kaca')
            ->call('save')
            ->assertHasNoErrors();

        $report = ObWorkReport::query()->where('task', 'Membersihkan kaca')->firstOrFail();

        $this->assertSame($staff->name, $report->officer_name);
    }

    public function test_ob_report_can_upload_documentation_photo(): void
    {
        Storage::fake('local');

        Livewire::test(ObReportsIndex::class)
            ->call('openCreate')
            ->set('form.officer_name', 'Petugas Foto')
            ->set('form.location', 'Halaman Depan')
            ->set('form.task', 'Memotong rumput')
            ->set('photo', UploadedFile::fake()->image('dokumentasi.jpg', 640, 480))
            ->call('save')
            ->assertHasNoErrors();

        $report = ObWorkReport::query()->where('task', 'Memotong rumput')->firstOrFail();

        $this->assertNotNull($report->photo);
        Storage::disk('local')->assertExists($report->photo);
    }

    public function test_atk_page_renders(): void
    {
        AtkItem::query()->create([
            'name' => 'Kertas A4',
            'category' => 'Kertas',
            'unit' => 'rim',
            'stock' => 3,
            'min_stock' => 5,
            'price' => 55000,
            'users_id' => $this->user->id,
        ]);

        $this->get('/app/atk')
            ->assertOk()
            ->assertSee('Pengelolaan ATK')
            ->assertSee('Kertas A4')
            ->assertSee('Menipis');
    }

    public function test_atk_item_can_be_created_with_initial_stock_movement(): void
    {
        Livewire::test(AtkItemsIndex::class)
            ->call('openCreate')
            ->set('form.name', 'Pulpen Hitam')
            ->set('form.category', 'Alat Tulis')
            ->set('form.unit', 'pcs')
            ->set('form.stock', 12)
            ->set('form.min_stock', 4)
            ->set('form.price', 3500)
            ->call('saveItem')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $item = AtkItem::query()->where('name', 'Pulpen Hitam')->firstOrFail();

        $this->assertSame(12, $item->stock);
        $this->assertDatabaseHas('atk_stock_movements', [
            'atk_item_id' => $item->id,
            'type' => 'in',
            'quantity' => 12,
            'notes' => 'Saldo awal barang',
        ]);
    }

    public function test_atk_usage_records_stock_out(): void
    {
        Storage::fake('local');

        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkItemsIndex::class)
            ->call('openUsage', $item->id)
            ->set('usageForm.quantity', 4)
            ->set('usageForm.recipient_name', 'Rina')
            ->set('usageForm.movement_date', now()->toDateString())
            ->set('usageForm.notes', 'Dipakai rapat')
            ->set('usagePhoto', UploadedFile::fake()->image('bukti.jpg', 640, 480))
            ->call('saveUsage')
            ->assertHasNoErrors()
            ->assertSet('usageOpen', false);

        $this->assertSame(6, $item->fresh()->stock);

        $movement = AtkStockMovement::query()->where('atk_item_id', $item->id)->firstOrFail();

        $this->assertSame(4, $movement->quantity);
        $this->assertSame('Rina', $movement->recipient_name);
        $this->assertNotNull($movement->photo);
        $this->assertSame($this->user->id, $movement->users_id);
        Storage::disk('local')->assertExists($movement->photo);
    }

    public function test_atk_usage_requires_recipient_and_verification_photo(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkItemsIndex::class)
            ->call('openUsage', $item->id)
            ->set('usageForm.quantity', 1)
            ->set('usageForm.movement_date', now()->toDateString())
            ->call('saveUsage')
            ->assertHasErrors(['usageForm.recipient_name', 'usagePhoto']);

        $this->assertSame(10, $item->fresh()->stock);
    }

    public function test_atk_stock_records_stock_in(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->set('form.atk_item_id', $item->id)
            ->set('form.quantity', 5)
            ->set('form.movement_date', now()->toDateString())
            ->set('form.notes', 'Pembelian rutin')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(15, $item->fresh()->stock);
        $this->assertDatabaseHas('atk_stock_movements', [
            'atk_item_id' => $item->id,
            'type' => 'in',
            'quantity' => 5,
            'notes' => 'Pembelian rutin',
        ]);
    }

    public function test_atk_restock_page_renders(): void
    {
        $this->get('/app/atk/stock')
            ->assertOk()
            ->assertSee('Stock ATK')
            ->assertSee('Riwayat Stock');
    }

    public function test_atk_stock_out_cannot_exceed_available_stock(): void
    {
        Storage::fake('local');

        $item = AtkItem::query()->create([
            'name' => 'Stapler',
            'unit' => 'pcs',
            'stock' => 2,
            'min_stock' => 1,
            'price' => 15000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkItemsIndex::class)
            ->call('openUsage', $item->id)
            ->set('usageForm.quantity', 99)
            ->set('usageForm.recipient_name', 'Rina')
            ->set('usageForm.movement_date', now()->toDateString())
            ->set('usagePhoto', UploadedFile::fake()->image('bukti.jpg', 640, 480))
            ->call('saveUsage')
            ->assertHasErrors('usageForm.quantity');

        $this->assertSame(2, $item->fresh()->stock);
        $this->assertSame(0, AtkStockMovement::query()->where('atk_item_id', $item->id)->count());
    }

    public function test_stock_page_opens_the_usage_report_from_a_query_parameter(): void
    {
        $this->get('/app/atk/stock?report=1')
            ->assertOk()
            ->assertSee('Laporan Pengambilan ATK');
    }

    public function test_atk_stock_usage_report_renders_in_modal(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 2,
            'recipient_name' => 'Rina',
            'movement_date' => now()->toDateString(),
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openReport')
            ->assertSet('reportOpen', true)
            ->assertSee('Laporan Pengambilan ATK')
            ->assertSee('Rina')
            ->assertSee('Map Plastik');
    }

    public function test_atk_usage_verification_photo_is_served_to_authenticated_users(): void
    {
        Storage::fake('local');

        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        Storage::disk('local')->put('atk-usage-photos/bukti.jpg', 'fake-image');

        $movement = AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 1,
            'recipient_name' => 'Rina',
            'movement_date' => now()->toDateString(),
            'photo' => 'atk-usage-photos/bukti.jpg',
            'users_id' => $this->user->id,
        ]);

        $this->get(route('app.atk.usage-photo', $movement))->assertOk();
    }

    public function test_atk_usage_report_filters_by_date(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 1,
            'recipient_name' => 'Pengambil Lama',
            'movement_date' => now()->subMonth()->toDateString(),
            'users_id' => $this->user->id,
        ]);

        AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 1,
            'recipient_name' => 'Pengambil Baru',
            'movement_date' => now()->toDateString(),
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openReport')
            ->set('reportFrom', now()->toDateString())
            ->set('reportTo', now()->toDateString())
            ->assertSee('Pengambil Baru')
            ->assertDontSee('Pengambil Lama');
    }

    public function test_facility_complaint_is_created_and_appears_in_facility_care_list(): void
    {
        $this->get('/app/facility-complaints')
            ->assertOk()
            ->assertSee('Pengaduan Fasilitas');

        Livewire::test(FacilityComplaintIndex::class)
            ->set('form.location', 'Gedung A, lantai 2')
            ->set('form.category', 'pemeliharaan')
            ->set('form.task', 'Pintu ruang rapat rusak')
            ->set('form.description', 'Pintu tidak bisa dikunci.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.ob-reports', ['type' => 'complaint']));

        $this->assertDatabaseHas('ob_work_reports', [
            'report_type' => 'complaint',
            'category' => 'pemeliharaan',
            'task' => 'Pintu ruang rapat rusak',
            'officer_name' => $this->user->name,
        ]);

        $this->get('/app/ob-reports?type=complaint')
            ->assertOk()
            ->assertSee('Pintu ruang rapat rusak')
            ->assertSee('Pengaduan');
    }

    public function test_atk_low_stock_filter_only_shows_low_items(): void
    {
        AtkItem::query()->create([
            'name' => 'Spidol Kering',
            'unit' => 'pcs',
            'stock' => 1,
            'min_stock' => 5,
            'price' => 8000,
            'users_id' => $this->user->id,
        ]);

        AtkItem::query()->create([
            'name' => 'Buku Agenda',
            'unit' => 'pcs',
            'stock' => 20,
            'min_stock' => 5,
            'price' => 30000,
            'users_id' => $this->user->id,
        ]);

        $component = Livewire::test(AtkItemsIndex::class)
            ->set('low', '1')
            ->assertSee('Spidol Kering');

        $items = $component->viewData('items');

        $this->assertTrue($items->contains(fn (AtkItem $item): bool => $item->name === 'Spidol Kering'));
        $this->assertFalse($items->contains(fn (AtkItem $item): bool => $item->name === 'Buku Agenda'));
    }

    public function test_ob_reports_can_be_bulk_deleted(): void
    {
        $first = ObWorkReport::query()->create([
            'report_date' => now()->toDateString(),
            'officer_name' => 'Budi OB',
            'location' => 'Lantai 1',
            'task' => 'Membersihkan lobi',
            'status' => 'completed',
            'users_id' => $this->user->id,
        ]);

        $second = ObWorkReport::query()->create([
            'report_date' => now()->toDateString(),
            'officer_name' => 'Siti OB',
            'location' => 'Lantai 2',
            'task' => 'Membersihkan koridor',
            'status' => 'pending',
            'users_id' => $this->user->id,
        ]);

        Livewire::test(ObReportsIndex::class)
            ->set('selected', [$first->id, $second->id])
            ->call('bulkDelete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('ob_work_reports', ['id' => $first->id]);
        $this->assertDatabaseMissing('ob_work_reports', ['id' => $second->id]);
    }

    public function test_atk_items_can_be_bulk_deleted(): void
    {
        $first = AtkItem::query()->create([
            'name' => 'Pulpen Uji',
            'unit' => 'pcs',
            'stock' => 2,
            'min_stock' => 1,
            'price' => 3000,
            'users_id' => $this->user->id,
        ]);

        $second = AtkItem::query()->create([
            'name' => 'Map Uji',
            'unit' => 'pcs',
            'stock' => 1,
            'min_stock' => 1,
            'price' => 5000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkItemsIndex::class)
            ->set('selected', [$first->id, $second->id])
            ->call('bulkDelete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('atk_items', ['id' => $first->id]);
        $this->assertDatabaseMissing('atk_items', ['id' => $second->id]);
    }

    public function test_atk_item_barcode_is_auto_generated_and_unique(): void
    {
        Livewire::test(AtkItemsIndex::class)
            ->call('openCreate')
            ->set('form.name', 'Buku Tulis A5')
            ->set('form.unit', 'pcs')
            ->set('form.stock', 5)
            ->set('form.min_stock', 1)
            ->set('form.price', 4000)
            ->call('saveItem')
            ->assertHasNoErrors();

        Livewire::test(AtkItemsIndex::class)
            ->call('openCreate')
            ->set('form.name', 'Buku Tulis A4')
            ->set('form.unit', 'pcs')
            ->set('form.stock', 5)
            ->set('form.min_stock', 1)
            ->set('form.price', 5000)
            ->call('saveItem')
            ->assertHasNoErrors();

        $first = AtkItem::query()->where('name', 'Buku Tulis A5')->firstOrFail();
        $second = AtkItem::query()->where('name', 'Buku Tulis A4')->firstOrFail();

        $this->assertMatchesRegularExpression('/^ATK-\d{5}$/', (string) $first->barcode);
        $this->assertNotSame($first->barcode, $second->barcode);
    }

    public function test_atk_stock_pos_scan_records_usage_with_employee_department(): void
    {
        Storage::fake('local');

        $department = MasterDepartments::query()->create([
            'name' => 'Bagian Umum',
            'users_id' => $this->user->id,
        ]);

        $subDepartment = MasterSubDepartments::query()->create([
            'name' => 'Sub Bagian Rumah Tangga',
            'departments_id' => $department->id,
            'users_id' => $this->user->id,
        ]);

        $employee = Employee::query()->create([
            'name' => 'Siti Aminah',
            'departments_id' => $department->id,
            'sub_department_id' => $subDepartment->id,
            'work_location_type' => 'pusat',
        ]);

        $pen = AtkItem::query()->create([
            'name' => 'Pulpen Biru',
            'barcode' => 'ATK-00001',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        $paper = AtkItem::query()->create([
            'name' => 'Kertas F4',
            'barcode' => 'ATK-00002',
            'unit' => 'rim',
            'stock' => 4,
            'min_stock' => 1,
            'price' => 50000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openUsage')
            ->assertSet('usageOpen', true)
            ->set('scanCode', 'ATK-00001')
            ->call('addScan')
            ->assertHasNoErrors()
            ->set('scanCode', 'ATK-00001')
            ->call('addScan')
            ->assertHasNoErrors()
            ->set('scanCode', 'ATK-00002')
            ->call('addScan')
            ->assertHasNoErrors()
            ->assertSet('usageCart.0.quantity', 2)
            ->assertSet('usageCart.1.quantity', 1)
            ->set('usageForm.employee_id', $employee->id)
            ->assertSet('usageForm.department_name', 'Bagian Umum / Sub Bagian Rumah Tangga')
            ->set('usageForm.movement_date', now()->toDateString())
            ->set('usageForm.purpose', 'Kebutuhan rapat koordinasi')
            ->set('usagePhoto', UploadedFile::fake()->image('bukti.jpg', 640, 480))
            ->call('saveUsage')
            ->assertHasNoErrors()
            ->assertSet('usageOpen', false);

        $this->assertSame(8, $pen->fresh()->stock);
        $this->assertSame(3, $paper->fresh()->stock);

        $penMovement = AtkStockMovement::query()->where('atk_item_id', $pen->id)->firstOrFail();

        $this->assertSame('out', $penMovement->type);
        $this->assertSame(2, $penMovement->quantity);
        $this->assertSame($employee->id, $penMovement->employee_id);
        $this->assertSame('Siti Aminah', $penMovement->recipient_name);
        $this->assertSame('Bagian Umum / Sub Bagian Rumah Tangga', $penMovement->department_name);
        $this->assertSame('Kebutuhan rapat koordinasi', $penMovement->purpose);
        $this->assertSame($this->user->id, $penMovement->users_id);
        $this->assertNotNull($penMovement->photo);
        Storage::disk('local')->assertExists($penMovement->photo);

        $this->assertDatabaseHas('atk_stock_movements', [
            'atk_item_id' => $paper->id,
            'type' => 'out',
            'quantity' => 1,
            'employee_id' => $employee->id,
            'purpose' => 'Kebutuhan rapat koordinasi',
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openUsage')
            ->set('scanCode', 'ATK-00001')
            ->call('addScan')
            ->set('usageForm.employee_id', $employee->id)
            ->set('usageForm.movement_date', now()->toDateString())
            ->set('usageForm.purpose', 'Uji')
            ->call('saveUsage')
            ->assertHasErrors(['usagePhoto']);
    }

    public function test_atk_stock_pos_scan_rejects_unknown_barcode_and_insufficient_stock(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Stapler',
            'barcode' => 'ATK-00009',
            'unit' => 'pcs',
            'stock' => 1,
            'min_stock' => 1,
            'price' => 15000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openUsage')
            ->set('scanCode', 'TIDAK-ADA')
            ->call('addScan')
            ->assertHasErrors(['scanCode'])
            ->set('scanCode', 'ATK-00009')
            ->call('addScan')
            ->assertHasNoErrors()
            ->set('scanCode', 'ATK-00009')
            ->call('addScan')
            ->assertHasErrors(['scanCode'])
            ->assertCount('usageCart', 1)
            ->assertSet('usageCart.0.quantity', 1);
    }
}
