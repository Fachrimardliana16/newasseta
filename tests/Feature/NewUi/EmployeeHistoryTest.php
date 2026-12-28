<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Admin\EmployeesIndex;
use App\Livewire\Employees\EmployeeDirectory;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Models\Employee;
use App\Models\Fuel;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterAssetsTransactionStatus;
use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EmployeeHistoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Employee $employee;

    private User $employeeUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->admin = User::factory()->create();

        foreach (['view_any_employee', 'view_asset', 'view_petty_cash::expense', 'view_fuel::balance', 'view_fuel::transaction'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $this->admin->givePermissionTo([
            'view_any_employee',
            'view_asset',
            'view_petty_cash::expense',
            'view_fuel::balance',
            'view_fuel::transaction',
        ]);

        $this->employeeUser = User::factory()->create(['username' => 'pegawai-riwayat']);
        $this->employee = Employee::create([
            'nippam' => 'EMP-HIST-01',
            'name' => 'Pegawai Riwayat',
            'work_location_type' => 'pusat',
            'users_id' => $this->employeeUser->id,
        ]);
    }

    public function test_app_employee_menu_and_page_are_read_only(): void
    {
        foreach (['create_employee', 'update_employee', 'delete_employee'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $this->admin->givePermissionTo(['create_employee', 'update_employee', 'delete_employee']);

        $this->actingAs($this->admin)
            ->get('/app')
            ->assertOk()
            ->assertSee('Kepegawaian')
            ->assertSee(route('app.employees.index'), false);

        $this->actingAs($this->admin)
            ->get(route('app.employees.index'))
            ->assertOk()
            ->assertSee('Data Pegawai')
            ->assertSee($this->employee->name)
            ->assertDontSee('Manajemen Pegawai')
            ->assertDontSee(route('app.admin.employees.create'), false)
            ->assertDontSee(route('app.admin.employees.edit', $this->employee), false)
            ->assertDontSee('Hapus terpilih');

        Livewire::actingAs($this->admin)
            ->test(EmployeeDirectory::class)
            ->assertSet('readOnly', true)
            ->call('openView', $this->employee->id)
            ->assertSee('Histori Pegawai')
            ->assertSee($this->employee->name);

        $plainUser = User::factory()->create();
        $this->actingAs($plainUser)
            ->get(route('app.employees.index'))
            ->assertForbidden();
    }

    public function test_employee_detail_shows_asset_atk_petty_cash_and_fuel_history(): void
    {
        $category = MasterAssetsCategory::create([
            'kode' => 'HIST',
            'name' => 'Peralatan Riwayat',
            'users_id' => $this->admin->id,
        ]);
        $condition = MasterAssetsCondition::create([
            'name' => 'Baik Riwayat',
            'users_id' => $this->admin->id,
            'requires_attention' => false,
        ]);
        $status = MasterAssetsStatus::create([
            'name' => 'Aktif Riwayat',
            'users_id' => $this->admin->id,
            'is_active' => true,
        ]);
        $outStatus = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Keluar',
            'users_id' => $this->admin->id,
        ]);
        $inStatus = MasterAssetsTransactionStatus::create([
            'name' => 'Transaksi Masuk',
            'users_id' => $this->admin->id,
        ]);
        $location = MasterAssetsLocation::create([
            'kode' => 'HIST',
            'name' => 'Lokasi Riwayat',
            'users_id' => $this->admin->id,
        ]);
        $subLocation = MasterAssetsSubLocation::create([
            'name' => 'Sub Riwayat',
            'location_id' => $location->id,
            'users_id' => $this->admin->id,
        ]);

        foreach ([['AST-HIST-0001', 'Laptop Riwayat', $outStatus], ['AST-HIST-0002', 'Aset Dikembalikan', $inStatus]] as [$number, $name, $transactionStatus]) {
            $asset = Asset::create([
                'assets_number' => $number,
                'name' => $name,
                'category_id' => $category->id,
                'purchase_date' => '2025-01-10',
                'condition_id' => $condition->id,
                'price' => 1000000,
                'funding_source' => 'RKA 2025',
                'brand' => 'Uji',
                'book_value' => '500000',
                'book_value_expiry' => '2030-01-10',
                'status_id' => $status->id,
                'users_id' => $this->admin->id,
            ]);

            AssetMutation::create([
                'mutations_number' => 'MUT-HIST-'.$asset->assets_number,
                'mutation_date' => '2026-12-20',
                'assets_id' => $asset->id,
                'assets_number' => $asset->assets_number,
                'name' => $asset->name,
                'condition_id' => $condition->id,
                'employees_id' => $this->employee->id,
                'location_id' => $location->id,
                'sub_location_id' => $subLocation->id,
                'transaction_status_id' => $transactionStatus->id,
                'users_id' => $this->admin->id,
            ]);
        }

        $item = AtkItem::create([
            'name' => 'Pulpen Riwayat',
            'barcode' => 'ATK-HIST-01',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 3000,
            'users_id' => $this->admin->id,
        ]);
        $internalItem = AtkItem::create([
            'name' => 'Map Internal Riwayat',
            'barcode' => 'ATK-HIST-02',
            'unit' => 'pcs',
            'stock' => 5,
            'min_stock' => 1,
            'price' => 2000,
            'users_id' => $this->admin->id,
        ]);
        $inboundItem = AtkItem::create([
            'name' => 'Stok Masuk Riwayat',
            'barcode' => 'ATK-HIST-03',
            'unit' => 'pcs',
            'stock' => 5,
            'min_stock' => 1,
            'price' => 2000,
            'users_id' => $this->admin->id,
        ]);

        AtkStockMovement::create([
            'atk_item_id' => $item->id,
            'type' => 'out',
            'source' => AtkStockMovement::SOURCE_APP,
            'quantity' => 3,
            'recipient_name' => $this->employee->name,
            'employee_id' => $this->employee->id,
            'purpose' => 'Rapat koordinasi',
            'movement_date' => '2026-12-20',
            'notes' => 'Catatan ATK riwayat',
            'users_id' => $this->admin->id,
        ]);
        AtkStockMovement::create([
            'atk_item_id' => $internalItem->id,
            'type' => 'out',
            'source' => AtkStockMovement::SOURCE_INTERNAL_FORM,
            'quantity' => 1,
            'recipient_name' => 'pegawai riwayat',
            'movement_date' => '2026-12-19',
            'users_id' => $this->admin->id,
        ]);
        AtkStockMovement::create([
            'atk_item_id' => $inboundItem->id,
            'type' => 'in',
            'source' => AtkStockMovement::SOURCE_APP,
            'quantity' => 4,
            'recipient_name' => $this->employee->name,
            'employee_id' => $this->employee->id,
            'movement_date' => '2026-12-18',
            'users_id' => $this->admin->id,
        ]);

        $pettyCategory = PettyCashCategory::create([
            'name' => 'Transport Riwayat',
            'is_active' => true,
        ]);
        PettyCashExpense::create([
            'expense_number' => 'PC-HIST-001',
            'date' => '2026-12-21',
            'status' => PettyCashExpense::STATUS_BON,
            'category_id' => $pettyCategory->id,
            'amount' => 50000,
            'recipient' => 'pegawai riwayat',
            'description' => 'Perjalanan dinas riwayat',
            'user_id' => $this->admin->id,
        ]);
        PettyCashExpense::create([
            'expense_number' => 'PC-HIST-002',
            'date' => '2026-12-21',
            'status' => PettyCashExpense::STATUS_BON,
            'category_id' => $pettyCategory->id,
            'amount' => 25000,
            'recipient' => 'Orang Lain',
            'description' => 'Pengeluaran orang lain',
            'user_id' => $this->admin->id,
        ]);

        $fuelType = FuelType::create([
            'name' => 'Pertalite Riwayat',
            'max_deposit' => 1000000,
            'is_active' => true,
        ]);
        $fuel = Fuel::create([
            'fuel_type_id' => $fuelType->id,
            'name' => 'Pertalite Riwayat',
            'price' => 10000,
            'unit' => 'liter',
            'is_active' => true,
        ]);
        $vehicleType = FuelVehicleType::create([
            'name' => 'Mobil Riwayat',
            'is_active' => true,
        ]);
        $vehicle = FuelVehicle::create([
            'license_plate' => 'R 1234 HI',
            'owner' => 'Pegawai Riwayat',
            'vehicle_type_id' => $vehicleType->id,
            'fuel_type_id' => $fuelType->id,
            'ownership_type' => 'Inventaris',
            'is_active' => true,
        ]);
        $balance = FuelBalance::create([
            'user_id' => $this->employeeUser->id,
            'fuel_type_id' => $fuelType->id,
            'date' => '2026-12-22',
            'deposit_amount' => 200000,
            'remaining_balance' => 150000,
        ]);
        FuelTransaction::create([
            'user_id' => $this->employeeUser->id,
            'transaction_number' => 'FUEL-HIST-001',
            'fuel_vehicle_id' => $vehicle->id,
            'fuel_vehicle_type_id' => $vehicleType->id,
            'license_plate' => $vehicle->license_plate,
            'owner' => $vehicle->owner,
            'usage_date' => '2026-12-23',
            'status' => FuelTransaction::STATUS_BON,
            'fuel_id' => $fuel->id,
            'fuel_type_id' => $fuelType->id,
            'amount' => 50000,
            'volume' => 5,
            'usage_description' => 'Perjalanan rapat riwayat',
            'balance_id' => $balance->id,
        ]);

        $otherUser = User::factory()->create();
        $otherBalance = FuelBalance::create([
            'user_id' => $otherUser->id,
            'fuel_type_id' => $fuelType->id,
            'date' => '2026-12-22',
            'deposit_amount' => 777000,
            'remaining_balance' => 777000,
        ]);
        FuelTransaction::create([
            'user_id' => $otherUser->id,
            'transaction_number' => 'FUEL-HIST-OTHER',
            'fuel_vehicle_id' => $vehicle->id,
            'fuel_vehicle_type_id' => $vehicleType->id,
            'license_plate' => $vehicle->license_plate,
            'owner' => 'Orang Lain',
            'usage_date' => '2026-12-23',
            'status' => FuelTransaction::STATUS_BON,
            'fuel_id' => $fuel->id,
            'fuel_type_id' => $fuelType->id,
            'amount' => 10000,
            'volume' => 1,
            'usage_description' => 'Transaksi orang lain',
            'balance_id' => $otherBalance->id,
        ]);

        $component = Livewire::actingAs($this->admin)
            ->test(EmployeesIndex::class)
            ->call('openView', $this->employee->id);

        $component
            ->assertSee('Histori Pegawai')
            ->assertSee('Kepunyaan Aset')
            ->assertSee('Pengambilan ATK')
            ->assertSee('Kas Kecil')
            ->assertSee('Permintaan BBM')
            ->assertSee('Permintaan Bahan Bakar')
            ->assertSee('AST-HIST-0001')
            ->assertSee('Lokasi Riwayat')
            ->assertSee('Pulpen Riwayat')
            ->assertSee('Map Internal Riwayat')
            ->assertSee('PC-HIST-001')
            ->assertSee('Perjalanan dinas riwayat')
            ->assertSee('FUEL-HIST-001')
            ->assertSee('Perjalanan rapat riwayat')
            ->assertSee('Surat Pengajuan')
            ->assertDontSee('AST-HIST-0002')
            ->assertDontSee('Stok Masuk Riwayat')
            ->assertDontSee('PC-HIST-002')
            ->assertDontSee('FUEL-HIST-OTHER');
    }
}
