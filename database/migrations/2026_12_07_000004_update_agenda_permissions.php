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
    private array $fullPermissions = [
        'view_any_agenda',
        'view_agenda',
        'create_agenda',
        'update_agenda',
        'delete_agenda',
        'delete_any_agenda',
        'view_all_agenda',
    ];

    /**
     * @var array<int, string>
     */
    private array $managementRoles = [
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

    /**
     * @var array<int, string>
     */
    private array $staffRoles = [
        'staff',
        'staff_administrasi',
        'staff_ob',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        foreach ($this->fullPermissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $full = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $this->fullPermissions)
            ->get();

        foreach ($this->managementRoles as $roleName) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role !== null) {
                $role->givePermissionTo($full);
            }
        }

        $view = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['view_any_agenda', 'view_agenda'])
            ->get();

        $managementOnly = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['create_agenda', 'update_agenda', 'delete_agenda', 'delete_any_agenda', 'view_all_agenda'])
            ->get();

        foreach ($this->staffRoles as $roleName) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role === null) {
                continue;
            }

            $role->givePermissionTo($view);

            foreach ($managementOnly as $permission) {
                if ($role->hasPermissionTo($permission)) {
                    $role->revokePermissionTo($permission);
                }
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $permission = Permission::query()
            ->where('name', 'view_all_agenda')
            ->where('guard_name', 'web')
            ->first();

        if ($permission !== null) {
            $permission->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
