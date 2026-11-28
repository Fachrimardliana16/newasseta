<?php

namespace Tests\Feature\NewUi;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_without_permissions_is_forbidden_from_resource_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('app.dashboard'))->assertOk();
        $this->actingAs($user)->get(route('app.assets.index'))->assertForbidden();
        $this->actingAs($user)->get(route('app.requests.index'))->assertForbidden();
        $this->actingAs($user)->get(route('app.purchases.index'))->assertForbidden();
        $this->actingAs($user)->get(route('app.master.categories'))->assertForbidden();
    }

    public function test_view_permission_allows_the_list_but_not_create(): void
    {
        $user = User::factory()->create();
        Permission::findOrCreate('view_any_asset', 'web');
        $user->givePermissionTo('view_any_asset');

        $this->actingAs($user)->get(route('app.assets.index'))->assertOk();
        $this->actingAs($user)->get(route('app.assets.create'))->assertForbidden();
    }
}
