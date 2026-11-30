<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UpsertsMasterRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetConditionSeeder extends Seeder
{
    use UpsertsMasterRows;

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
            $this->upsertMasterRow(
                'master_assets_condition',
                ['name' => $condition['name']],
                [
                    'desc' => $condition['desc'],
                    'requires_attention' => $condition['requires_attention'],
                    'users_id' => $userId,
                ],
            );
        }
    }
}
