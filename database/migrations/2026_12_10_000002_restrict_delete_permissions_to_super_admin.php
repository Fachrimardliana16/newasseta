<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $superAdmin = config('app.super_admin_role', 'super_admin');

        $deletePermissions = Permission::query()
            ->where('guard_name', 'web')
            ->where(function ($query): void {
                $query->where('name', 'like', 'delete%')
                    ->orWhere('name', 'like', 'force_delete%');
            })
            ->get();

        if ($deletePermissions->isEmpty()) {
            return;
        }

        Role::query()
            ->where('name', '!=', $superAdmin)
            ->get()
            ->each(fn (Role $role) => $role->revokePermissionTo($deletePermissions));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Destructive permission revocations are intentionally not restored.
    }
};
