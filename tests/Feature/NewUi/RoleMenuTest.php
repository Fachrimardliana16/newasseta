<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Admin\RoleForm;
use App\Models\User;
use App\Support\NavigationMenu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class RoleMenuTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private function makeAdmin(): User
    {
        foreach (['create_shield::role', 'update_shield::role', 'view_any_shield::role', 'view_any_user', 'view_any_employee'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('super_admin', 'web'));
        $admin->givePermissionTo(['create_shield::role', 'update_shield::role', 'view_any_shield::role', 'view_any_user', 'view_any_employee']);
        $this->enableTwoFactorFor($admin);

        return $admin;
    }

    public function test_role_menu_form_saves_order_and_hidden_items(): void
    {
        $this->withoutVite();

        $admin = $this->makeAdmin();
        $this->actingAs($admin);

        $role = Role::findOrCreate('operator-menu-test', 'web');
        $menuForm = [
            'app' => NavigationMenu::flatten(NavigationMenu::mainGroups()),
            'admin' => NavigationMenu::flatten(NavigationMenu::adminGroups()),
        ];

        foreach ($menuForm['app'] as $index => $item) {
            if ($item['key'] === 'app.employees.index') {
                $menuForm['app'][$index]['visible'] = false;
            }
        }

        Livewire::test(RoleForm::class, ['role' => $role])
            ->set('form.name', 'operator-menu-test')
            ->set('form.guard_name', 'web')
            ->set('form.permissions', [])
            ->set('menuForm', $menuForm)
            ->call('moveMenuItem', 'app', 'app.requests.index', -1)
            ->assertHasNoErrors()
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $role->refresh();
        $config = NavigationMenu::decodeConfig($role->menu_config);

        $this->assertContains('app.employees.index', $config['app']['hidden']);
        $requestsPosition = array_search('app.requests.index', $config['app']['order'], true);
        $assetsPosition = array_search('app.assets.index', $config['app']['order'], true);
        $this->assertNotFalse($requestsPosition);
        $this->assertNotFalse($assetsPosition);
        $this->assertLessThan($assetsPosition, $requestsPosition);
    }

    public function test_layout_applies_role_menu_configuration_and_defaults_to_current_menu(): void
    {
        $this->withoutVite();

        $this->actingAs($this->makeAdmin());

        $role = Role::findOrCreate('operator-menu-layout', 'web');
        $menuForm = [
            'app' => NavigationMenu::flatten(NavigationMenu::mainGroups()),
            'admin' => NavigationMenu::flatten(NavigationMenu::adminGroups()),
        ];

        foreach ($menuForm['app'] as $index => $item) {
            if ($item['key'] === 'app.employees.index') {
                $menuForm['app'][$index]['visible'] = false;
            }
        }

        Livewire::test(RoleForm::class, ['role' => $role])
            ->set('form.name', 'operator-menu-layout')
            ->set('form.guard_name', 'web')
            ->set('form.permissions', [])
            ->set('menuForm', $menuForm)
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $staff = User::factory()->create();
        $staff->assignRole($role);
        $this->grantAppPermissions($staff);
        Permission::findOrCreate('view_any_employee', 'web');
        $staff->givePermissionTo('view_any_employee');
        $this->enableTwoFactorFor($staff);

        $this->actingAs($staff)
            ->get('/app')
            ->assertOk()
            ->assertDontSee(route('app.employees.index'), false)
            ->assertSee(route('app.assets.index'), false);

        $defaultStaff = User::factory()->create();
        $this->grantAppPermissions($defaultStaff);
        $defaultStaff->givePermissionTo('view_any_employee');
        $this->enableTwoFactorFor($defaultStaff);

        $this->actingAs($defaultStaff)
            ->get('/app')
            ->assertOk()
            ->assertSee(route('app.employees.index'), false);
    }

    public function test_super_admin_still_sees_the_admin_panel_menu(): void
    {
        $this->withoutVite();

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get('/app')
            ->assertOk()
            ->assertSee('Panel Admin')
            ->assertSee(route('app.admin.dashboard'), false);
    }

    public function test_mobile_bottom_nav_opens_scanner_directly_and_keeps_monitoring_in_menu(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();
        $this->grantAppPermissions($user);
        $this->enableTwoFactorFor($user);

        $html = $this->actingAs($user)->get('/app')->assertOk()->getContent();

        $navStart = strpos($html, 'aria-label="Navigasi aplikasi"');
        $this->assertNotFalse($navStart);
        $navEnd = strpos($html, '</nav>', $navStart);
        $bottomNav = substr($html, $navStart, $navEnd - $navStart);

        $this->assertStringContainsString('href="'.route('app.monitorings.scan').'"', $bottomNav);
        $this->assertStringContainsString('Scan Aset', $bottomNav);
        $this->assertStringNotContainsString('href="'.route('app.monitorings.index').'"', $bottomNav);
        $this->assertStringContainsString('href="'.route('app.monitorings.index').'"', $html);
    }
}
