<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'super_admin',
            'admin',
            'kasubag',
            'kabag',
            'staff',
            'direksi',
            'kanit',
            'kacab',
            'kasie_teknis',
            'kasie_umum',
            'staff_administrasi',
            'staff_ob',
        ];

        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }
    }
}
