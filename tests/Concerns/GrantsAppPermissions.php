<?php

namespace Tests\Concerns;

use App\Models\User;
use Spatie\Permission\Models\Permission;

trait GrantsAppPermissions
{
    protected function grantAppPermissions(User $user): void
    {
        $permissions = $this->appPermissions();

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }

    /**
     * @return array<int, string>
     */
    protected function appPermissions(): array
    {
        $actions = ['view', 'view_any', 'create', 'update', 'delete'];
        $permissions = [];

        foreach ($actions as $action) {
            $permissions[] = $action.'_asset';
        }

        foreach (['requests', 'purchase', 'mutation', 'monitoring', 'maintenance', 'disposal', 'tax'] as $resource) {
            foreach ($actions as $action) {
                $permissions[] = $action.'_asset::'.$resource;
            }
        }

        foreach (['facility_care', 'atk'] as $resource) {
            foreach ($actions as $action) {
                $permissions[] = $action.'_'.$resource;
            }
        }

        foreach ([
            'assets::category',
            'assets::condition',
            'assets::status',
            'assets::location',
            'assets::sub::location',
            'tax::type',
        ] as $resource) {
            foreach ($actions as $action) {
                $permissions[] = $action.'_master::'.$resource;
            }
        }

        $permissions[] = 'approve_asset::requests';
        $permissions[] = 'view_all_facility_care';
        $permissions[] = 'complete_facility_care';

        return $permissions;
    }
}
