<?php

namespace Tests\Feature\Cash;

use App\Models\FuelType;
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
