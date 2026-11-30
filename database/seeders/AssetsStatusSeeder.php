<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UpsertsMasterRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetsStatusSeeder extends Seeder
{
    use UpsertsMasterRows;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = DB::table('users')->value('id');
        $status = [
            ['name' => 'Active', 'desc' => '', 'is_active' => true],
            ['name' => 'Inactive', 'desc' => '', 'is_active' => false],
        ];

        foreach ($status as $status) {
            $this->upsertMasterRow(
                'master_assets_status',
                ['name' => $status['name']],
                [
                    'desc' => $status['desc'],
                    'is_active' => $status['is_active'],
                    'users_id' => $userId,
                ],
            );
        }
    }
}
