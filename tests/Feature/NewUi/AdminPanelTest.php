<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Admin\ActivityLogsIndex;
use App\Livewire\Admin\DepartmentsIndex;
use App\Livewire\Admin\EmployeeForm;
use App\Livewire\Admin\ExceptionsIndex;
use App\Livewire\Admin\GeneralSettingsPage;
use App\Livewire\Admin\RoleForm;
use App\Livewire\Admin\UserForm;
use App\Livewire\UserActivityLog;
use App\Models\ExceptionRecord as AppException;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Support\Wib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seedSettings();

        $permissions = [
            'view_any_user', 'create_user', 'update_user', 'delete_user',
            'view_any_shield::role', 'create_shield::role', 'update_shield::role', 'delete_shield::role',
            'view_any_employee', 'create_employee', 'update_employee', 'delete_employee',
            'view_any_master::departments', 'create_master::departments', 'update_master::departments', 'delete_master::departments',
            'view_any_master::sub::departments', 'create_master::sub::departments', 'update_master::sub::departments', 'delete_master::sub::departments',
            'view_any_master::employee::position', 'create_master::employee::position', 'update_master::employee::position', 'delete_master::employee::position',
            'view_any_master::cabang::unit', 'create_master::cabang::unit', 'update_master::cabang::unit', 'delete_master::cabang::unit',
            'view_any_activity', 'view_any_exception', 'delete_exception',
            'page_ManageGeneral', 'page_ManageMail', 'page_ManualBook', 'page_TechnicalDocumentation', 'page_MonitoringAsetScanner',
            'create_asset::monitoring',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $role = Role::findOrCreate('super_admin', 'web');

        $this->admin = User::factory()->create([
            'username' => 'admin-test',
            'email' => 'admin-test@example.test',
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole($role);
        $this->admin->givePermissionTo($permissions);

        $this->actingAs($this->admin);
        $this->enableTwoFactorFor($this->admin);
    }

    public function test_non_admin_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/app/admin')
            ->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $pages = [
            '/app/admin' => 'Ringkasan Admin',
            '/app/admin/users' => 'Manajemen Pengguna',
            '/app/admin/users/create' => 'Pengguna Baru',
            '/app/admin/roles' => 'Role & Permission',
            '/app/admin/roles/create' => 'Role Baru',
            '/app/admin/employees' => 'Manajemen Pegawai',
            '/app/admin/employees/create' => 'Pegawai Baru',
            '/app/admin/departments' => 'Bagian',
            '/app/admin/sub-departments' => 'Sub Bagian',
            '/app/admin/positions' => 'Jabatan',
            '/app/admin/cabang-units' => 'Cabang & Unit',
            '/app/admin/settings/general' => 'Pengaturan Umum',
            '/app/admin/settings/mail' => 'Pengaturan Mail',
            '/app/admin/activity-logs' => 'Log Aktivitas',
            '/app/admin/exceptions' => 'Exception',
        ];

        foreach ($pages as $uri => $expected) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($expected);
        }
    }

    public function test_users_page_shows_dynamic_role_tabs_cards_and_last_login(): void
    {
        $role = Role::findOrCreate('staff_ob', 'web');

        $user = User::factory()->create([
            'last_login_at' => now()->subHour(),
        ]);
        $user->assignRole($role);

        $this->get('/app/admin/users')
            ->assertOk()
            ->assertSee('Total Pengguna')
            ->assertSee('Login Terakhir')
            ->assertSee('Staff Ob');
    }

    public function test_admin_can_create_a_role_with_permissions(): void
    {
        Livewire::test(RoleForm::class)
            ->set('form.name', 'operator-test')
            ->set('form.guard_name', 'web')
            ->set('form.permissions', ['view_any_user', 'view_any_employee'])
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $role = Role::query()->where('name', 'operator-test')->firstOrFail();

        $this->assertTrue($role->hasPermissionTo('view_any_user'));
        $this->assertTrue($role->hasPermissionTo('view_any_employee'));

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'admin',
            'description' => 'Role dibuat',
        ]);
    }

    public function test_admin_can_create_and_update_a_user(): void
    {
        $role = Role::findOrCreate('staff-test', 'web');

        Livewire::test(UserForm::class)
            ->set('form.username', 'user-baru')
            ->set('form.email', 'user-baru@example.test')
            ->set('form.firstname', 'User')
            ->set('form.lastname', 'Baru')
            ->set('form.role_id', $role->id)
            ->set('form.password', 'password-baru')
            ->set('form.password_confirmation', 'password-baru')
            ->set('form.verify_email_now', true)
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $user = User::query()->where('username', 'user-baru')->firstOrFail();

        $this->assertTrue($user->hasRole('staff-test'));
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('password-baru', $user->password));

        Livewire::test(UserForm::class, ['user' => $user])
            ->set('form.firstname', 'User Diubah')
            ->call('save')
            ->assertSet('showPasswordModal', true)
            ->assertHasNoErrors();

        $this->assertSame('User', $user->fresh()->firstname);

        Livewire::test(UserForm::class, ['user' => $user])
            ->set('form.firstname', 'User Diubah')
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('User Diubah', $user->fresh()->firstname);
    }

    public function test_admin_can_create_an_employee(): void
    {
        $department = MasterDepartments::query()->create([
            'name' => 'Bagian Uji',
            'users_id' => $this->admin->id,
        ]);

        $position = MasterEmployeePosition::query()->create([
            'name' => 'Jabatan Uji',
            'users_id' => $this->admin->id,
        ]);

        Livewire::test(EmployeeForm::class)
            ->set('form.nippam', 'EMP-TEST-01')
            ->set('form.name', 'Pegawai Uji')
            ->set('form.work_location_type', 'pusat')
            ->set('form.departments_id', $department->id)
            ->set('form.sub_department_id', '')
            ->set('form.employee_position_id', $position->id)
            ->set('form.users_id', '')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('employees', [
            'nippam' => 'EMP-TEST-01',
            'name' => 'Pegawai Uji',
            'departments_id' => $department->id,
            'employee_position_id' => $position->id,
        ]);
    }

    public function test_admin_can_create_a_master_department(): void
    {
        Livewire::test(DepartmentsIndex::class)
            ->call('openCreate')
            ->set('form.name', 'Bagian Baru')
            ->set('form.desc', 'Keterangan bagian baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('master_departments', [
            'name' => 'Bagian Baru',
            'desc' => 'Keterangan bagian baru',
        ]);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'admin',
            'description' => 'MasterDepartments dibuat',
        ]);
    }

    public function test_admin_can_create_a_user_from_the_employee_form(): void
    {
        $role = Role::findOrCreate('staff-inline', 'web');

        $component = Livewire::test(EmployeeForm::class)
            ->call('openUserModal')
            ->set('userForm.username', 'user-inline')
            ->set('userForm.email', 'user-inline@example.test')
            ->set('userForm.firstname', 'User')
            ->set('userForm.lastname', 'Inline')
            ->set('userForm.role_id', $role->id)
            ->set('userForm.password', 'password-inline')
            ->set('userForm.password_confirmation', 'password-inline')
            ->set('adminPassword', 'password')
            ->call('saveUser')
            ->assertHasNoErrors()
            ->assertSet('showUserModal', false);

        $user = User::query()->where('username', 'user-inline')->firstOrFail();

        $this->assertTrue($user->hasRole('staff-inline'));
        $this->assertTrue(Hash::check('password-inline', $user->password));
        $this->assertSame($user->id, $component->get('form')['users_id']);
    }

    public function test_role_changes_require_the_actor_password(): void
    {
        $target = User::factory()->create();
        $superRole = Role::findOrCreate('super_admin', 'web');

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.role_id', $superRole->id)
            ->call('save')
            ->assertSet('showPasswordModal', true)
            ->assertHasNoErrors();

        $this->assertFalse($target->fresh()->hasRole('super_admin'));

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.role_id', $superRole->id)
            ->set('adminPassword', 'wrong-password')
            ->call('save')
            ->assertHasErrors('adminPassword');

        $this->assertFalse($target->fresh()->hasRole('super_admin'));
    }

    public function test_general_settings_save_opens_password_modal_without_password(): void
    {
        Livewire::test(GeneralSettingsPage::class)
            ->set('form.atk_low_stock_threshold', 9)
            ->call('save')
            ->assertSet('showPasswordModal', true)
            ->assertHasNoErrors();

        $this->assertSame(5, app(GeneralSettings::class)->atk_low_stock_threshold);
    }

    public function test_non_super_admin_cannot_change_roles_or_edit_super_admin(): void
    {
        $actor = User::factory()->create(['password' => 'password']);
        $actor->assignRole(Role::findOrCreate('admin', 'web'));
        $actor->givePermissionTo(['view_any_user', 'update_user']);
        $this->enableTwoFactorFor($actor);

        $target = User::factory()->create();
        $target->assignRole(Role::findOrCreate('staff-target', 'web'));

        $this->actingAs($actor);

        $normalRole = Role::findOrCreate('operator-target', 'web');

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.role_id', $normalRole->id)
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue($target->fresh()->hasRole('operator-target'));

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.role_id', Role::findOrCreate('super_admin', 'web')->id)
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasErrors('form.role_id');

        $this->assertTrue($target->fresh()->hasRole('operator-target'));
        $this->assertFalse($target->fresh()->hasRole('super_admin'));

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(Role::findOrCreate('super_admin', 'web'));

        $this->confirmSensitivePassword();
        $this->get(route('app.admin.users.edit', $superAdmin))->assertForbidden();
    }

    public function test_super_admin_role_cannot_be_edited(): void
    {
        $role = Role::findOrCreate('super_admin', 'web');

        $this->confirmSensitivePassword();
        $this->get(route('app.admin.roles.edit', $role))->assertForbidden();
    }

    public function test_deleted_user_credentials_can_be_reused(): void
    {
        $target = User::factory()->create([
            'username' => 'reusable-user',
            'email' => 'reusable@example.test',
        ]);

        $this->confirmSensitivePassword();

        Livewire::test(UserForm::class, ['user' => $target])
            ->call('deleteUser')
            ->assertRedirect(route('app.admin.users.index'));

        $deleted = User::withTrashed()->findOrFail($target->id);

        $this->assertNotNull($deleted->deleted_at);
        $this->assertNotSame('reusable-user', $deleted->username);

        Livewire::test(UserForm::class)
            ->set('form.username', 'reusable-user')
            ->set('form.email', 'reusable@example.test')
            ->set('form.firstname', 'Reusable')
            ->set('form.lastname', 'User')
            ->set('form.password', 'password-baru')
            ->set('form.password_confirmation', 'password-baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'username' => 'reusable-user',
            'email' => 'reusable@example.test',
            'deleted_at' => null,
        ]);
    }

    public function test_email_verification_link_does_not_verify_an_account(): void
    {
        $user = User::factory()->create([
            'username' => 'belum-verifikasi',
            'email' => 'belum-verifikasi@example.test',
            'email_verified_at' => null,
        ]);

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('app.dashboard'));

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_general_settings_can_update_atk_low_stock_threshold(): void
    {
        Livewire::test(GeneralSettingsPage::class)
            ->set('form.atk_low_stock_threshold', 8)
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(8, app(GeneralSettings::class)->atk_low_stock_threshold);
    }

    public function test_general_settings_logo_upload_is_saved_immediately(): void
    {
        Storage::fake('public');

        Livewire::test(GeneralSettingsPage::class)
            ->set('logoUpload', UploadedFile::fake()->image('logo.png', 64, 64))
            ->assertHasNoErrors()
            ->assertDispatched('brand-logo-updated');

        $logo = app(GeneralSettings::class)->refresh()->brand_logo;

        $this->assertIsString($logo);
        $this->assertStringStartsWith('brand/', $logo);
        Storage::disk('public')->assertExists($logo);
    }

    public function test_activity_logs_require_a_date_before_loading(): void
    {
        Activity::query()->create([
            'log_name' => 'test',
            'description' => 'Aktivitas rahasia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Livewire::test(ActivityLogsIndex::class)
            ->assertSee('Pilih tanggal terlebih dahulu')
            ->assertDontSee('Aktivitas rahasia')
            ->set('date', now()->toDateString())
            ->call('search')
            ->assertSee('Aktivitas rahasia');
    }

    public function test_exception_detail_modal_can_be_opened(): void
    {
        $exception = AppException::query()->create([
            'type' => 'RuntimeException',
            'code' => '500',
            'message' => 'Pesan exception uji',
            'file' => '/app/example.php',
            'line' => 42,
            'trace' => 'trace-uji',
            'method' => 'GET',
            'path' => '/uji',
            'query' => '[]',
            'body' => '[]',
            'cookies' => '[]',
            'headers' => '[]',
            'ip' => '127.0.0.1',
        ]);

        Livewire::test(ExceptionsIndex::class)
            ->call('openView', $exception->id)
            ->assertSee('Exception #'.$exception->id)
            ->assertSee('Pesan exception uji');
    }

    public function test_activity_detail_modal_can_be_opened(): void
    {
        $activity = Activity::query()->create([
            'log_name' => 'test',
            'description' => 'Aktivitas uji',
            'properties' => ['old' => ['name' => 'Lama'], 'attributes' => ['name' => 'Baru']],
        ]);

        Livewire::test(ActivityLogsIndex::class)
            ->call('openView', $activity->id)
            ->assertSee('Detail Log Aktivitas')
            ->assertSee('Aktivitas uji');
    }

    public function test_admin_activity_log_shows_activities_from_all_users(): void
    {
        $other = User::factory()->create(['username' => 'staf-lain']);

        Activity::query()->create([
            'log_name' => 'admin',
            'event' => 'updated',
            'description' => 'Aktivitas admin uji',
            'causer_type' => User::class,
            'causer_id' => $this->admin->id,
        ]);

        Activity::query()->create([
            'log_name' => 'default',
            'event' => 'created',
            'description' => 'Aktivitas staf uji',
            'causer_type' => User::class,
            'causer_id' => $other->id,
        ]);

        Livewire::test(ActivityLogsIndex::class)
            ->set('date', Wib::now()->toDateString())
            ->call('search')
            ->assertSee('Aktivitas admin uji')
            ->assertSee('Aktivitas staf uji')
            ->assertSee($other->name);
    }

    public function test_profile_activity_log_is_labeled_aktivitas_saya_and_only_shows_current_user(): void
    {
        $other = User::factory()->create(['username' => 'staf-lain']);

        Activity::query()->create([
            'log_name' => 'admin',
            'event' => 'updated',
            'description' => 'Aktivitas milik admin',
            'causer_type' => User::class,
            'causer_id' => $this->admin->id,
        ]);

        Activity::query()->create([
            'log_name' => 'default',
            'event' => 'created',
            'description' => 'Aktivitas milik pengguna lain',
            'causer_type' => User::class,
            'causer_id' => $other->id,
        ]);

        $this->get('/app')
            ->assertOk()
            ->assertSee('Aktivitas Saya');

        $this->get('/app/activity-log')
            ->assertOk()
            ->assertSee('Aktivitas Saya')
            ->assertDontSee('Laporan Pekerjaan Pengguna');

        Livewire::test(UserActivityLog::class)
            ->set('start_date', Wib::now()->toDateString())
            ->set('end_date', Wib::now()->toDateString())
            ->call('search')
            ->assertSee('Aktivitas milik admin')
            ->assertDontSee('Aktivitas milik pengguna lain');
    }

    public function test_profile_activity_log_supports_filters_and_pagination(): void
    {
        $now = now();

        for ($i = 1; $i <= 12; $i++) {
            Activity::query()->create([
                'log_name' => 'admin',
                'event' => 'updated',
                'subject_type' => \App\Models\Asset::class,
                'description' => 'Aktivitas halaman '.$i,
                'causer_type' => User::class,
                'causer_id' => $this->admin->id,
                'created_at' => $now->copy()->subMinutes($i),
                'updated_at' => $now->copy()->subMinutes($i),
            ]);
        }

        Activity::query()->create([
            'log_name' => 'default',
            'event' => 'created',
            'subject_type' => \App\Models\Employee::class,
            'description' => 'Aktivitas khusus pegawai',
            'causer_type' => User::class,
            'causer_id' => $this->admin->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Livewire::test(UserActivityLog::class)
            ->set('start_date', Wib::now()->toDateString())
            ->set('end_date', Wib::now()->toDateString())
            ->call('search')
            ->assertSee('Aktivitas khusus pegawai')
            ->assertSee('Aktivitas halaman 1')
            ->assertDontSee('Aktivitas halaman 12')
            ->assertSeeHtml('aria-label="Halaman berikutnya"')
            ->set('q', 'khusus pegawai')
            ->assertSee('Aktivitas khusus pegawai')
            ->assertDontSee('Aktivitas halaman 1')
            ->set('q', '')
            ->set('event', 'created')
            ->assertSee('Aktivitas khusus pegawai')
            ->assertDontSee('Aktivitas halaman 1')
            ->set('event', '')
            ->set('log', 'admin')
            ->assertSee('Aktivitas halaman 1')
            ->assertDontSee('Aktivitas khusus pegawai')
            ->set('log', '')
            ->set('subject', \App\Models\Asset::class)
            ->assertSee('Aktivitas halaman 1')
            ->assertDontSee('Aktivitas khusus pegawai')
            ->call('resetFilters')
            ->assertSet('subject', '')
            ->set('perPage', '25')
            ->assertSee('Aktivitas halaman 12');
    }

    private function seedSettings(): void
    {
        $values = [
            'general.brand_name' => 'Asseta Test',
            'general.brand_logo' => null,
            'general.brand_logoHeight' => '3rem',
            'general.site_active' => true,
            'general.site_favicon' => null,
            'general.atk_low_stock_threshold' => 5,
            'general.site_theme' => [
                'primary' => 'rgb(19, 83, 196)',
                'secondary' => 'rgb(255, 137, 84)',
                'gray' => 'rgb(60, 61, 64)',
                'success' => 'rgb(12, 195, 178)',
                'danger' => 'rgb(199, 29, 81)',
                'info' => 'rgb(113, 12, 195)',
                'warning' => 'rgb(255, 186, 93)',
            ],
            'mail.from_address' => 'no-reply@example.test',
            'mail.from_name' => 'Asseta Test',
            'mail.driver' => 'smtp',
            'mail.host' => null,
            'mail.port' => 587,
            'mail.encryption' => 'tls',
            'mail.username' => null,
            'mail.password' => null,
            'mail.timeout' => null,
            'mail.local_domain' => null,
        ];

        foreach ($values as $key => $value) {
            [$group, $name] = explode('.', $key, 2);

            DB::table('settings')->updateOrInsert(
                ['group' => $group, 'name' => $name],
                [
                    'payload' => json_encode($value),
                    'locked' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }
}
