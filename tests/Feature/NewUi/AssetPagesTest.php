<?php

namespace Tests\Feature\NewUi;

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
use App\Support\ExportProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class AssetPagesTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    private Asset $laptop;

    private Asset $printer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();

        $this->grantAppPermissions($this->user);

        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Peralatan',
            'users_id' => $this->user->id,
        ]);

        $condition = MasterAssetsCondition::create([
            'name' => 'Baik',
            'users_id' => $this->user->id,
            'requires_attention' => false,
        ]);

        $status = MasterAssetsStatus::create([
            'name' => 'Active',
            'users_id' => $this->user->id,
            'is_active' => true,
        ]);

        $this->laptop = Asset::create([
            'assets_number' => 'AST-TEST-0001',
            'name' => 'Laptop Uji',
            'category_id' => $category->id,
            'purchase_date' => '2025-01-10',
            'condition_id' => $condition->id,
            'price' => 10000000,
            'funding_source' => 'RKA 2025',
            'brand' => 'Lenovo',
            'book_value' => '5000000',
            'book_value_expiry' => '2030-01-10',
            'status_id' => $status->id,
            'users_id' => $this->user->id,
        ]);

        $this->printer = Asset::create([
            'assets_number' => 'AST-TEST-0002',
            'name' => 'Printer Uji',
            'category_id' => $category->id,
            'purchase_date' => '2025-02-10',
            'condition_id' => $condition->id,
            'price' => 2000000,
            'funding_source' => 'RKA 2025',
            'brand' => 'Canon',
            'book_value' => '1000000',
            'book_value_expiry' => '2030-02-10',
            'status_id' => $status->id,
            'users_id' => $this->user->id,
        ]);
    }

    public function test_the_dashboard_renders_for_an_authenticated_user(): void
    {
        $this->actingAs($this->user)
            ->get('/app')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Total Aset');
    }

    public function test_the_asset_list_renders(): void
    {
        $this->actingAs($this->user)
            ->get('/app/assets')
            ->assertOk()
            ->assertSee('Daftar Aset')
            ->assertSee('Status / Pemegang')
            ->assertSee('Laptop Uji')
            ->assertSee('Printer Uji')
            ->assertSee('AST-TEST-0001')
            ->assertDontSee('Cetak Inventaris');
    }

    public function test_asset_map_page_renders_assets_with_coordinates(): void
    {
        $this->laptop->update([
            'latitude' => -7.388,
            'longitude' => 109.363,
            'map_address' => 'Kantor Pusat',
        ]);

        $this->actingAs($this->user)
            ->get('/app/assets/map')
            ->assertOk()
            ->assertSee('Peta Aset')
            ->assertSee('LAPTOP UJI')
            ->assertSee('Kantor Pusat')
            ->assertSee('Filter daftar aset')
            ->assertSee('Cari aset di daftar')
            ->assertSee('Google Maps')
            ->assertSee('matches(', false);
    }

    public function test_asset_map_places_unmapped_notice_above_the_map_and_builds_rich_popup_links(): void
    {
        $this->laptop->update([
            'latitude' => -7.388,
            'longitude' => 109.363,
            'map_address' => 'Kantor Pusat',
        ]);

        $response = $this->actingAs($this->user)
            ->get('/app/assets/map')
            ->assertOk();

        $html = $response->getContent();
        $noticePosition = strpos($html, 'belum memiliki koordinat maupun batas area');
        $mapPosition = strpos($html, 'data-asset-map');

        $this->assertNotFalse($noticePosition);
        $this->assertNotFalse($mapPosition);
        $this->assertLessThan($mapPosition, $noticePosition);

        $component = Livewire::actingAs($this->user)->test(\App\Livewire\Assets\AssetMapIndex::class);
        $laptop = collect($component->viewData('mapAssets'))->firstWhere('id', (string) $this->laptop->getKey());

        $this->assertNotNull($laptop);
        $this->assertTrue($laptop['has_point']);
        $this->assertStringContainsString('google.com/maps', (string) $laptop['google_maps_url']);
        $this->assertStringContainsString('google.com/maps/dir', (string) $laptop['google_maps_directions_url']);
        $this->assertStringContainsString('/edit', (string) $laptop['edit_url']);
    }

    public function test_the_asset_list_shows_summary_cards(): void
    {
        $this->actingAs($this->user)
            ->get('/app/assets')
            ->assertOk()
            ->assertSee('Total Aset')
            ->assertSee('Aset Aktif')
            ->assertSee('Perlu Perhatian')
            ->assertSee('Nilai Perolehan');
    }

    public function test_the_asset_list_clamps_invalid_sort_and_page_size_values(): void
    {
        $this->actingAs($this->user);

        Livewire::test(AssetIndex::class)
            ->set('sort', 'malicious_column')
            ->set('direction', 'desc; drop table assets')
            ->set('perPage', 100000)
            ->assertOk()
            ->assertSee('Laptop Uji');
    }

    public function test_the_asset_list_renders_loading_skeletons(): void
    {
        $this->actingAs($this->user);

        Livewire::test(AssetIndex::class)
            ->assertSeeHtml('wire:loading.delay.grid')
            ->assertSeeHtml('wire:loading.remove.delay.grid')
            ->assertSeeHtml('wire:loading.delay.block')
            ->assertSeeHtml('animate-pulse');
    }

    public function test_asset_thumbnail_shows_loading_indicator_until_image_loads(): void
    {
        $this->laptop->update(['img' => 'asset-photos/demo.webp']);

        $html = view('components.asset-thumbnail', [
            'asset' => $this->laptop->fresh(),
            'size' => 'sm',
        ])->render();

        $this->assertStringContainsString('animate-spin', $html);
        $this->assertStringContainsString('x-on:load="loaded = true; failed = false"', $html);
        $this->assertStringContainsString('x-on:error="failed = true"', $html);
        $this->assertStringContainsString("x-bind:class=\"{ 'opacity-100': loaded, 'opacity-0': ! loaded }\"", $html);
    }

    public function test_the_asset_list_can_be_searched(): void
    {
        $this->actingAs($this->user);

        Livewire::test(AssetIndex::class)
            ->set('q', 'Print')
            ->assertSee('Printer Uji')
            ->assertDontSee('Laptop Uji');
    }

    public function test_summary_cards_follow_the_configured_flags_and_active_filters(): void
    {
        $attentionCondition = MasterAssetsCondition::create([
            'name' => 'Perlu Dicek',
            'users_id' => $this->user->id,
            'requires_attention' => true,
        ]);

        $inactiveStatus = MasterAssetsStatus::create([
            'name' => 'Disimpan',
            'users_id' => $this->user->id,
            'is_active' => false,
        ]);

        $activeStatus = MasterAssetsStatus::create([
            'name' => 'Siap Pakai',
            'users_id' => $this->user->id,
            'is_active' => true,
        ]);

        $this->makeAsset('AST-TEST-0003', 'Meja Rusak', 5000000, $inactiveStatus, $attentionCondition);
        $this->makeAsset('AST-TEST-0004', 'Kursi Kerja', 3000000, $activeStatus, $this->laptop->conditionAsset);

        $component = Livewire::actingAs($this->user)->test(AssetIndex::class);
        $stats = $component->viewData('stats');

        $this->assertSame(4, (int) $stats->total_assets);
        $this->assertSame(3, (int) $stats->active_assets);
        $this->assertSame(1, (int) $stats->needs_attention);
        $this->assertEquals(20000000, (float) $stats->total_value);

        $component->set('q', 'Printer');
        $stats = $component->viewData('stats');

        $this->assertSame(1, (int) $stats->total_assets);
        $this->assertSame(1, (int) $stats->active_assets);
        $this->assertSame(0, (int) $stats->needs_attention);
        $this->assertEquals(2000000, (float) $stats->total_value);
        $this->assertSame(1, $component->viewData('assets')->total());
    }

    public function test_asset_detail_only_loads_and_paginates_the_active_tab(): void
    {
        $taxType = MasterTaxType::create([
            'name' => 'PBB Uji',
            'code' => 'PBB-UI',
            'is_active' => true,
        ]);

        for ($index = 1; $index <= 12; $index++) {
            AssetTax::create([
                'asset_id' => $this->laptop->id,
                'tax_type_id' => $taxType->id,
                'tax_year' => 2020 + $index,
                'tax_amount' => 100000,
                'due_date' => now()->addDays($index)->toDateString(),
                'payment_status' => 'pending',
                'approval_status' => 'pending',
            ]);
        }

        $component = Livewire::actingAs($this->user)->test(AssetShow::class, ['asset' => $this->laptop]);

        $component
            ->assertSet('tab', 'mutasi')
            ->assertSet('tabCounts.pajak', 12)
            ->assertSet('tabCounts.mutasi', 0);

        $this->assertSame(0, $component->viewData('items')->total());

        $component->call('setTab', 'pajak');

        $items = $component->viewData('items');

        $this->assertSame(12, $items->total());
        $this->assertCount(10, $items->items());
    }

    public function test_the_asset_list_can_be_filtered_by_holding_status(): void
    {
        $location = MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Lokasi Uji',
            'users_id' => $this->user->id,
        ]);

        $subLocation = MasterAssetsSubLocation::create([
            'name' => 'Sub Lokasi Uji',
            'location_id' => $location->id,
            'users_id' => $this->user->id,
        ]);

        $employee = Employee::create([
            'name' => 'Pegawai Uji',
            'users_id' => $this->user->id,
        ]);

        $keluar = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        AssetMutation::create([
            'mutations_number' => 'MUT-UI-0001',
            'mutation_date' => '2026-11-26',
            'assets_id' => $this->laptop->id,
            'assets_number' => $this->laptop->assets_number,
            'name' => $this->laptop->name,
            'condition_id' => $this->laptop->condition_id,
            'employees_id' => $employee->id,
            'location_id' => $location->id,
            'sub_location_id' => $subLocation->id,
            'transaction_status_id' => $keluar->id,
            'users_id' => $this->user->id,
        ]);

        $this->actingAs($this->user);

        Livewire::test(AssetIndex::class)
            ->set('holding', 'with_employee')
            ->assertSee('Laptop Uji')
            ->assertDontSee('Printer Uji');

        Livewire::test(AssetIndex::class)
            ->set('holding', 'never_mutated')
            ->assertSee('Printer Uji')
            ->assertDontSee('Laptop Uji');
    }

    public function test_the_asset_list_can_be_filtered_by_location_and_sub_location(): void
    {
        $locationA = MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Lokasi A',
            'users_id' => $this->user->id,
        ]);

        $locationB = MasterAssetsLocation::create([
            'kode' => '02',
            'name' => 'Lokasi B',
            'users_id' => $this->user->id,
        ]);

        $subLocationA = MasterAssetsSubLocation::create([
            'name' => 'Sub A1',
            'location_id' => $locationA->id,
            'users_id' => $this->user->id,
        ]);

        $subLocationB = MasterAssetsSubLocation::create([
            'name' => 'Sub B1',
            'location_id' => $locationB->id,
            'users_id' => $this->user->id,
        ]);

        $employee = Employee::create([
            'name' => 'Pegawai Uji',
            'users_id' => $this->user->id,
        ]);

        $keluar = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        foreach ([[$this->laptop, 'MUT-UI-LOC-1', $locationA, $subLocationA], [$this->printer, 'MUT-UI-LOC-2', $locationB, $subLocationB]] as [$asset, $number, $location, $subLocation]) {
            AssetMutation::create([
                'mutations_number' => $number,
                'mutation_date' => '2026-11-26',
                'assets_id' => $asset->id,
                'assets_number' => $asset->assets_number,
                'name' => $asset->name,
                'condition_id' => $asset->condition_id,
                'employees_id' => $employee->id,
                'location_id' => $location->id,
                'sub_location_id' => $subLocation->id,
                'transaction_status_id' => $keluar->id,
                'users_id' => $this->user->id,
            ]);
        }

        $this->actingAs($this->user);

        Livewire::test(AssetIndex::class)
            ->set('location', $locationA->id)
            ->assertSee('Laptop Uji')
            ->assertDontSee('Printer Uji')
            ->set('subLocation', $subLocationA->id)
            ->assertSee('Laptop Uji')
            ->assertDontSee('Printer Uji')
            ->set('location', $locationB->id)
            ->assertSet('subLocation', '')
            ->assertSee('Printer Uji')
            ->assertDontSee('Laptop Uji');
    }

    public function test_the_asset_list_supports_sorting_columns(): void
    {
        $alpha = MasterAssetsCondition::create([
            'name' => 'Alpha',
            'users_id' => $this->user->id,
            'requires_attention' => false,
        ]);

        $zeta = MasterAssetsCondition::create([
            'name' => 'Zeta',
            'users_id' => $this->user->id,
            'requires_attention' => false,
        ]);

        $this->laptop->update([
            'name' => 'Beta Laptop',
            'condition_id' => $alpha->id,
            'price' => 10000000,
            'accounting_transaction_date' => '2026-03-01',
        ]);

        $this->printer->update([
            'name' => 'Alpha Printer',
            'condition_id' => $zeta->id,
            'price' => 2000000,
            'accounting_transaction_date' => '2026-01-01',
        ]);

        $this->actingAs($this->user);
        $component = Livewire::test(AssetIndex::class)
            ->set('sort', 'assets_number')
            ->set('direction', 'asc');
        $names = fn (): array => $component->viewData('assets')->getCollection()->pluck('name')->all();

        $component->call('sortBy', 'name');
        $this->assertSame(['Alpha Printer', 'Beta Laptop'], $names());

        $component->call('sortBy', 'name');
        $this->assertSame(['Beta Laptop', 'Alpha Printer'], $names());

        $component->call('sortBy', 'condition');
        $this->assertSame(['Beta Laptop', 'Alpha Printer'], $names());

        $component->call('sortBy', 'transaction_date');
        $this->assertSame(['Alpha Printer', 'Beta Laptop'], $names());

        $component->call('sortBy', 'price');
        $this->assertSame(['Alpha Printer', 'Beta Laptop'], $names());

        $component->call('sortBy', 'price');
        $this->assertSame(['Beta Laptop', 'Alpha Printer'], $names());
    }

    public function test_bulk_asset_labels_can_be_printed_for_selected_assets(): void
    {
        $progressKey = 'test-label-'.uniqid();

        $response = $this->actingAs($this->user)->get(route('asset.print-barcode-bulk', [
            'ids' => $this->laptop->id.','.$this->printer->id,
            'progress_key' => $progressKey,
        ]));

        $response->assertOk()
            ->assertSee('Preview Stiker Aset Massal')
            ->assertSee('100 × 40 mm (10 × 4 cm)')
            ->assertSee('label-page', false)
            ->assertSee('grid-template-columns: repeat(2, 100mm)')
            ->assertSee('png-zip-download-form', false)
            ->assertSee('data-print-mode="zip"', false)
            ->assertSee('assetaBulkPrint', false)
            ->assertSee($this->laptop->assets_number)
            ->assertSee($this->printer->assets_number);

        $this->assertSame(100, ExportProgress::get($progressKey)['percent'] ?? null);

        ExportProgress::forget($progressKey);
    }

    public function test_asset_label_png_zip_can_be_downloaded(): void
    {
        $progressKey = 'test-png-zip-'.uniqid();

        $response = $this->actingAs($this->user)->post(route('asset.print-barcode-png-zip'), [
            'ids' => $this->laptop->id.','.$this->printer->id,
            'progress_key' => $progressKey,
        ]);

        $response->assertOk();
        $this->assertStringContainsString('application/zip', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('.zip', (string) $response->headers->get('content-disposition'));

        $this->assertSame(100, ExportProgress::get($progressKey)['percent'] ?? null);
        ExportProgress::forget($progressKey);

        $zipPath = $response->baseResponse->getFile()->getPathname();
        $zip = new \ZipArchive();

        $this->assertTrue($zip->open($zipPath) === true);
        $this->assertSame(2, $zip->numFiles);

        $firstPng = $zip->getFromIndex(0);
        $this->assertIsString($firstPng);
        $this->assertStringStartsWith("\x89PNG", $firstPng);

        $size = getimagesizefromstring($firstPng);
        $this->assertIsArray($size);
        $this->assertSame(1181, $size[0]);
        $this->assertSame(472, $size[1]);
        $this->assertStringContainsString('pHYs', $firstPng);

        $zip->close();
    }

    public function test_asset_png_zip_job_processes_multiple_batches_and_downloads_zip(): void
    {
        $status = MasterAssetsStatus::findOrFail($this->laptop->status_id);
        $ids = [(string) $this->laptop->id, (string) $this->printer->id];

        for ($index = 1; $index <= 12; $index++) {
            $asset = $this->makeAsset(
                'AST-JOB-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'Aset Job '.$index,
                100000,
                $status,
            );
            $ids[] = (string) $asset->id;
        }

        $progressKey = 'test-png-job-'.uniqid();

        $start = $this->actingAs($this->user)->post(route('asset.print-barcode-png-zip.start'), [
            'ids' => implode(',', $ids),
            'progress_key' => $progressKey,
        ]);

        $start->assertOk()->assertJson(['total' => 14]);
        $job = (string) $start->json('job');
        $this->assertMatchesRegularExpression('/^[a-f0-9]{24}$/', $job);

        $first = $this->actingAs($this->user)->post(route('asset.print-barcode-png-zip.process', ['job' => $job]));
        $first->assertOk()->assertJson(['done' => 12, 'total' => 14, 'completed' => false]);

        $second = $this->actingAs($this->user)->post(route('asset.print-barcode-png-zip.process', ['job' => $job]));
        $second->assertOk()->assertJson(['done' => 14, 'total' => 14, 'completed' => true]);

        $download = $this->actingAs($this->user)->get(route('asset.print-barcode-png-zip.download', ['job' => $job]));
        $download->assertOk();
        $this->assertStringContainsString('application/zip', (string) $download->headers->get('content-type'));

        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($download->baseResponse->getFile()->getPathname()) === true);
        $this->assertSame(14, $zip->numFiles);
        $firstPng = $zip->getFromIndex(0);
        $this->assertIsString($firstPng);
        $this->assertStringStartsWith("\x89PNG", $firstPng);
        $zip->close();

        $this->assertSame(100, ExportProgress::get($progressKey)['percent'] ?? null);
        ExportProgress::forget($progressKey);
        $this->assertDirectoryDoesNotExist(storage_path('app/export-jobs/'.$job));
    }

    public function test_asset_png_zip_button_uses_the_bulk_loading_flow(): void
    {
        $html = Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->set('selected', [(string) $this->laptop->id])
            ->html();

        $this->assertStringContainsString('data-print-mode="zip"', $html);
        $this->assertStringContainsString('data-progress-url="'.route('export.progress').'"', $html);
        $this->assertStringContainsString('x-on:submit="submitBulkPrint($event)', $html);
        $this->assertStringContainsString('data-print-label="Menyiapkan 1 label PNG', $html);
        $this->assertStringContainsString('Cetak Label (1)', $html);
        $this->assertSame(1, substr_count($html, 'Cetak Label (1)'));
        $this->assertStringContainsString('>PDF</span>', $html);
        $this->assertStringContainsString('ZIP PNG', $html);
        $this->assertStringContainsString('aria-haspopup="menu"', $html);
        $this->assertStringContainsString('data-print-mode="label"', $html);
    }

    public function test_asset_selection_controls_lock_and_show_processing_feedback(): void
    {
        $this->actingAs($this->user)
            ->get('/app/assets')
            ->assertOk()
            ->assertSee('Memproses pilihan…', false)
            ->assertSee('selection-pending', false);

        $html = Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->html();

        $this->assertStringContainsString('wire:model.live="selectPage" wire:loading.attr="disabled"', $html);
        $this->assertStringContainsString('wire:model.live="selected" wire:loading.attr="disabled"', $html);
        $this->assertSame(2, substr_count($html, 'wire:model.live="selectPage" wire:loading.attr="disabled"'));
        $this->assertStringContainsString('Pilih semua di halaman ini', $html);
    }

    public function test_asset_selection_and_select_all_reset_when_filters_change(): void
    {
        $component = Livewire::actingAs($this->user)->test(AssetIndex::class);

        $component->assertSeeHtml('wire:model.live="selectPage"');

        $component->set('selected', [(string) $this->laptop->id])
            ->assertSet('selected', [(string) $this->laptop->id])
            ->assertSet('selectPage', false);

        $component->set('q', 'Laptop')
            ->assertSet('selected', [])
            ->assertSet('selectPage', false);

        $component = Livewire::actingAs($this->user)->test(AssetIndex::class);
        $component->set('selectPage', true)
            ->assertSet('selectPage', true);
        $this->assertEqualsCanonicalizing(
            [(string) $this->laptop->id, (string) $this->printer->id],
            $component->get('selected'),
        );

        $component->set('selected', [(string) $this->laptop->id])
            ->assertSet('selectPage', false);

        $component = Livewire::actingAs($this->user)->test(AssetIndex::class);
        $component->set('selectPage', true)
            ->set('category', (string) $this->laptop->category_id)
            ->assertSet('selected', [])
            ->assertSet('selectPage', false);
    }

    public function test_bulk_asset_profile_pdf_can_be_printed_for_selected_assets(): void
    {
        $response = $this->actingAs($this->user)->get(route('export.asset-profile-bulk', [
            'ids' => $this->laptop->id.','.$this->printer->id,
        ]));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_bulk_asset_profile_pdf_accepts_post_form_payload(): void
    {
        $progressKey = 'test-bulk-'.uniqid();

        $response = $this->actingAs($this->user)->post(route('export.asset-profile-bulk'), [
            'ids' => $this->laptop->id.','.$this->printer->id,
            'progress_key' => $progressKey,
        ]);

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $content = $response->getContent();
        $this->assertStringStartsWith('%PDF', $content);
        $this->assertSame(2, preg_match_all('/\/Type\s*\/Page\b/', $content));
        $this->assertSame(100, ExportProgress::get($progressKey)['percent'] ?? null);

        ExportProgress::forget($progressKey);
    }

    public function test_bulk_asset_profile_job_processes_batches_and_downloads_printable_profiles(): void
    {
        $status = MasterAssetsStatus::findOrFail($this->laptop->status_id);
        $ids = [(string) $this->laptop->id, (string) $this->printer->id];

        for ($index = 1; $index <= 10; $index++) {
            $asset = $this->makeAsset(
                'AST-PROFILE-JOB-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'Aset Profil Job '.$index,
                100000,
                $status,
            );
            $ids[] = (string) $asset->id;
        }

        $progressKey = 'test-profile-job-'.uniqid();

        $start = $this->actingAs($this->user)->post(route('export.asset-profile-bulk.start'), [
            'ids' => implode(',', $ids),
            'progress_key' => $progressKey,
        ]);

        $start->assertOk()->assertJson(['total' => 12]);
        $job = (string) $start->json('job');
        $this->assertMatchesRegularExpression('/^[a-f0-9]{24}$/', $job);

        $first = $this->actingAs($this->user)->post(route('export.asset-profile-bulk.process', ['job' => $job]));
        $first->assertOk()->assertJson(['done' => 10, 'total' => 12, 'completed' => false]);

        $second = $this->actingAs($this->user)->post(route('export.asset-profile-bulk.process', ['job' => $job]));
        $second->assertOk()->assertJson(['done' => 12, 'total' => 12, 'completed' => true]);

        $download = $this->actingAs($this->user)->get(route('export.asset-profile-bulk.download', ['job' => $job]));
        $download->assertOk();
        $this->assertStringContainsString('text/html', (string) $download->headers->get('content-type'));

        $content = $download->streamedContent();
        $this->assertIsString($content);
        $this->assertStringStartsWith('<!DOCTYPE html>', $content);
        $this->assertStringContainsString('profile-print-toolbar', $content);
        $this->assertStringContainsString('window.print()', $content);
        $this->assertStringContainsString('AST-TEST-0001', $content);
        $this->assertStringContainsString('AST-TEST-0002', $content);
        $this->assertStringContainsString('AST-PROFILE-JOB-01', $content);
        $this->assertSame(12, substr_count($content, 'class="profile-print-page"'));

        $this->assertSame(100, ExportProgress::get($progressKey)['percent'] ?? null);
        $this->assertDirectoryDoesNotExist(storage_path('app/export-profile-jobs/'.$job));
        ExportProgress::forget($progressKey);
    }

    public function test_bulk_profile_job_accepts_more_than_200_selected_assets(): void
    {
        $status = MasterAssetsStatus::findOrFail($this->laptop->status_id);
        $ids = [];

        for ($index = 1; $index <= 205; $index++) {
            $asset = $this->makeAsset(
                'AST-PROFILE-BIG-'.str_pad((string) $index, 3, '0', STR_PAD_LEFT),
                'Aset Profil Besar '.$index,
                1000,
                $status,
            );
            $ids[] = (string) $asset->id;
        }

        $progressKey = 'test-profile-big-'.uniqid();
        $start = $this->actingAs($this->user)->post(route('export.asset-profile-bulk.start'), [
            'ids' => implode(',', $ids),
            'progress_key' => $progressKey,
        ]);

        $start->assertOk()->assertJson(['total' => 205]);
        $job = (string) $start->json('job');

        $first = $this->actingAs($this->user)->post(route('export.asset-profile-bulk.process', ['job' => $job]));
        $first->assertOk()->assertJson(['done' => 10, 'total' => 205, 'completed' => false]);

        \Illuminate\Support\Facades\File::deleteDirectory(storage_path('app/export-profile-jobs/'.$job));
        ExportProgress::forget($progressKey);
    }

    public function test_bulk_profile_button_uses_the_chunked_print_flow(): void
    {
        $html = Livewire::actingAs($this->user)
            ->test(AssetIndex::class)
            ->set('selected', [(string) $this->laptop->id])
            ->html();

        $this->assertStringContainsString('data-print-mode="profile"', $html);
        $this->assertStringContainsString('Cetak Profil (1)', $html);
        $this->assertStringContainsString('data-print-label="Menyiapkan profil 1 aset', $html);
    }

    public function test_the_asset_detail_page_renders(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.assets.show', $this->laptop))
            ->assertOk()
            ->assertSee('Laptop Uji')
            ->assertSee('AST-TEST-0001')
            ->assertSee('Mutasi (0)');
    }

    public function test_the_asset_list_shows_accounting_fields(): void
    {
        $this->laptop->update([
            'account_number' => '1.1.01.04',
            'accounting_transaction_date' => '2026-02-01',
            'accounting_proof' => 'Kuitansi No. 123',
        ]);

        $this->actingAs($this->user)
            ->get('/app/assets')
            ->assertOk()
            ->assertSee('No. Akun')
            ->assertSee('Tgl Transaksi')
            ->assertSee('Bukti')
            ->assertSee('1.1.01.04')
            ->assertSee('01/02/2026')
            ->assertSee('Kuitansi No. 123');
    }

    public function test_the_asset_detail_shows_accounting_fields(): void
    {
        $this->laptop->update([
            'account_number' => '1.1.01.04',
            'accounting_transaction_date' => '2026-02-01',
            'accounting_proof' => 'Kuitansi No. 123',
        ]);

        $this->actingAs($this->user)
            ->get(route('app.assets.show', $this->laptop))
            ->assertOk()
            ->assertSee('Informasi Akuntansi')
            ->assertSee('Nomor Akun')
            ->assertSee('1.1.01.04')
            ->assertSee('01 Feb 2026')
            ->assertSee('Kuitansi No. 123');
    }

    public function test_the_asset_profile_pdf_contains_accounting_fields(): void
    {
        $this->laptop->update([
            'account_number' => '1.1.01.04',
            'accounting_transaction_date' => '2026-02-01',
            'accounting_proof' => 'Kuitansi No. 123',
        ]);

        $this->actingAs($this->user)
            ->get(route('export.asset-profile', $this->laptop->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $html = view('exports.asset-profile', [
            'asset' => $this->laptop->fresh(),
            'selectedSections' => ['asset_info'],
            'qrCode' => null,
        ])->render();

        $this->assertStringContainsString('Nomor Akun', $html);
        $this->assertStringContainsString('1.1.01.04', $html);
        $this->assertStringContainsString('Kuitansi No. 123', $html);
    }

    public function test_the_asset_detail_shows_a_missing_record_as_404(): void
    {
        $this->actingAs($this->user)
            ->get('/app/assets/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    private function makeAsset(
        string $number,
        string $name,
        float $price,
        MasterAssetsStatus $status,
        ?MasterAssetsCondition $condition = null,
    ): Asset {
        return Asset::create([
            'assets_number' => $number,
            'name' => $name,
            'category_id' => $this->laptop->category_id,
            'purchase_date' => '2025-03-10',
            'condition_id' => ($condition ?? $this->laptop->conditionAsset)->id,
            'price' => $price,
            'funding_source' => 'RKA 2025',
            'brand' => 'Uji',
            'book_value' => $price / 2,
            'book_value_expiry' => '2030-03-10',
            'status_id' => $status->id,
            'users_id' => $this->user->id,
        ]);
    }

    public function test_asset_pages_show_the_category_code_before_its_name(): void
    {
        $this->actingAs($this->user);

        Livewire::test(AssetIndex::class)
            ->assertSee('3101 — Peralatan');

        Livewire::test(AssetShow::class, ['asset' => $this->laptop])
            ->assertSee('3101 — Peralatan');
    }
}
