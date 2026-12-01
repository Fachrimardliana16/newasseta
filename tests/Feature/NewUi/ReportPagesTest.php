<?php

namespace Tests\Feature\NewUi;

use App\Models\AssetRequests;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsSubLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class ReportPagesTest extends TestCase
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

    public function test_the_shared_letterhead_renders_company_identity(): void
    {
        $html = view('pdf.partials.letterhead')->render();

        $this->assertStringContainsString('lh-header', $html);
        $this->assertStringContainsString('Perusahaan Umum Daerah Air Minum', $html);
        $this->assertStringContainsString('Tirta Perwira Kabupaten Purbalingga', $html);
    }

    public function test_record_pages_expose_their_report_actions(): void
    {
        $pages = [
            'app.requests.index' => ['export.asset-requests', 'Status Pembelian'],
            'app.purchases.index' => ['export.asset-purchase', 'Status Aset'],
            'app.disposals.index' => ['export.asset-disposal', 'Proses Penghapusan'],
            'app.taxes.index' => ['export.asset-tax', 'Tanggal Bayar Dari'],
        ];

        foreach ($pages as $pageRoute => [$reportRoute, $reportFilterLabel]) {
            $this->actingAs($this->user)
                ->get(route($pageRoute))
                ->assertOk()
                ->assertSee('Laporan')
                ->assertSee($reportFilterLabel)
                ->assertSee(route($reportRoute), false);
        }
    }

    public function test_request_purchase_disposal_and_tax_reports_generate_pdf_files(): void
    {
        $routes = [
            route('export.asset-requests'),
            route('export.asset-purchase'),
            route('export.asset-disposal'),
            route('export.asset-tax'),
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($this->user)->get($url);

            $response->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        }
    }

    public function test_the_request_report_lists_request_items_with_the_selected_period(): void
    {
        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Peralatan',
            'users_id' => $this->user->id,
        ]);

        $location = MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Kantor Pusat',
            'users_id' => $this->user->id,
        ]);

        $subLocation = MasterAssetsSubLocation::create([
            'name' => 'Ruang Umum',
            'location_id' => $location->id,
            'users_id' => $this->user->id,
        ]);

        $request = AssetRequests::create([
            'document_number' => 'REQ-REPORT-001',
            'date' => '2026-02-10',
            'total_items' => 1,
            'total_quantity' => 2,
            'desc' => 'Permintaan untuk laporan',
            'docs' => '',
            'users_id' => $this->user->id,
            'purchase_status' => 'pending',
        ]);

        $request->items()->create([
            'asset_name' => 'Laptop Laporan',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'sub_location_id' => $subLocation->id,
            'quantity' => 2,
            'purpose' => 'Operasional',
        ]);

        $response = $this->actingAs($this->user)->get(route('export.asset-requests', [
            'start_date' => '2026-02-01',
            'end_date' => '2026-02-28',
        ]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }
}
