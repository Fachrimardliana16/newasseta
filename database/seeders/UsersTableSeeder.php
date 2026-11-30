<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['username' => 'aulia', 'firstname' => 'Aulia Alfi', 'lastname' => "Ma'ruf", 'email' => 'aulia@pdampurbalingga.co.id', 'role' => 'super_admin'],
            ['username' => 'fachri', 'firstname' => 'Fachri', 'lastname' => '', 'email' => 'fachri@pdampurbalingga.co.id', 'role' => 'super_admin'],
            ['username' => 'kholiq', 'firstname' => 'Muhamad Manshur', 'lastname' => 'Kholiq', 'email' => 'kholiq@pdampurbalingga.co.id', 'role' => 'super_admin'],
            ['username' => 'kusumo', 'firstname' => 'Kusumo Satrio', 'lastname' => 'Utomo', 'email' => 'kusumo@pdampurbalingga.co.id', 'role' => 'admin'],
            ['username' => 'rofid', 'firstname' => 'Rofid', 'lastname' => 'Alwan', 'email' => 'rofid@pdampurbalingga.co.id', 'role' => 'staff_administrasi'],
            ['username' => 'sinur', 'firstname' => 'Sinur', 'lastname' => '', 'email' => 'sinur@pdampurbalingga.co.id', 'role' => 'staff_ob'],
            ['username' => 'soleh', 'firstname' => 'Soleh', 'lastname' => '', 'email' => 'soleh@pdampurbalingga.co.id', 'role' => 'staff_ob'],
            ['username' => 'tuti', 'firstname' => 'Sugi', 'lastname' => 'Astuti', 'email' => 'tuti@pdampurbalingga.co.id', 'role' => 'staff_administrasi'],
            ['username' => 'tyan', 'firstname' => 'Tyan', 'lastname' => '', 'email' => 'tyan@pdampurbalingga.co.id', 'role' => 'staff_administrasi'],
            ['username' => 'yadi', 'firstname' => 'Yadi', 'lastname' => '', 'email' => 'yadi@pdampurbalingga.co.id', 'role' => 'staff_ob'],
            ['username' => 'yuniset', 'firstname' => 'Yuni', 'lastname' => 'Setyowati', 'email' => 'yuniset@pdampurbalingga.co.id', 'role' => 'admin'],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->where('email', $account['email'])->first();

            if ($user === null) {
                $user = new User;
                $user->password = 'pdam891706';
                $user->email_verified_at = now();
            }

            $user->username = $account['username'];
            $user->firstname = $account['firstname'];
            $user->lastname = $account['lastname'];
            $user->email = $account['email'];
            $user->save();

            $user->syncRoles([
                Role::findOrCreate($account['role'], 'web'),
            ]);
        }
    }
}
