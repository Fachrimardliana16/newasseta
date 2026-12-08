<?php

namespace Tests\Concerns;

use App\Models\User;
use Spatie\Permission\Models\Permission;

trait GrantsPettyCashPermissions
{
    protected function grantPettyCashPermissions(User $user): void
    {
        $resources = [
            'petty_cash',
            'petty_cash::deposit',
            'petty_cash::expense',
            'petty_cash::category',
        ];

        $names = [];

        foreach ($resources as $resource) {
            foreach (['view', 'view_any', 'create', 'update', 'delete', 'delete_any'] as $action) {
                $names[] = $action.'_'.$resource;
            }
        }

        $names[] = 'verify_petty_cash::expense';

        foreach ($names as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $user->givePermissionTo($names);
    }
}
