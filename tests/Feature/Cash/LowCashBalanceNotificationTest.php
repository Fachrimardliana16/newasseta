<?php

namespace Tests\Feature\Cash;

use App\Models\Fuel;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\PettyCashCategory;
use App\Models\User;
use App\Services\Fuel\FuelLedgerService;
use App\Services\Fuel\PettyCashLedgerService;
use App\Settings\GeneralSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GrantsFuelPermissions;
use Tests\Concerns\GrantsPettyCashPermissions;
use Tests\TestCase;

class LowCashBalanceNotificationTest extends TestCase
{
    use GrantsFuelPermissions, GrantsPettyCashPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->grantPettyCashPermissions($this->user);
        $this->grantFuelPermissions($this->user);
    }

    public function test_a_low_petty_cash_balance_notifies_permitted_users_once_per_day(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 1_000_000;
        $settings->fuel_low_balance_threshold = 0;
        $settings->save();

        $this->artisan('cash:check-low-balance')->assertSuccessful();

        $notification = $this->user->notifications()->firstOrFail();
        $this->assertSame('low_cash_balance', $notification->data['type']);
        $this->assertSame('petty_cash', $notification->data['cash_type']);
        $this->assertSame('petty_cash', $notification->data['dedupe_key']);

        $this->artisan('cash:check-low-balance')->assertSuccessful();

        $this->assertSame(1, $this->user->notifications()->count());
    }

    public function test_each_low_fuel_type_creates_its_own_notification(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 0;
        $settings->fuel_low_balance_threshold = 500_000;
        $settings->save();

        $fuelType = FuelType::query()->create([
            'name' => 'Solar Uji',
            'max_deposit' => 7_000_000,
            'is_active' => true,
        ]);

        FuelLedgerService::createDeposit([
            'fuel_type_id' => $fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 250_000,
        ], $this->user);

        $this->artisan('cash:check-low-balance')->assertSuccessful();

        $notification = $this->user->notifications()->firstOrFail();
        $this->assertSame('fuel', $notification->data['cash_type']);
        $this->assertSame('fuel:'.$fuelType->getKey(), $notification->data['dedupe_key']);
        $this->assertStringContainsString('Solar Uji', $notification->data['message']);
    }

    public function test_a_new_expense_below_the_threshold_notifies_immediately(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 1_000_000;
        $settings->fuel_low_balance_threshold = 0;
        $settings->save();

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 2_000_000,
        ], $this->user);

        $category = PettyCashCategory::query()->create([
            'name' => 'Operasional',
            'is_active' => true,
        ]);

        PettyCashLedgerService::createExpense([
            'date' => now()->toDateString(),
            'category_id' => $category->getKey(),
            'amount' => 1_500_000,
            'recipient' => 'Petugas Uji',
            'description' => 'Pengeluaran besar untuk pengujian notifikasi.',
        ], $this->user);

        $notification = $this->user->notifications()->firstOrFail();
        $this->assertSame('low_cash_balance', $notification->data['type']);
        $this->assertSame('petty_cash', $notification->data['cash_type']);
    }

    public function test_a_depleted_balance_is_reported_as_habis(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 1_000_000;
        $settings->fuel_low_balance_threshold = 0;
        $settings->save();

        $this->artisan('cash:check-low-balance')->assertSuccessful();

        $notification = $this->user->notifications()->firstOrFail();
        $this->assertSame('habis', $notification->data['state']);
        $this->assertStringContainsString('habis', $notification->data['message']);
    }

    public function test_a_balance_moving_from_menipis_to_habis_sends_a_new_notification(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 1_000_000;
        $settings->fuel_low_balance_threshold = 0;
        $settings->save();

        $category = PettyCashCategory::query()->create([
            'name' => 'Operasional',
            'is_active' => true,
        ]);

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 2_000_000,
        ], $this->user);

        PettyCashLedgerService::createExpense([
            'date' => now()->toDateString(),
            'category_id' => $category->getKey(),
            'amount' => 1_500_000,
            'recipient' => 'Petugas Uji',
            'description' => 'Pengeluaran pertama.',
        ], $this->user);

        PettyCashLedgerService::createExpense([
            'date' => now()->toDateString(),
            'category_id' => $category->getKey(),
            'amount' => 500_000,
            'recipient' => 'Petugas Uji',
            'description' => 'Pengeluaran hingga saldo habis.',
        ], $this->user);

        $states = $this->user->notifications()->get()->pluck('data.state')->all();

        $this->assertCount(2, $states);
        $this->assertEqualsCanonicalizing(['menipis', 'habis'], $states);
    }

    public function test_a_new_fuel_transaction_below_the_threshold_notifies_immediately(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 0;
        $settings->fuel_low_balance_threshold = 1_000_000;
        $settings->save();

        $fuelType = FuelType::query()->create([
            'name' => 'Premium Uji',
            'max_deposit' => 7_000_000,
            'is_active' => true,
        ]);
        $fuel = Fuel::query()->create([
            'fuel_type_id' => $fuelType->getKey(),
            'name' => 'Pertalite Uji',
            'price' => 10_000,
            'unit' => 'Liter',
            'is_active' => true,
        ]);
        $vehicleType = FuelVehicleType::query()->create([
            'name' => 'Roda Empat Uji',
            'is_active' => true,
        ]);
        $vehicle = FuelVehicle::query()->create([
            'license_plate' => 'B 1234 TEST',
            'owner' => 'Unit Uji',
            'vehicle_type_id' => $vehicleType->getKey(),
            'fuel_type_id' => $fuelType->getKey(),
            'ownership_type' => 'Inventaris',
            'is_active' => true,
        ]);

        FuelLedgerService::createDeposit([
            'fuel_type_id' => $fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 2_000_000,
        ], $this->user);

        FuelLedgerService::createTransaction([
            'fuel_type_id' => $fuelType->getKey(),
            'fuel_id' => $fuel->getKey(),
            'fuel_vehicle_id' => $vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => 1_500_000,
            'usage_description' => 'Perjalanan besar untuk pengujian notifikasi saldo BBM.',
        ], $this->user);

        $notification = $this->user->notifications()->firstOrFail();
        $this->assertSame('low_cash_balance', $notification->data['type']);
        $this->assertSame('fuel', $notification->data['cash_type']);
    }

    public function test_balances_above_the_threshold_do_not_notify(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_low_balance_threshold = 1_000_000;
        $settings->fuel_low_balance_threshold = 500_000;
        $settings->save();

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 2_000_000,
        ], $this->user);

        $fuelType = FuelType::query()->create([
            'name' => 'Premium Uji',
            'max_deposit' => 7_000_000,
            'is_active' => true,
        ]);

        FuelLedgerService::createDeposit([
            'fuel_type_id' => $fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 2_000_000,
        ], $this->user);

        $this->artisan('cash:check-low-balance')->assertSuccessful();

        $this->assertSame(0, $this->user->notifications()->count());
    }
}
