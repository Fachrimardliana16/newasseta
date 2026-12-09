<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Only master/reference data is seeded by default. Demo transactional data
     * and the legacy branch seeders are intentionally left out.
     */
    public function run(): void
    {
        $this->call([
            RolesTableSeeder::class,
            PermissionsSeeder::class,
            AdminRolePermissionsSeeder::class,
            UsersTableSeeder::class,
            DepartmentsSeeder::class,
            SubDepartmentsSeeder::class,
            MasterEmployeePositionSeeder::class,
            EmployeeSeeder::class,
            MasterCabangUnitSeeder::class,
            AssetCategorySeeder::class,
            AssetCategoryFieldSeeder::class,
            AssetConditionSeeder::class,
            AssetsStatusSeeder::class,
            AssetTransactionStatusSeeder::class,
            AssetLocationSeeder::class,
            AssetSubLocationSeeder::class,
            TaxTypeSeeder::class,
            FuelMasterSeeder::class,
            PettyCashCategorySeeder::class,
        ]);
    }
}
