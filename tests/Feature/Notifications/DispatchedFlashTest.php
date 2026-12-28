<?php

namespace Tests\Feature\Notifications;

use App\Livewire\Assets\AssetIndex;
use App\Livewire\Records\AssetMonitoringsIndex;
use App\Livewire\Records\AssetMutationsIndex;
use App\Livewire\Records\AssetRequestsIndex;
use App\Models\Asset;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Models\AssetRequests;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterAssetsTransactionStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class DispatchedFlashTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    private MasterAssetsCategory $category;

    private MasterAssetsCondition $condition;

    private MasterAssetsStatus $status;

    private Asset $asset;

    private MasterAssetsLocation $location;

    private MasterAssetsSubLocation $subLocation;

    private MasterAssetsTransactionStatus $transactionStatus;

    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
        $this->actingAs($this->user);

        $this->category = MasterAssetsCategory::create([
            'kode' => '3107',
            'name' => 'Peralatan',
            'users_id' => $this->user->id,
        ]);
        $this->condition = MasterAssetsCondition::create([
            'name' => 'Baik',
            'users_id' => $this->user->id,
            'requires_attention' => false,
        ]);
        $this->status = MasterAssetsStatus::create([
            'name' => 'Aktif',
            'users_id' => $this->user->id,
            'is_active' => true,
        ]);

        $this->asset = Asset::create([
            'assets_number' => 'AST-DEL-0001',
            'name' => 'Aset Hapus',
            'category_id' => $this->category->id,
            'purchase_date' => '2025-01-10',
            'condition_id' => $this->condition->id,
            'price' => 1000000,
            'funding_source' => 'RKA 2025',
            'brand' => 'Uji',
            'book_value' => '500000',
            'book_value_expiry' => '2030-01-10',
            'status_id' => $this->status->id,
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
        $this->transactionStatus = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->user->id,
        ]);
        $this->employee = Employee::create(['name' => 'Petugas Uji']);
    }

    public function test_asset_index_dispatches_a_notification_after_deleting_an_asset(): void
    {
        Livewire::test(AssetIndex::class)
            ->call('requestDelete', $this->asset->id)
            ->set('deletePassword', 'password')
            ->call('confirmDelete')
            ->assertDispatched('app-notification', type: 'success', message: 'Aset AST-DEL-0001 berhasil dihapus.');
    }

    public function test_record_index_dispatches_a_notification_after_deleting_a_record(): void
    {
        $monitoring = AssetMonitoring::create([
            'monitoring_date' => '2026-01-01',
            'assets_id' => $this->asset->id,
            'name' => $this->asset->name,
            'assets_number' => $this->asset->assets_number,
            'old_condition_id' => $this->condition->id,
            'new_condition_id' => $this->condition->id,
            'users_id' => $this->user->id,
        ]);

        $this->confirmSensitivePassword();

        Livewire::test(AssetMonitoringsIndex::class)
            ->call('delete', $monitoring->id)
            ->assertDispatched('app-notification', type: 'success', message: 'Data berhasil dihapus.');
    }

    public function test_request_index_dispatches_a_notification_after_deleting_a_request(): void
    {
        $request = AssetRequests::create([
            'document_number' => 'REQ-FLASH-001',
            'date' => '2026-02-01',
            'total_items' => 1,
            'total_quantity' => 1,
            'desc' => 'Permintaan untuk pengujian notifikasi',
            'docs' => '',
            'users_id' => $this->user->id,
            'purchase_status' => 'pending',
        ]);

        Livewire::test(AssetRequestsIndex::class)
            ->call('requestDelete', $request->id)
            ->set('deletePassword', 'password')
            ->call('confirmDelete')
            ->assertDispatched('app-notification', type: 'success', message: 'Permintaan REQ-FLASH-001 berhasil dihapus.');
    }

    public function test_mutation_index_dispatches_a_notification_after_deleting_a_mutation(): void
    {
        $mutation = AssetMutation::create([
            'mutations_number' => 'MUT-FLASH-1',
            'mutation_date' => '2026-01-01',
            'assets_id' => $this->asset->id,
            'assets_number' => $this->asset->assets_number,
            'name' => $this->asset->name,
            'condition_id' => $this->condition->id,
            'employees_id' => $this->employee->id,
            'location_id' => $this->location->id,
            'sub_location_id' => $this->subLocation->id,
            'transaction_status_id' => $this->transactionStatus->id,
            'users_id' => $this->user->id,
        ]);

        $this->confirmSensitivePassword();

        Livewire::test(AssetMutationsIndex::class)
            ->call('delete', $mutation->id)
            ->assertDispatched('app-notification', type: 'success', message: 'Mutasi berhasil dihapus dan status aset disesuaikan.');
    }
}
