<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $actions = [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
        ];

        $resources = [
            'asset',
            'asset::requests',
            'asset::purchase',
            'asset::mutation',
            'asset::monitoring',
            'asset::maintenance',
            'asset::disposal',
            'asset::tax',
            'master::assets::category',
            'master::assets::condition',
            'master::assets::status',
            'master::assets::location',
            'master::assets::sub::location',
            'master::tax::type',
            'master::departments',
            'master::sub::departments',
            'master::employee::position',
            'master::cabang::unit',
            'user',
            'employee',
            'shield::role',
            'activity',
            'exception',
            'facility_care',
            'atk',
            'agenda',
            'fuel',
            'fuel::balance',
            'fuel::transaction',
            'fuel::vehicle',
            'fuel::vehicle::type',
            'fuel::type',
            'fuel::company',
            'fuel::signature',
            'petty_cash',
            'petty_cash::deposit',
            'petty_cash::expense',
            'petty_cash::category',
        ];

        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::findOrCreate($action.'_'.$resource, 'web');
            }
        }

        foreach ([
            'approve_asset::requests',
            'view_all_agenda',
            'view_all_facility_care',
            'complete_facility_care',
            'verify_petty_cash::expense',
            'verify_fuel::transaction',
            'page_ManageGeneral',
            'page_ManageMail',
            'page_ManualBook',
            'page_TechnicalDocumentation',
            'page_MonitoringAsetScanner',
        ] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
    }
}
