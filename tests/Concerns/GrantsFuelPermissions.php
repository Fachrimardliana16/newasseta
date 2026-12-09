<?php

namespace Tests\Concerns;

use App\Models\User;
use Spatie\Permission\Models\Permission;

trait GrantsFuelPermissions
{
    protected function grantFuelPermissions(User $user): void
    {
        $resources = [
            'fuel',
            'fuel::balance',
            'fuel::transaction',
            'fuel::vehicle',
            'fuel::vehicle::type',
            'fuel::type',
            'fuel::company',
            'fuel::signature',
        ];

        $names = [];

        foreach ($resources as $resource) {
            foreach (['view', 'view_any', 'create', 'update', 'delete', 'delete_any'] as $action) {
                $names[] = $action.'_'.$resource;
            }
        }

        $names[] = 'verify_fuel::transaction';

        foreach ($names as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $user->givePermissionTo($names);
    }
}
