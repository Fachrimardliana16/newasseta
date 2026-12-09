<?php

namespace Tests\Feature\Fuel;

use App\Models\Fuel;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\User;
use App\Services\Fuel\FuelLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuelAgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_fuel_deposits_and_transactions_do_not_create_agendas(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $fuelType = FuelType::query()->create([
            'name' => 'Premium Uji',
            'max_deposit' => 1_000_000,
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
            'deposit_amount' => 500_000,
        ], $user);

        FuelLedgerService::createTransaction([
            'fuel_type_id' => $fuelType->getKey(),
            'fuel_id' => $fuel->getKey(),
            'fuel_vehicle_id' => $vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => 100_000,
            'usage_description' => 'Perjalanan dinas untuk pengujian agenda BBM.',
        ], $user);

        $this->assertDatabaseCount('agendas', 0);
    }
}
