<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Admin\UserForm;
use App\Livewire\Admin\UsersIndex;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['app.registration_enabled' => true]);
        RateLimiter::clear('app-register:127.0.0.1');

        Role::findOrCreate('staff', 'web');
    }

    public function test_registration_page_is_unavailable_when_disabled(): void
    {
        config(['app.registration_enabled' => false]);

        $this->get(route('app.register'))->assertNotFound();
    }

    public function test_registration_page_is_available_to_guests(): void
    {
        $this->get(route('app.register'))
            ->assertOk()
            ->assertSee('Buat akun baru')
            ->assertSee('Daftar');
    }

    public function test_authenticated_users_are_redirected_away_from_registration(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('app.register'))
            ->assertRedirect(route('app.dashboard'));
    }

    public function test_a_user_can_register_as_an_unverified_staff_account(): void
    {
        Livewire::test(Register::class)
            ->set('formStartedAt', now()->timestamp - 5)
            ->set('firstname', 'Budi')
            ->set('lastname', 'Santoso')
            ->set('username', 'Budi.Santoso')
            ->set('email', 'Budi@Example.test')
            ->set('password', 'rahasia123')
            ->set('passwordConfirmation', 'rahasia123')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.login'));

        $user = User::query()->where('username', 'budi.santoso')->firstOrFail();

        $this->assertSame('budi@example.test', $user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertTrue($user->hasRole('staff'));
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_username_and_email(): void
    {
        User::factory()->create([
            'username' => 'sudah-ada',
            'email' => 'sudah@example.test',
        ]);

        Livewire::test(Register::class)
            ->set('formStartedAt', now()->timestamp - 5)
            ->set('firstname', 'Andi')
            ->set('username', 'sudah-ada')
            ->set('email', 'sudah@example.test')
            ->set('password', 'rahasia123')
            ->set('passwordConfirmation', 'rahasia123')
            ->call('register')
            ->assertHasErrors(['username', 'email']);

        $this->assertSame(1, User::query()->where('username', 'sudah-ada')->count());
    }

    public function test_honeypot_submissions_do_not_create_accounts(): void
    {
        Livewire::test(Register::class)
            ->set('formStartedAt', now()->timestamp - 5)
            ->set('website', 'https://spam.example')
            ->set('firstname', 'Bot')
            ->set('username', 'bot-user')
            ->set('email', 'bot@example.test')
            ->set('password', 'rahasia123')
            ->set('passwordConfirmation', 'rahasia123')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.login'));

        $this->assertDatabaseMissing('users', ['username' => 'bot-user']);
    }

    public function test_registration_attempts_are_rate_limited(): void
    {
        $component = Livewire::test(Register::class);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $component->call('register');
        }

        $component->call('register')->assertHasErrors(['username']);
    }

    public function test_an_unverified_user_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'username' => 'belum-aktif',
            'password' => 'password',
            'email_verified_at' => null,
        ]);

        Livewire::test(Login::class)
            ->set('username', 'belum-aktif')
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['username']);

        $this->assertGuest();
    }

    public function test_only_a_super_admin_can_verify_a_registered_user(): void
    {
        Permission::findOrCreate('view_any_user', 'web');
        Role::findOrCreate('super_admin', 'web');

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_admin');
        $superAdmin->givePermissionTo('view_any_user');

        $pending = User::factory()->create([
            'username' => 'menunggu-verifikasi',
            'email_verified_at' => null,
        ]);

        $this->actingAs($superAdmin);

        Livewire::test(UsersIndex::class)
            ->assertSeeHtml('wire:click="verifyEmail')
            ->call('verifyEmail', $pending->getKey())
            ->assertHasNoErrors();

        $pending->refresh();

        $this->assertNotNull($pending->email_verified_at);
        $this->assertTrue($pending->hasRole('staff'));
    }

    public function test_a_non_super_admin_cannot_verify_users(): void
    {
        Permission::findOrCreate('view_any_user', 'web');
        Permission::findOrCreate('update_user', 'web');

        $admin = User::factory()->create();
        $admin->givePermissionTo(['view_any_user', 'update_user']);

        $pending = User::factory()->create([
            'username' => 'tetap-menunggu',
            'email_verified_at' => null,
        ]);

        $this->actingAs($admin);

        Livewire::test(UsersIndex::class)
            ->assertDontSeeHtml('wire:click="verifyEmail')
            ->call('verifyEmail', $pending->getKey())
            ->assertForbidden();

        $this->assertNull($pending->fresh()->email_verified_at);
    }

    public function test_non_super_admin_cannot_auto_verify_a_user_from_the_admin_form(): void
    {
        Permission::findOrCreate('create_user', 'web');

        $admin = User::factory()->create();
        $admin->givePermissionTo('create_user');

        $role = Role::findOrCreate('staff', 'web');

        $this->actingAs($admin);

        Livewire::test(UserForm::class)
            ->set('form.username', 'dibuat-admin')
            ->set('form.email', 'dibuat-admin@example.test')
            ->set('form.firstname', 'Dibuat')
            ->set('form.lastname', 'Admin')
            ->set('form.role_id', $role->getKey())
            ->set('form.password', 'password-baru')
            ->set('form.password_confirmation', 'password-baru')
            ->set('form.verify_email_now', true)
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull(
            User::query()->where('username', 'dibuat-admin')->firstOrFail()->email_verified_at
        );
    }
}
