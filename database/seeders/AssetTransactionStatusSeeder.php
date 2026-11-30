<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UpsertsMasterRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetTransactionStatusSeeder extends Seeder
{
    use UpsertsMasterRows;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = DB::table('users')->value('id');
        $statuses = [
            ['name' => 'Transaksi Keluar', 'desc' => ''],
            ['name' => 'Transaksi Masuk', 'desc' => ''],
        ];

        foreach ($statuses as $status) {
            $this->upsertMasterRow(
                'master_assets_transaction_status',
                ['name' => $status['name']],
                [
                    'desc' => $status['desc'],
                    'users_id' => $userId,
                ],
            );
        }
    }
}
