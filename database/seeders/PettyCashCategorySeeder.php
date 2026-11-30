<?php

namespace Database\Seeders;

use App\Models\PettyCashCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PettyCashCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $categories = [
                ['name' => 'ATK', 'description' => 'Alat tulis dan kebutuhan kantor.'],
                ['name' => 'Transportasi', 'description' => 'Perjalanan dan transportasi operasional.'],
                ['name' => 'Konsumsi', 'description' => 'Konsumsi rapat dan kegiatan operasional.'],
                ['name' => 'Operasional', 'description' => 'Kebutuhan operasional harian.'],
                ['name' => 'Lainnya', 'description' => 'Pengeluaran kas kecil lainnya.'],
            ];

            foreach ($categories as $category) {
                PettyCashCategory::query()->updateOrCreate(
                    ['name' => $category['name']],
                    ['description' => $category['description'], 'is_active' => true],
                );
            }
        });
    }
}
