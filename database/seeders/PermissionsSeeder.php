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
        ];

        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::findOrCreate($action.'_'.$resource, 'web');
            }
        }

        foreach ([
            'approve_asset::requests',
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
