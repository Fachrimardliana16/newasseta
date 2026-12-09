<?php

namespace Tests\Feature\NewUi;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterAssetsTransactionStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class AssetInventoryReportTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    private MasterAssetsCategory $category;

    private MasterAssetsCondition $condition;

    private MasterAssetsStatus $status;

    private MasterAssetsTransactionStatus $outgoing;

    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
        $this->actingAs($this->user);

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

        $this->outgoing = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        $this->employee = Employee::create(['name' => 'Petugas Inventaris']);
    }

    public function test_inventory_report_groups_assets_by_location_and_sub_location(): void
    {
        $firstLocation = $this->makeLocation('Kantor Pusat');
        $firstSubLocation = $this->makeSubLocation($firstLocation, 'Ruang Server');
        $secondLocation = $this->makeLocation('Kantor Cabang');
        $secondSubLocation = $this->makeSubLocation($secondLocation, 'Ruang Arsip');

        $this->makePlacedAsset('AST-INV-001', 'Server Utama', $firstLocation, $firstSubLocation);
        $this->makePlacedAsset('AST-INV-002', 'Lemari Arsip', $secondLocation, $secondSubLocation);

        $this->get(route('app.assets.inventory'))
            ->assertOk()
            ->assertSee('Daftar Inventaris Aset')
            ->assertSee('Kantor Pusat')
            ->assertSee('Ruang Server')
            ->assertSee('Server Utama')
            ->assertSee('Kantor Cabang')
            ->assertSee('Ruang Arsip')
            ->assertSee('Lemari Arsip')
            ->assertSee('2 unit');
    }

    public function test_inventory_report_can_be_filtered_by_location(): void
    {
        $firstLocation = $this->makeLocation('Lokasi Filter A');
        $firstSubLocation = $this->makeSubLocation($firstLocation, 'Sub Filter A');
        $secondLocation = $this->makeLocation('Lokasi Filter B');
        $secondSubLocation = $this->makeSubLocation($secondLocation, 'Sub Filter B');

        $this->makePlacedAsset('AST-INV-101', 'Aset Filter A', $firstLocation, $firstSubLocation);
        $this->makePlacedAsset('AST-INV-102', 'Aset Filter B', $secondLocation, $secondSubLocation);

        $this->get(route('app.assets.inventory', ['location' => $firstLocation->id]))
            ->assertOk()
            ->assertSee('Aset Filter A')
            ->assertDontSee('Aset Filter B');
    }

    public function test_inventory_report_can_be_filtered_by_sub_location(): void
    {
        $location = $this->makeLocation('Lokasi Sub Filter');
        $firstSubLocation = $this->makeSubLocation($location, 'Sub Pertama');
        $secondSubLocation = $this->makeSubLocation($location, 'Sub Kedua');

        $this->makePlacedAsset('AST-INV-301', 'Aset Sub Pertama', $location, $firstSubLocation);
        $this->makePlacedAsset('AST-INV-302', 'Aset Sub Kedua', $location, $secondSubLocation);

        $this->get(route('app.assets.inventory', [
            'location' => $location->id,
            'sub_location' => $firstSubLocation->id,
        ]))
            ->assertOk()
            ->assertSee('Aset Sub Pertama')
            ->assertDontSee('Aset Sub Kedua');
    }

    public function test_inventory_report_shows_accounting_fields(): void
    {
        $location = $this->makeLocation('Lokasi Akuntansi');
        $subLocation = $this->makeSubLocation($location, 'Sub Akuntansi');
        $this->makePlacedAsset('AST-INV-ACC', 'Aset Akuntansi', $location, $subLocation, [
            'account_number' => '1.1.01.04',
            'accounting_transaction_date' => '2026-02-01',
            'accounting_proof' => 'Kuitansi No. 123',
        ]);

        $this->get(route('app.assets.inventory'))
            ->assertOk()
            ->assertSee('No. Akun')
            ->assertSee('Tgl Transaksi')
            ->assertSee('1.1.01.04')
            ->assertSee('01/02/2026')
            ->assertSee('Kuitansi No. 123');
    }

    public function test_inventory_report_can_be_downloaded_as_verified_a4_pdf(): void
    {
        $location = $this->makeLocation('Lokasi Unduh PDF');
        $subLocation = $this->makeSubLocation($location, 'Sub Unduh PDF');
        $this->makePlacedAsset('AST-INV-202', 'Aset Unduh PDF', $location, $subLocation);

        $response = $this->get(route('app.assets.inventory', ['download' => 'pdf']));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $disposition = (string) $response->headers->get('Content-Disposition');

        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString('inventaris-aset-', $disposition);
        $this->assertStringContainsString('.pdf', $disposition);

        $this->assertStringContainsString('595.28', (string) $response->getContent());
        $this->assertStringContainsString('841.89', (string) $response->getContent());
    }

    public function test_inventory_report_can_be_downloaded_as_word_document(): void
    {
        $location = $this->makeLocation('Lokasi Unduh');
        $subLocation = $this->makeSubLocation($location, 'Sub Unduh');
        $this->makePlacedAsset('AST-INV-201', 'Aset Unduh Word', $location, $subLocation, [
            'account_number' => '1.1.01.04',
            'accounting_transaction_date' => '2026-02-01',
            'accounting_proof' => 'Kuitansi No. 123',
        ]);

        $response = $this->get(route('app.assets.inventory', ['download' => 1]));

        $response->assertOk()
            ->assertHeader(
                'Content-Type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            );

        $disposition = (string) $response->headers->get('Content-Disposition');

        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString('inventaris-aset-', $disposition);
        $this->assertStringContainsString('.docx', $disposition);

        $file = $response->baseResponse->getFile();
        $this->assertNotNull($file);
        $this->assertFileExists($file->getPathname());

        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($file->getPathname()) === true);
        $this->assertNotFalse($zip->getFromName('[Content_Types].xml'));

        $document = $zip->getFromName('word/document.xml');
        $this->assertIsString($document);
        $this->assertNotFalse(simplexml_load_string($document));
        $this->assertStringContainsString('Aset Unduh Word', $document);
        $this->assertStringContainsString('Lokasi Unduh', $document);
        $this->assertStringContainsString('Sub Unduh', $document);
        $this->assertStringContainsString('No. Akun', $document);
        $this->assertStringContainsString('1.1.01.04', $document);
        $this->assertStringContainsString('Kuitansi No. 123', $document);

        preg_match_all('/<w:gridCol w:w="(\d+)"\/>/', $document, $gridColumns);
        $this->assertCount(13, $gridColumns[1]);
        $this->assertSame(14900, array_sum(array_map('intval', $gridColumns[1])));

        $zip->close();
    }

    private function makeLocation(string $name): MasterAssetsLocation
    {
        return MasterAssetsLocation::create([
            'kode' => 'LOC-'.mb_strtoupper(mb_substr(md5($name), 0, 6)),
            'name' => $name,
            'users_id' => $this->user->id,
        ]);
    }

    private function makeSubLocation(MasterAssetsLocation $location, string $name): MasterAssetsSubLocation
    {
        return MasterAssetsSubLocation::create([
            'name' => $name,
            'location_id' => $location->id,
            'users_id' => $this->user->id,
        ]);
    }

    private function makePlacedAsset(
        string $number,
        string $name,
        MasterAssetsLocation $location,
        MasterAssetsSubLocation $subLocation,
        array $overrides = [],
    ): Asset {
        $asset = Asset::create(array_merge([
            'assets_number' => $number,
            'name' => $name,
            'category_id' => $this->category->id,
            'purchase_date' => '2026-01-10',
            'condition_id' => $this->condition->id,
            'price' => 5000000,
            'funding_source' => 'RKA 2026',
            'brand' => 'Merk Uji',
            'book_value' => 4000000,
            'book_value_expiry' => '2031-01-10',
            'status_id' => $this->status->id,
            'transaction_status_id' => $this->outgoing->id,
            'users_id' => $this->user->id,
        ], $overrides));

        AssetMutation::create([
            'mutations_number' => 'MUT-INV-'.$number,
            'mutation_date' => '2026-01-10',
            'assets_id' => $asset->id,
            'assets_number' => $asset->assets_number,
            'name' => $asset->name,
            'condition_id' => $this->condition->id,
            'employees_id' => $this->employee->id,
            'location_id' => $location->id,
            'sub_location_id' => $subLocation->id,
            'transaction_status_id' => $this->outgoing->id,
            'users_id' => $this->user->id,
        ]);

        return $asset;
    }
}
