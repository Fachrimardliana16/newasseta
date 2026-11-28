<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssetConditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = DB::table('users')->value('id');
        $conditions = [
            ['name' => 'Baru', 'desc' => '', 'requires_attention' => false],
            ['name' => 'Baik', 'desc' => '', 'requires_attention' => false],
            ['name' => 'Perlu Perbaikan', 'desc' => '', 'requires_attention' => true],
            ['name' => 'Sudah Diperbaiki', 'desc' => '', 'requires_attention' => false],
            ['name' => 'Rusak', 'desc' => '', 'requires_attention' => true],
        ];

        foreach ($conditions as $condition) {
            DB::table('master_assets_condition')->insert([
                'id' => Str::uuid(),
                'name' => $condition['name'],
                'desc' => $condition['desc'],
                'requires_attention' => $condition['requires_attention'],
                'created_at' => now(),
                'updated_at' => now(),
                'users_id' => $userId,
            ]);
        }
    }
}
