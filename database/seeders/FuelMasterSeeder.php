<?php

namespace Database\Seeders;

use App\Models\Fuel;
use App\Models\FuelType;
use App\Models\FuelVehicleType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FuelMasterSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $vehicleTypes = [
                ['name' => 'Roda Dua', 'description' => 'Sepeda motor dan kendaraan roda dua.'],
                ['name' => 'Roda Empat', 'description' => 'Mobil, pikap, dan kendaraan roda empat.'],
            ];

            foreach ($vehicleTypes as $row) {
                FuelVehicleType::query()->updateOrCreate(
                    ['name' => $row['name']],
                    ['description' => $row['description'], 'is_active' => true],
                );
            }

            $types = [
                ['name' => 'Premium', 'desc' => 'Bahan bakar premium untuk kendaraan operasional.', 'max_deposit' => 6_750_000],
                ['name' => 'Solar', 'desc' => 'Bahan bakar diesel untuk kendaraan operasional.', 'max_deposit' => 8_450_000],
                ['name' => 'Kekeringan', 'desc' => 'Dana BBM untuk kebutuhan kekeringan dan armada tangki.', 'max_deposit' => 16_000_000],
            ];

            foreach ($types as $row) {
                FuelType::query()->updateOrCreate(
                    ['name' => $row['name']],
                    ['desc' => $row['desc'], 'max_deposit' => $row['max_deposit'], 'is_active' => true],
                );
            }

            $products = [
                ['fuel_type' => 'Premium', 'name' => 'Pertalite', 'price' => 10_000, 'unit' => 'Liter'],
                ['fuel_type' => 'Premium', 'name' => 'Pertamax', 'price' => 12_000, 'unit' => 'Liter'],
                ['fuel_type' => 'Solar', 'name' => 'Biosolar', 'price' => 11_000, 'unit' => 'Liter'],
                ['fuel_type' => 'Solar', 'name' => 'Dexlite', 'price' => 13_000, 'unit' => 'Liter'],
                ['fuel_type' => 'Kekeringan', 'name' => 'BBM Kekeringan', 'price' => 15_000, 'unit' => 'Liter'],
            ];

            foreach ($products as $row) {
                $type = FuelType::query()->where('name', $row['fuel_type'])->firstOrFail();

                Fuel::query()->updateOrCreate(
                    ['name' => $row['name']],
                    [
                        'fuel_type_id' => $type->getKey(),
                        'price' => $row['price'],
                        'unit' => $row['unit'],
                        'is_active' => true,
                    ],
                );
            }
        });
    }
}
