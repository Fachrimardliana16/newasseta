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
        'view_any_agenda',
        'view_agenda',
        'create_agenda',
        'update_agenda',
        'delete_agenda',
        'delete_any_agenda',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        foreach ($this->permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $all = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $this->permissions)
            ->get();

        foreach (['super_admin', 'admin', 'staff_administrasi'] as $roleName) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role !== null) {
                $role->givePermissionTo($all);
            }
        }

        $staffOb = Role::query()->where('name', 'staff_ob')->where('guard_name', 'web')->first();

        if ($staffOb !== null) {
            $staffOb->givePermissionTo(
                Permission::query()
                    ->where('guard_name', 'web')
                    ->whereIn('name', ['view_any_agenda', 'view_agenda'])
                    ->get(),
            );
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
            ->get()
            ->each(fn (Permission $permission) => $permission->delete());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
