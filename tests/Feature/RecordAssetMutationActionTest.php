<?php

namespace Tests\Feature;

use App\Actions\RecordAssetMutationAction;
use App\Data\RecordAssetMutationData;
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
use Tests\TestCase;

class RecordAssetMutationActionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Asset $asset;

    private Employee $employee;

    private MasterAssetsLocation $location;

    private MasterAssetsSubLocation $subLocation;

    private MasterAssetsTransactionStatus $keluar;

    private MasterAssetsTransactionStatus $masuk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Kategori Uji',
            'users_id' => $this->user->id,
        ]);

        $this->location = MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Lokasi Uji',
            'users_id' => $this->user->id,
        ]);

        $this->subLocation = MasterAssetsSubLocation::create([
            'name' => 'Sub Lokasi Uji',
            'location_id' => $this->location->id,
            'users_id' => $this->user->id,
        ]);

        $condition = MasterAssetsCondition::create([
            'name' => 'Baik',
            'users_id' => $this->user->id,
        ]);

        $status = MasterAssetsStatus::create([
            'name' => 'Active',
            'users_id' => $this->user->id,
        ]);

        $this->employee = Employee::create([
            'name' => 'Pegawai Uji',
            'users_id' => $this->user->id,
        ]);

        $this->keluar = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);

        $this->masuk = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Masuk',
            'users_id' => $this->user->id,
        ]);

        $this->asset = Asset::create([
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
    }

    public function test_it_records_an_outgoing_mutation_and_updates_the_asset_status(): void
    {
        $this->assertFalse(RecordAssetMutationAction::isCurrentlyOut($this->asset));
        $this->assertSame(
            $this->keluar->id,
            RecordAssetMutationAction::resolveTransactionStatusId(false),
        );

        $mutation = RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: $this->asset->id,
            mutationsNumber: 'MUT-TEST-0001',
            mutationDate: '2026-11-26',
            transactionStatusId: $this->keluar->id,
            employeesId: $this->employee->id,
            locationId: $this->location->id,
            subLocationId: $this->subLocation->id,
            desc: 'Serah terima uji',
            userId: $this->user->id,
        ));

        $this->assertSame($this->asset->id, $mutation->assets_id);
        $this->assertSame('AST-TEST-0001', $mutation->assets_number);
        $this->assertSame('Laptop Uji', $mutation->name);
        $this->assertSame($this->asset->condition_id, $mutation->condition_id);
        $this->assertSame($this->keluar->id, $mutation->transaction_status_id);
        $this->assertSame($this->user->id, $mutation->users_id);
        $this->assertSame('Serah terima uji', $mutation->desc);

        $this->assertSame(
            $this->keluar->id,
            $this->asset->fresh()->transaction_status_id,
        );

        $this->assertTrue(RecordAssetMutationAction::isCurrentlyOut($this->asset));
        $this->assertSame(
            $this->masuk->id,
            RecordAssetMutationAction::resolveTransactionStatusId(true),
        );
    }

    public function test_it_records_an_incoming_mutation_after_an_outgoing_one(): void
    {
        RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: $this->asset->id,
            mutationsNumber: 'MUT-TEST-0001',
            mutationDate: '2026-11-20',
            transactionStatusId: $this->keluar->id,
            employeesId: $this->employee->id,
            locationId: $this->location->id,
            subLocationId: $this->subLocation->id,
            userId: $this->user->id,
        ));

        $this->assertTrue(RecordAssetMutationAction::isCurrentlyOut($this->asset));

        $mutation = RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: $this->asset->id,
            mutationsNumber: 'MUT-TEST-0002',
            mutationDate: '2026-11-26',
            transactionStatusId: $this->masuk->id,
            employeesId: $this->employee->id,
            locationId: $this->location->id,
            subLocationId: $this->subLocation->id,
            userId: $this->user->id,
        ));

        $this->assertSame($this->masuk->id, $mutation->transaction_status_id);
        $this->assertSame(
            $this->masuk->id,
            $this->asset->fresh()->transaction_status_id,
        );
        $this->assertFalse(RecordAssetMutationAction::isCurrentlyOut($this->asset));
        $this->assertSame(2, AssetMutation::count());
    }

    public function test_it_uses_the_explicit_condition_when_provided(): void
    {
        $otherCondition = MasterAssetsCondition::create([
            'name' => 'Perlu Perbaikan',
            'users_id' => $this->user->id,
        ]);

        $mutation = RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: $this->asset->id,
            mutationsNumber: 'MUT-TEST-0003',
            mutationDate: '2026-11-26',
            transactionStatusId: $this->keluar->id,
            employeesId: $this->employee->id,
            locationId: $this->location->id,
            subLocationId: $this->subLocation->id,
            conditionId: $otherCondition->id,
            userId: $this->user->id,
        ));

        $this->assertSame($otherCondition->id, $mutation->condition_id);
    }
}
