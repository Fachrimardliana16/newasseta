<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * @var array<int, string>
     */
    private array $permissions = [
        'view_all_facility_care',
        'complete_facility_care',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        foreach ($this->permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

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

        $viewAll = Permission::findByName('view_all_facility_care', 'web');
        $complete = Permission::findByName('complete_facility_care', 'web');
        $create = Permission::findOrCreate('create_facility_care', 'web');

        foreach ($managementRoles as $roleName) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role !== null) {
                $role->givePermissionTo([$viewAll, $complete, $create]);
            }
        }

        foreach (['staff_ob', 'staff_administrasi'] as $roleName) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role !== null) {
                $role->givePermissionTo([$complete, $create]);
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
            ->whereIn('name', $this->permissions)
            ->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
