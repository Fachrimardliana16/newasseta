<?php

namespace Tests\Feature\NewUi;

use App\Models\User;
use Database\Seeders\AdminRolePermissionsSeeder;
use Database\Seeders\PermissionsSeeder;
use Database\Seeders\RolesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RolesTableSeeder::class);
        $this->seed(PermissionsSeeder::class);
        $this->seed(AdminRolePermissionsSeeder::class);
    }

    public function test_admin_can_access_all_app_pages_but_not_admin_panel(): void
    {
        $admin = $this->userWithRole('admin');
        $this->enableTwoFactorFor($admin);

        $this->actingAs($admin)->get('/app/assets')->assertOk();
        $this->actingAs($admin)->get('/app/master/categories')->assertOk();
        $this->actingAs($admin)->get('/app/ob-reports')->assertOk();
        $this->actingAs($admin)->get('/app/atk')->assertOk();
        $this->actingAs($admin)->get('/app/admin')->assertForbidden();
    }

    public function test_super_admin_can_access_app_and_admin_panel(): void
    {
        $superAdmin = $this->userWithRole('super_admin');
        $this->enableTwoFactorFor($superAdmin);

        $this->actingAs($superAdmin)->get('/app')->assertOk();
        $this->actingAs($superAdmin)->get('/app/assets')->assertOk();
        $this->actingAs($superAdmin)->get('/app/admin')->assertOk();
    }

    public function test_staff_ob_can_only_access_facility_care(): void
    {
        $staff = $this->userWithRole('staff_ob');

        $this->actingAs($staff)->get('/app')->assertRedirect(route('app.ob-reports'));
        $this->actingAs($staff)->get('/app/ob-reports')->assertOk();
        $this->actingAs($staff)->get('/app/facility-complaints')->assertOk();
        $this->actingAs($staff)->get('/app/assets')->assertForbidden();
        $this->actingAs($staff)->get('/app/atk')->assertForbidden();
        $this->actingAs($staff)->get('/app/admin')->assertForbidden();
    }

    public function test_staff_administrasi_can_access_assets_and_operations(): void
    {
        $staff = $this->userWithRole('staff_administrasi');

        $this->actingAs($staff)->get('/app/assets')->assertOk();
        $this->actingAs($staff)->get('/app/ob-reports')->assertOk();
        $this->actingAs($staff)->get('/app/atk')->assertOk();
        $this->actingAs($staff)->get('/app/master/categories')->assertForbidden();
        $this->actingAs($staff)->get('/app/admin')->assertForbidden();
    }

    public function test_current_users_are_seeded_with_roles_and_names(): void
    {
        $this->seed(UsersTableSeeder::class);

        $expected = [
            'aulia' => ['role' => 'super_admin', 'name' => "Aulia Alfi Ma'ruf"],
            'fachri' => ['role' => 'super_admin', 'name' => 'Fachri'],
            'kholiq' => ['role' => 'super_admin', 'name' => 'Muhamad Manshur Kholiq'],
            'kusumo' => ['role' => 'admin', 'name' => 'Kusumo Satrio Utomo'],
            'rofid' => ['role' => 'staff_administrasi', 'name' => 'Rofid Alwan'],
            'sinur' => ['role' => 'staff_ob', 'name' => 'Sinur'],
            'soleh' => ['role' => 'staff_ob', 'name' => 'Soleh'],
            'tuti' => ['role' => 'staff_administrasi', 'name' => 'Sugi Astuti'],
            'tyan' => ['role' => 'staff_administrasi', 'name' => 'Tyan'],
            'yadi' => ['role' => 'staff_ob', 'name' => 'Yadi'],
            'yuniset' => ['role' => 'admin', 'name' => 'Yuni Setyowati'],
        ];

        $this->assertSame(11, User::query()->count());

        foreach ($expected as $username => $data) {
            $user = User::query()->where('username', $username)->firstOrFail();

            $this->assertSame($username.'@pdampurbalingga.co.id', $user->email);
            $this->assertSame($data['name'], trim($user->name));
            $this->assertTrue($user->hasRole($data['role']));
        }

        $this->assertTrue(Hash::check('pdam891706', User::query()->where('username', 'kusumo')->firstOrFail()->password));
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate($role, 'web'));

        return $user;
    }
}
