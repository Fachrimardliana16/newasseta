<?php

namespace Tests\Feature;

use App\Actions\RecordAssetMaintenanceAction;
use App\Data\RecordAssetMaintenanceData;
use App\Models\Asset;
use App\Models\AssetMaintenance;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordAssetMaintenanceActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_records_a_maintenance_entry(): void
    {
        $user = User::factory()->create();

        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Kategori Uji',
            'users_id' => $user->id,
        ]);

        MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Lokasi Uji',
            'users_id' => $user->id,
        ]);

        $condition = MasterAssetsCondition::create([
            'name' => 'Baik',
            'users_id' => $user->id,
        ]);

        $status = MasterAssetsStatus::create([
            'name' => 'Active',
            'users_id' => $user->id,
        ]);

        $asset = Asset::create([
            'assets_number' => 'AST-TEST-0003',
            'name' => 'AC Uji',
            'category_id' => $category->id,
            'purchase_date' => '2024-01-10',
            'condition_id' => $condition->id,
            'price' => 5000000,
            'funding_source' => 'RKA 2024',
            'brand' => 'Daikin',
            'book_value' => '2500000',
            'book_value_expiry' => '2029-01-10',
            'status_id' => $status->id,
            'users_id' => $user->id,
        ]);

        $maintenance = RecordAssetMaintenanceAction::run(new RecordAssetMaintenanceData(
            assetId: $asset->id,
            maintenanceDate: '2026-11-26',
            serviceType: 'Perbaikan Ringan',
            locationService: 'Bengkel Uji',
            serviceCost: 350000,
            desc: 'Bersihkan filter',
            invoiceFile: 'maintenance/invoice.pdf',
            userId: $user->id,
        ));

        $this->assertSame($asset->id, $maintenance->assets_id);
        $this->assertSame('2026-11-26', (string) $maintenance->maintenance_date);
        $this->assertSame('Perbaikan Ringan', $maintenance->service_type);
        $this->assertSame('Bengkel Uji', $maintenance->location_service);
        $this->assertSame(350000.0, (float) $maintenance->service_cost);
        $this->assertSame('Bersihkan filter', $maintenance->desc);
        $this->assertSame('maintenance/invoice.pdf', $maintenance->invoice_file);
        $this->assertSame($user->id, $maintenance->users_id);
        $this->assertSame(1, AssetMaintenance::count());
    }
}
