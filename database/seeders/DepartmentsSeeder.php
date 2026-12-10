<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UpsertsMasterRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
    use UpsertsMasterRows;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = DB::table('users')->value('id');
        $departments = [
            ['name' => 'Bagian Hubungan Langganan', 'desc' => ''],
            ['name' => 'Bagian Umum', 'desc' => ''],
            ['name' => 'Bagian Keuangan', 'desc' => ''],
            ['name' => 'Bagian Teknik', 'desc' => ''],
            ['name' => 'Bagian SPI', 'desc' => ''],
            ['name' => 'Unit IKK Kemangkon', 'desc' => ''],
            ['name' => 'Unit IKK Bukateja', 'desc' => ''],
            ['name' => 'Unit IKK Karangreja', 'desc' => ''],
            ['name' => 'Unit IKK Rembang', 'desc' => ''],
            ['name' => 'Cabang Usman Janatin', 'desc' => ''],
            ['name' => 'Cabang Kota Bangga', 'desc' => ''],
            ['name' => 'Cabang Ardi Lawet', 'desc' => ''],
            ['name' => 'Cabang Jendral Soedirman', 'desc' => ''],
            ['name' => 'Cabang Goentoer Djarjono', 'desc' => ''],
            ['name' => 'Unit AMDK', 'desc' => ''],

        ];

        foreach ($departments as $department) {
            $this->upsertMasterRow(
                'master_departments',
                ['name' => $department['name']],
                [
                    'desc' => $department['desc'],
                    'users_id' => $userId,
                ],
            );
        }
    }
}
