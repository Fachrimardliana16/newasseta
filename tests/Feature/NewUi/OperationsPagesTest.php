<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Operations\AtkItemsIndex;
use App\Livewire\Operations\ObReportsIndex;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Models\ObWorkReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class OperationsPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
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
            ->assertSee('Laporan Pekerjaan OB')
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
            ->assertSet('showModal', false);

        $report = ObWorkReport::query()->where('task', 'Menyapu ruang server')->firstOrFail();

        $this->assertSame('in_progress', $report->status);
        $this->assertSame($this->user->id, $report->users_id);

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

    public function test_ob_report_can_upload_documentation_photo(): void
    {
        Storage::fake('public');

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
        Storage::disk('public')->assertExists($report->photo);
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

    public function test_atk_stock_in_and_out_are_recorded(): void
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
            ->call('openStock', $item->id)
            ->set('stockForm.type', 'out')
            ->set('stockForm.quantity', 4)
            ->set('stockForm.movement_date', now()->toDateString())
            ->set('stockForm.notes', 'Dipakai rapat')
            ->call('saveStock')
            ->assertHasNoErrors()
            ->assertSet('showStockModal', false);

        $this->assertSame(6, $item->fresh()->stock);
        $this->assertDatabaseHas('atk_stock_movements', [
            'atk_item_id' => $item->id,
            'type' => 'out',
            'quantity' => 4,
            'notes' => 'Dipakai rapat',
        ]);

        Livewire::test(AtkItemsIndex::class)
            ->call('openStock', $item->id)
            ->set('stockForm.type', 'in')
            ->set('stockForm.quantity', 5)
            ->set('stockForm.movement_date', now()->toDateString())
            ->call('saveStock')
            ->assertHasNoErrors();

        $this->assertSame(11, $item->fresh()->stock);
    }

    public function test_atk_stock_out_cannot_exceed_available_stock(): void
    {
        $item = AtkItem::query()->create([
            'name' => 'Stapler',
            'unit' => 'pcs',
            'stock' => 2,
            'min_stock' => 1,
            'price' => 15000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(AtkItemsIndex::class)
            ->call('openStock', $item->id)
            ->set('stockForm.type', 'out')
            ->set('stockForm.quantity', 99)
            ->set('stockForm.movement_date', now()->toDateString())
            ->call('saveStock')
            ->assertHasErrors('stockForm.quantity');

        $this->assertSame(2, $item->fresh()->stock);
        $this->assertSame(0, AtkStockMovement::query()->where('atk_item_id', $item->id)->count());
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

        Livewire::test(AtkItemsIndex::class)
            ->set('low', '1')
            ->assertSee('Spidol Kering')
            ->assertDontSee('Buku Agenda');
    }
}
