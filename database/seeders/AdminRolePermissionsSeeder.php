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
                // Deletion is reserved for the Super Admin role.
                if (str_starts_with($permission->name, 'delete') || str_starts_with($permission->name, 'force_delete')) {
                    return true;
                }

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
            'fuel',
            'fuel::balance',
            'fuel::transaction',
            'fuel::vehicle',
            'fuel::vehicle::type',
            'fuel::type',
            'petty_cash',
            'petty_cash::deposit',
            'petty_cash::expense',
            'petty_cash::category',
        ];

        foreach ($staffAdminResources as $resource) {
            foreach (['view', 'view_any', 'create', 'update'] as $action) {
                $staffAdminNames[] = $action.'_'.$resource;
            }
        }

        Role::findOrCreate('staff_administrasi', 'web')
            ->syncPermissions(Permission::whereIn('name', $staffAdminNames)->get());

        Role::findOrCreate('staff_ob', 'web')
            ->syncPermissions(Permission::whereIn('name', [
                'view_any_facility_care',
                'create_facility_care',
                'complete_facility_care',
                'view_any_agenda',
                'view_agenda',
            ])->get());

        Role::findOrCreate('staff_administrasi', 'web')
            ->givePermissionTo(Permission::whereIn('name', [
                'view_all_facility_care',
                'complete_facility_care',
            ])->get());

        $agendaView = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['view_any_agenda', 'view_agenda'])
            ->get();

        foreach (['staff', 'staff_administrasi', 'staff_ob'] as $staffRole) {
            Role::findOrCreate($staffRole, 'web')->givePermissionTo($agendaView);
        }

        $agendaManagement = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', [
                'view_any_agenda',
                'view_agenda',
                'create_agenda',
                'update_agenda',
                'view_all_agenda',
            ])
            ->get();

        $pettyVerify = Permission::query()
            ->where('guard_name', 'web')
            ->where('name', 'verify_petty_cash::expense')
            ->get();

        $fuelVerify = Permission::query()
            ->where('guard_name', 'web')
            ->where('name', 'verify_fuel::transaction')
            ->get();

        $facilityManagement = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['view_all_facility_care', 'complete_facility_care', 'create_facility_care'])
            ->get();

        foreach (['kasubag', 'kabag', 'direksi', 'kanit', 'kacab', 'kasie_teknis', 'kasie_umum'] as $managementRole) {
            Role::findOrCreate($managementRole, 'web')->givePermissionTo(
                $agendaManagement->merge($facilityManagement)->merge($pettyVerify)->merge($fuelVerify),
            );
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('Admin role synced with '.count($permissions).' permissions.');
    }
}
