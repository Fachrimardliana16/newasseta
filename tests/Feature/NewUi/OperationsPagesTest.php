<?php

namespace Tests\Feature\NewUi;

use App\Actions\RecordAtkStockMovementAction;
use App\Livewire\Dashboard;
use App\Livewire\Operations\AtkDashboard;
use App\Livewire\Operations\AtkItemsIndex;
use App\Livewire\Operations\AtkRestockIndex;
use App\Livewire\Operations\FacilityComplaintIndex;
use App\Livewire\Operations\ObReportsIndex;
use App\Models\AtkItem;
use App\Models\AtkStockLot;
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

        $this->confirmSensitivePassword();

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

        $this->confirmSensitivePassword();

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
            ->assertSee('Daftar Barang ATK')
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
            ->assertSee('Stok & Pengambilan ATK')
            ->assertSee('Riwayat Stok Masuk');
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

    public function test_atk_stock_and_stock_in_reports_render_in_modals_and_export_pdf(): void
    {
        $safe = AtkItem::query()->create([
            'name' => 'Kertas Aman',
            'barcode' => 'ATK-AMAN-01',
            'category' => 'Kertas',
            'unit' => 'rim',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 55000,
            'users_id' => $this->user->id,
        ]);

        AtkItem::query()->create([
            'name' => 'Pulpen Menipis',
            'barcode' => 'ATK-MENIPIS-01',
            'category' => 'Alat Tulis',
            'unit' => 'pcs',
            'stock' => 1,
            'min_stock' => 2,
            'price' => 3500,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $safe->id,
            type: 'in',
            quantity: 5,
            movementDate: now()->toDateString(),
            notes: 'Pembelian rutin bulan ini',
            userId: $this->user->id,
        );

        RecordAtkStockMovementAction::run(
            itemId: $safe->id,
            type: 'in',
            quantity: 1,
            movementDate: now()->subMonth()->toDateString(),
            notes: 'Pembelian lama',
            userId: $this->user->id,
        );

        $component = Livewire::test(AtkRestockIndex::class)
            ->call('openStockReport')
            ->assertSet('stockReportOpen', true)
            ->assertSee('Laporan Stok ATK')
            ->assertSee('Kertas Aman')
            ->assertSee('Pulpen Menipis');

        $component->set('stockReportStatus', 'low');
        $html = $component->html();
        $stockModal = substr($html, (int) strpos($html, 'Laporan Stok ATK'));

        $this->assertStringContainsString('Pulpen Menipis', $stockModal);
        $this->assertStringNotContainsString('Kertas Aman', $stockModal);

        $inComponent = Livewire::test(AtkRestockIndex::class)
            ->call('openInReport')
            ->assertSet('inReportOpen', true)
            ->assertSee('Laporan Riwayat Stok Masuk')
            ->assertSee('Pembelian rutin bulan ini')
            ->set('inReportFrom', now()->toDateString())
            ->set('inReportTo', now()->toDateString());

        $inHtml = $inComponent->html();
        $inModal = substr($inHtml, (int) strpos($inHtml, 'Laporan Riwayat Stok Masuk'));

        $this->assertStringContainsString('Pembelian rutin bulan ini', $inModal);
        $this->assertStringNotContainsString('Pembelian lama', $inModal);

        $stockPdf = $this->actingAs($this->user)->get(route('export.atk-stock', ['status' => 'low']));
        $stockPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $stockPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $stockPdf->getContent());
        $this->assertDatabaseHas('report_verifications', ['report' => 'Laporan Stok ATK']);

        $stockInPdf = $this->actingAs($this->user)->get(route('export.atk-stock-in', [
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'q' => 'Kertas',
        ]));
        $stockInPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $stockInPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $stockInPdf->getContent());
        $this->assertDatabaseHas('report_verifications', ['report' => 'Laporan Riwayat Stok Masuk ATK']);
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

        $html = Livewire::test(AtkRestockIndex::class)
            ->call('openReport')
            ->set('reportFrom', now()->toDateString())
            ->set('reportTo', now()->toDateString())
            ->html();

        $reportHtml = substr($html, (int) strpos($html, 'Laporan Pengambilan ATK'));

        $this->assertStringContainsString('Pengambil Baru', $reportHtml);
        $this->assertStringNotContainsString('Pengambil Lama', $reportHtml);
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

        $this->confirmSensitivePassword();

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

        $this->confirmSensitivePassword();

        Livewire::test(AtkItemsIndex::class)
            ->set('selected', [$first->id, $second->id])
            ->call('bulkDelete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('atk_items', ['id' => $first->id]);
        $this->assertDatabaseMissing('atk_items', ['id' => $second->id]);
    }

    public function test_atk_stock_movements_consume_lots_in_fifo_order(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Kertas Continuous',
            'unit' => 'box',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 30000,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 5,
            movementDate: '2026-01-01',
            notes: 'Batch lama',
            userId: $this->user->id,
        );

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 10,
            movementDate: '2026-01-05',
            notes: 'Batch baru',
            userId: $this->user->id,
        );

        $lots = AtkStockLot::query()
            ->where('atk_item_id', $item->id)
            ->orderBy('received_date')
            ->get();

        $this->assertCount(2, $lots);
        $this->assertSame(5, $lots[0]->remaining);
        $this->assertSame(10, $lots[1]->remaining);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 7,
            movementDate: '2026-01-10',
            recipientName: 'Rina',
            userId: $this->user->id,
        );

        $this->assertSame(8, $item->fresh()->stock);
        $this->assertSame(0, $lots[0]->fresh()->remaining);
        $this->assertSame(8, $lots[1]->fresh()->remaining);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 3,
            movementDate: '2026-01-11',
            recipientName: 'Rina',
            userId: $this->user->id,
        );

        $this->assertSame(5, $item->fresh()->stock);
        $this->assertSame(5, $lots[1]->fresh()->remaining);
    }

    public function test_atk_stock_in_warns_to_clear_old_remaining_stock_first(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Amplop Coklat',
            'barcode' => 'ATK-00040',
            'unit' => 'pack',
            'stock' => 3,
            'min_stock' => 5,
            'price' => 7000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->set('form.atk_item_id', $item->id)
            ->set('form.quantity', 10)
            ->set('form.movement_date', now()->toDateString())
            ->set('form.notes', 'Restock baru')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('flashType', 'warning')
            ->assertSee('Utamakan mengambil stok lama dulu (FIFO)');

        $this->assertSame(13, $item->fresh()->stock);

        $lots = AtkStockLot::query()
            ->where('atk_item_id', $item->id)
            ->orderBy('received_date')
            ->orderBy('created_at')
            ->get();

        $this->assertCount(2, $lots);
        $this->assertSame(3, $lots[0]->remaining);
        $this->assertSame(10, $lots[1]->remaining);

        Livewire::test(AtkRestockIndex::class)
            ->call('openUsage')
            ->set('scanCode', 'ATK-00040')
            ->call('addScan')
            ->assertHasNoErrors()
            ->assertSee('FIFO: ada 2 batch')
            ->assertSee('ambil stok lama dulu');
    }

    public function test_atk_pos_manual_item_picker_is_searchable_and_adds_item(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Penghapus Whiteboard',
            'barcode' => 'ATK-00030',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 5000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openUsage')
            ->assertSee('Cari pilihan')
            ->set('manualItemId', $item->id)
            ->call('addManualItem')
            ->assertHasNoErrors()
            ->assertSet('manualItemId', '')
            ->assertSet('usageCart.0.id', $item->id)
            ->assertSet('usageCart.0.quantity', 1)
            ->assertSee('Penghapus Whiteboard');
    }

    public function test_atk_pos_shows_low_stock_warning_and_marks_out_of_stock(): void
    {
        AtkItem::query()->create([
            'name' => 'Tinta Printer',
            'barcode' => 'ATK-00020',
            'unit' => 'botol',
            'stock' => 2,
            'min_stock' => 5,
            'price' => 45000,
            'users_id' => $this->user->id,
        ]);

        AtkItem::query()->create([
            'name' => 'Map Arsip',
            'barcode' => 'ATK-00021',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 3000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('openUsage')
            ->assertSee('STOK HABIS')
            ->set('scanCode', 'ATK-00020')
            ->call('addScan')
            ->assertHasNoErrors()
            ->assertSee('Stok menipis')
            ->set('scanCode', 'ATK-00021')
            ->call('addScan')
            ->assertHasErrors(['scanCode'])
            ->assertSee('Stok habis: Map Arsip tidak dapat diambil.');
    }

    public function test_dashboard_overview_and_atk_tab_render(): void
    {
        AtkItem::query()->create([
            'name' => 'Kertas HVS',
            'barcode' => 'ATK-00050',
            'unit' => 'rim',
            'stock' => 3,
            'min_stock' => 0,
            'price' => 50000,
            'users_id' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(Dashboard::class)
            ->assertOk()
            ->assertSee('Ringkasan Semua')
            ->assertSee('Dashboard ATK')
            ->assertSee('Ringkasan ATK')
            ->assertSee('Stok ATK Menipis')
            ->assertSee('Kertas HVS')
            ->call('setTab', 'atk')
            ->assertSee('Analisa Stok & Pengambilan ATK')
            ->assertSee('Arus Stok 6 Bulan')
            ->assertSee('Barang Paling Diambil')
            ->assertSee('Pengambil Terbanyak');
    }

    public function test_dashboard_asset_tab_shows_detailed_analytics(): void
    {
        Livewire::actingAs($this->user)
            ->test(Dashboard::class)
            ->call('setTab', 'aset')
            ->assertOk()
            ->assertSee('Total Aset')
            ->assertSee('Nilai Perolehan')
            ->assertSee('Tunggakan Pajak')
            ->assertSee('Aset per Kategori')
            ->assertSee('Kondisi Aset')
            ->assertSee('Sumber Dana')
            ->assertSee('Aset Terbaru')
            ->assertSee('Mutasi Terbaru')
            ->assertSee('Pajak Jatuh Tempo 30 Hari');
    }

    public function test_atk_dashboard_shows_monthly_analysis_and_recent_pickups(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Map Plastik',
            'barcode' => 'ATK-00051',
            'unit' => 'pcs',
            'stock' => 20,
            'min_stock' => 2,
            'price' => 2500,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 4,
            movementDate: \App\Support\Wib::now()->toDateString(),
            recipientName: 'Budi Santoso',
            departmentName: 'Bagian Umum',
            purpose: 'Rapat koordinasi',
            userId: $this->user->id,
        );

        Livewire::actingAs($this->user)
            ->test(AtkDashboard::class)
            ->assertOk()
            ->assertSee('Analisa Stok & Pengambilan ATK')
            ->assertSee('Barang Paling Diambil')
            ->assertSee('Map Plastik')
            ->assertSee('Pengambil Terbanyak')
            ->assertSee('Budi Santoso')
            ->assertSee('Batch FIFO Terlama')
            ->assertSee('Pengambilan Terbaru');
    }

    public function test_atk_pickup_report_can_be_printed_as_pdf(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Kertas Continuous',
            'barcode' => 'ATK-00052',
            'unit' => 'box',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 30000,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 2,
            movementDate: \App\Support\Wib::now()->toDateString(),
            recipientName: 'Rina',
            departmentName: 'Bagian Umum',
            purpose: 'Kebutuhan rapat',
            userId: $this->user->id,
        );

        $response = $this->actingAs($this->user)->get(route('export.atk-pickups', [
            'start_date' => \App\Support\Wib::now()->toDateString(),
            'end_date' => \App\Support\Wib::now()->toDateString(),
        ]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertDatabaseHas('report_verifications', ['report' => 'Laporan Pengambilan ATK']);
    }

    public function test_atk_qr_labels_can_be_printed_for_selected_items(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Kertas HVS A4 70gsm',
            'barcode' => 'ATK-00001',
            'category' => 'Kertas',
            'unit' => 'rim',
            'stock' => 25,
            'min_stock' => 5,
            'price' => 55000,
            'users_id' => $this->user->id,
        ]);

        $this->get(route('app.atk.qr-bulk', ['ids' => $item->id]))
            ->assertOk()
            ->assertSee('Cetak QR Label ATK')
            ->assertSee('Kertas HVS A4 70gsm')
            ->assertSee('ATK-00001')
            ->assertSee('data:image/png;base64,', false)
            ->assertSee('3 kolom × 7 baris');

        $this->post(route('app.atk.qr-bulk'), ['ids' => $item->id])
            ->assertOk()
            ->assertSee('ATK-00001');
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

        $this->assertDatabaseMissing('agendas', [
            'related_type' => AtkStockMovement::class,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->assertSee('Riwayat Pengambilan')
            ->assertSee('Siti Aminah')
            ->assertSee('Kebutuhan rapat koordinasi')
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

    public function test_super_admin_can_delete_pickup_history_and_stock_is_restored(): void
    {
        Storage::fake('local');

        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Kertas Sampul',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 4000,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 10,
            movementDate: '2026-01-01',
            notes: 'Batch awal',
            userId: $this->user->id,
        );

        Storage::disk('local')->put('atk-usage-photos/bukti.jpg', 'photo');

        $pickup = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 4,
            movementDate: '2026-01-05',
            recipientName: 'Rina',
            photo: 'atk-usage-photos/bukti.jpg',
            userId: $this->user->id,
        );

        $this->assertSame(6, $item->fresh()->stock);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->call('deleteMovement', $pickup->id)
            ->assertHasNoErrors()
            ->assertSet('flashType', 'success')
            ->assertSee('Stok dikembalikan');

        $this->assertSame(10, $item->fresh()->stock);
        $this->assertSoftDeleted('atk_stock_movements', ['id' => $pickup->id]);
        $this->assertSame(10, (int) AtkStockLot::query()->where('atk_item_id', $item->id)->sum('remaining'));
        Storage::disk('local')->assertMissing('atk-usage-photos/bukti.jpg');
    }

    public function test_deleting_a_pickup_refills_fifo_lots_in_reverse_order(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Kertas Continuous',
            'unit' => 'box',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 30000,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 5,
            movementDate: '2026-01-01',
            notes: 'Batch lama',
            userId: $this->user->id,
        );

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 10,
            movementDate: '2026-01-05',
            notes: 'Batch baru',
            userId: $this->user->id,
        );

        $pickup = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 7,
            movementDate: '2026-01-10',
            recipientName: 'Rina',
            userId: $this->user->id,
        );

        $lots = AtkStockLot::query()
            ->where('atk_item_id', $item->id)
            ->orderBy('received_date')
            ->get();

        $this->assertSame(0, $lots[0]->remaining);
        $this->assertSame(8, $lots[1]->remaining);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->call('deleteMovement', $pickup->id)
            ->assertHasNoErrors();

        $this->assertSame(15, $item->fresh()->stock);
        $this->assertSame(5, $lots[0]->fresh()->remaining);
        $this->assertSame(10, $lots[1]->fresh()->remaining);
    }

    public function test_super_admin_can_delete_stock_in_and_stock_is_reduced(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Map Coklat',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 3000,
            'users_id' => $this->user->id,
        ]);

        $stockIn = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 10,
            movementDate: '2026-01-01',
            notes: 'Restock',
            userId: $this->user->id,
        );

        $this->assertSame(10, $item->fresh()->stock);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->call('deleteMovement', $stockIn->id)
            ->assertHasNoErrors()
            ->assertSet('flashType', 'success')
            ->assertSee('Stok dikurangi');

        $this->assertSame(0, $item->fresh()->stock);
        $this->assertSoftDeleted('atk_stock_movements', ['id' => $stockIn->id]);
        $this->assertSame(0, AtkStockLot::query()->where('atk_stock_movement_id', $stockIn->id)->count());
    }

    public function test_deleting_stock_in_is_rejected_when_the_stock_has_already_been_used(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Spidol Boardmarker',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 12000,
            'users_id' => $this->user->id,
        ]);

        $stockIn = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 10,
            movementDate: '2026-01-01',
            notes: 'Restock',
            userId: $this->user->id,
        );

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 4,
            movementDate: '2026-01-02',
            recipientName: 'Rina',
            userId: $this->user->id,
        );

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->call('deleteMovement', $stockIn->id)
            ->assertHasNoErrors()
            ->assertSet('flashType', 'error')
            ->assertSee('sudah terpakai');

        $this->assertSame(6, $item->fresh()->stock);
        $this->assertNotSoftDeleted('atk_stock_movements', ['id' => $stockIn->id]);
        $this->assertSame(6, (int) AtkStockLot::query()->where('atk_item_id', $item->id)->sum('remaining'));
    }

    public function test_deleting_stock_movement_requires_super_admin(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Amplop Putih',
            'unit' => 'pack',
            'stock' => 8,
            'min_stock' => 2,
            'price' => 6000,
            'users_id' => $this->user->id,
        ]);

        $pickup = AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 2,
            'movement_date' => now()->toDateString(),
            'recipient_name' => 'Rina',
            'users_id' => $this->user->id,
        ]);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->call('deleteMovement', $pickup->id)
            ->assertForbidden();

        $this->assertSame(8, $item->fresh()->stock);
        $this->assertNotSoftDeleted('atk_stock_movements', ['id' => $pickup->id]);
    }

    public function test_deleting_stock_movement_requires_fresh_password_confirmation(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Amplop Putih',
            'unit' => 'pack',
            'stock' => 8,
            'min_stock' => 2,
            'price' => 6000,
            'users_id' => $this->user->id,
        ]);

        $pickup = AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 2,
            'movement_date' => now()->toDateString(),
            'recipient_name' => 'Rina',
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkRestockIndex::class)
            ->call('deleteMovement', $pickup->id)
            ->assertForbidden();

        $this->assertSame(8, $item->fresh()->stock);
        $this->assertNotSoftDeleted('atk_stock_movements', ['id' => $pickup->id]);
    }

    public function test_super_admin_can_bulk_delete_pickup_history_and_stock_is_restored(): void
    {
        Storage::fake('local');

        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Kertas HVS',
            'unit' => 'rim',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 55000,
            'users_id' => $this->user->id,
        ]);

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 10,
            movementDate: '2026-01-01',
            userId: $this->user->id,
        );

        Storage::disk('local')->put('atk-usage-photos/a.jpg', 'a');

        $first = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 2,
            movementDate: '2026-01-02',
            recipientName: 'Rina',
            photo: 'atk-usage-photos/a.jpg',
            userId: $this->user->id,
        );

        $second = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 3,
            movementDate: '2026-01-03',
            recipientName: 'Budi',
            userId: $this->user->id,
        );

        $this->assertSame(5, $item->fresh()->stock);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->set('selectUsagePage', true)
            ->assertCount('selectedUsage', 2)
            ->call('bulkDeleteUsage')
            ->assertHasNoErrors()
            ->assertSet('flashType', 'success')
            ->assertSee('Stok sudah dikembalikan')
            ->assertSet('selectedUsage', []);

        $this->assertSame(10, $item->fresh()->stock);
        $this->assertSoftDeleted('atk_stock_movements', ['id' => $first->id]);
        $this->assertSoftDeleted('atk_stock_movements', ['id' => $second->id]);
        $this->assertSame(10, (int) AtkStockLot::query()->where('atk_item_id', $item->id)->sum('remaining'));
        Storage::disk('local')->assertMissing('atk-usage-photos/a.jpg');
    }

    public function test_super_admin_can_bulk_delete_stock_in_history_and_stock_is_reduced(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Map Arsip',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 3000,
            'users_id' => $this->user->id,
        ]);

        $first = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 5,
            movementDate: '2026-01-01',
            userId: $this->user->id,
        );

        $second = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 7,
            movementDate: '2026-01-02',
            userId: $this->user->id,
        );

        $this->assertSame(12, $item->fresh()->stock);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->set('selectedHistory', [$first->id, $second->id])
            ->call('bulkDeleteHistory')
            ->assertHasNoErrors()
            ->assertSet('flashType', 'success')
            ->assertSee('Stok sudah dikurangi')
            ->assertSet('selectedHistory', []);

        $this->assertSame(0, $item->fresh()->stock);
        $this->assertSoftDeleted('atk_stock_movements', ['id' => $first->id]);
        $this->assertSoftDeleted('atk_stock_movements', ['id' => $second->id]);
        $this->assertSame(0, AtkStockLot::query()->where('atk_item_id', $item->id)->count());
    }

    public function test_bulk_delete_stock_in_rolls_back_when_selected_stock_has_been_used(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $item = AtkItem::query()->create([
            'name' => 'Spidol Permanen',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 2,
            'price' => 10000,
            'users_id' => $this->user->id,
        ]);

        $first = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 4,
            movementDate: '2026-01-01',
            userId: $this->user->id,
        );

        $second = RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'in',
            quantity: 4,
            movementDate: '2026-01-02',
            userId: $this->user->id,
        );

        RecordAtkStockMovementAction::run(
            itemId: $item->id,
            type: 'out',
            quantity: 5,
            movementDate: '2026-01-03',
            recipientName: 'Rina',
            userId: $this->user->id,
        );

        $this->assertSame(3, $item->fresh()->stock);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->set('selectedHistory', [$first->id, $second->id])
            ->call('bulkDeleteHistory')
            ->assertHasNoErrors()
            ->assertSet('flashType', 'error')
            ->assertSee('sudah terpakai');

        $this->assertSame(3, $item->fresh()->stock);
        $this->assertNotSoftDeleted('atk_stock_movements', ['id' => $first->id]);
        $this->assertNotSoftDeleted('atk_stock_movements', ['id' => $second->id]);
        $this->assertSame(3, (int) AtkStockLot::query()->where('atk_item_id', $item->id)->sum('remaining'));
    }

    public function test_bulk_delete_stock_history_requires_super_admin(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Amplop Coklat',
            'unit' => 'pack',
            'stock' => 8,
            'min_stock' => 2,
            'price' => 7000,
            'users_id' => $this->user->id,
        ]);

        $pickup = AtkStockMovement::query()->create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 2,
            'movement_date' => now()->toDateString(),
            'recipient_name' => 'Rina',
            'users_id' => $this->user->id,
        ]);

        $this->confirmSensitivePassword();

        Livewire::test(AtkRestockIndex::class)
            ->set('selectedUsage', [$pickup->id])
            ->call('bulkDeleteUsage')
            ->assertForbidden();

        $this->assertSame(8, $item->fresh()->stock);
        $this->assertNotSoftDeleted('atk_stock_movements', ['id' => $pickup->id]);
    }
}
