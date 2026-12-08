<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        $permission = Permission::findOrCreate('verify_petty_cash::expense', 'web');

        $managementRoles = [
            'super_admin',
            'admin',
            'kasubag',
            'kabag',
            'direksi',
            'kanit',
            'kacab',
            'kasie_teknis',
            'kasie_umum',
        ];

        foreach ($managementRoles as $roleName) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role !== null) {
                $role->givePermissionTo($permission);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        Permission::query()
            ->where('guard_name', 'web')
            ->where('name', 'verify_petty_cash::expense')
            ->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
