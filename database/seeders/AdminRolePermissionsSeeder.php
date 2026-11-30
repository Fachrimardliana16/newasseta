<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminRolePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->get()
            ->reject(function (Permission $permission): bool {
                if (in_array($permission->name, ['page_ManageGeneral', 'page_ManageMail'], true)) {
                    return true;
                }

                if (str_contains($permission->name, 'shield::role')) {
                    return ! in_array($permission->name, ['view_any_shield::role', 'view_shield::role'], true);
                }

                return false;
            })
            ->pluck('name')
            ->all();

        $role = Role::findOrCreate('admin', 'web');
        $role->syncPermissions($permissions);

        $superAdmin = Role::findOrCreate(config('app.super_admin_role', 'super_admin'), 'web');
        $superAdmin->syncPermissions(Permission::all());

        $staffAdminNames = [];
        $staffAdminResources = [
            'asset',
            'asset::requests',
            'asset::purchase',
            'asset::mutation',
            'asset::monitoring',
            'asset::maintenance',
            'asset::disposal',
            'asset::tax',
            'facility_care',
            'atk',
        ];

        foreach ($staffAdminResources as $resource) {
            foreach (['view', 'view_any', 'create', 'update', 'delete', 'delete_any'] as $action) {
                $staffAdminNames[] = $action.'_'.$resource;
            }
        }

        Role::findOrCreate('staff_administrasi', 'web')
            ->syncPermissions(Permission::whereIn('name', $staffAdminNames)->get());

        Role::findOrCreate('staff_ob', 'web')
            ->syncPermissions(Permission::whereIn('name', ['view_any_facility_care'])->get());

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('Admin role synced with '.count($permissions).' permissions.');
    }
}
