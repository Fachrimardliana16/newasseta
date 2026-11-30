<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Dashboard;
use App\Models\AtkItem;
use App\Models\User;
use App\Settings\GeneralSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class DashboardPerformanceTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
        $this->actingAs($this->user);

        Cache::flush();
    }

    public function test_user_dashboard_stays_within_query_budget(): void
    {
        $this->user->getAllPermissions();

        $queries = 0;
        DB::listen(function () use (&$queries): void {
            $queries++;
        });

        Livewire::test(Dashboard::class)->assertOk();

        fwrite(STDERR, "\nuser dashboard queries: {$queries}\n");

        $this->assertLessThanOrEqual(14, $queries);
    }

    public function test_admin_dashboard_stays_within_query_budget(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('super_admin', 'web'));

        $permissions = [
            'view_any_user', 'view_any_shield::role', 'view_any_employee',
            'view_any_master::departments', 'view_any_master::sub::departments',
            'view_any_master::employee::position', 'view_any_master::cabang::unit',
            'view_any_activity', 'view_any_exception',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin->givePermissionTo($permissions);
        $this->actingAs($admin);
        $admin->getAllPermissions();

        Cache::flush();

        $queries = 0;
        DB::listen(function () use (&$queries): void {
            $queries++;
        });

        Livewire::test(AdminDashboard::class)->assertOk();

        fwrite(STDERR, "\nadmin dashboard queries: {$queries}\n");

        $this->assertLessThanOrEqual(10, $queries);
    }

    public function test_user_dashboard_shows_low_stock_atk_alert(): void
    {
        AtkItem::query()->create([
            'name' => 'Kertas HVS',
            'unit' => 'rim',
            'stock' => 3,
            'min_stock' => 0,
            'price' => 50000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(Dashboard::class)
            ->assertSee('Stok ATK Menipis')
            ->assertSee('Kertas HVS');
    }

    public function test_atk_low_stock_notification_threshold_is_configurable(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->atk_low_stock_threshold = 10;
        $settings->save();

        AtkItem::query()->create([
            'name' => 'Map Folio',
            'unit' => 'pcs',
            'stock' => 7,
            'min_stock' => 0,
            'price' => 10000,
            'users_id' => $this->user->id,
        ]);

        Livewire::test(Dashboard::class)
            ->assertSee('Stok ATK Menipis')
            ->assertSee('Map Folio');
    }

    public function test_user_dashboard_is_permission_aware(): void
    {
        Livewire::test(Dashboard::class)
            ->assertSee('Total Aset')
            ->assertSee('Pajak Terlambat');

        $plainUser = User::factory()->create();
        $this->actingAs($plainUser);

        Livewire::test(Dashboard::class)
            ->assertDontSee('Total Aset')
            ->assertDontSee('Pajak Terlambat');
    }

    public function test_admin_dashboard_is_permission_aware(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin', 'web'));
        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->assertSee('Ringkasan Admin')
            ->assertDontSee('Aktivitas 24 Jam')
            ->assertDontSee('Exception Terbaru');
    }
}
