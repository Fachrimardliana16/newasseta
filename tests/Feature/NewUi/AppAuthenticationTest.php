<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class AppAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_the_new_login_page(): void
    {
        $this->get('/app')->assertRedirect(route('app.login'));
    }

    public function test_the_login_page_renders(): void
    {
        $this->get('/app/login')
            ->assertOk()
            ->assertSee('Masuk ke Asseta')
            ->assertSee('Username');
    }

    public function test_login_page_has_password_toggle_forgot_password_and_registration_link(): void
    {
        $this->get('/app/login')
            ->assertOk()
            ->assertSee('Lupa password?')
            ->assertSee('Tampilkan password')
            ->assertSee('Belum punya akun?')
            ->assertSee(route('app.register'), false);
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get('/app/forgot-password')
            ->assertOk()
            ->assertSee('Lupa password?')
            ->assertSee('Kirim Tautan Reset');
    }

    public function test_reset_password_page_renders(): void
    {
        $this->get('/app/reset-password/test-token?email=test@example.test')
            ->assertOk()
            ->assertSee('Buat password baru');
    }

    public function test_password_reset_link_is_sent_to_a_registered_user(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'reset@example.test']);

        Livewire::test(ForgotPassword::class)
            ->set('email', 'reset@example.test')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('statusMessage', fn ($value) => is_string($value) && $value !== '');

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_a_user_can_reset_their_password_with_a_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@example.test',
            'password' => 'password',
        ]);

        $token = Password::broker()->createToken($user);

        Livewire::test(ResetPassword::class, ['token' => $token])
            ->set('email', $user->email)
            ->set('password', 'password-baru-123')
            ->set('passwordConfirmation', 'password-baru-123')
            ->call('resetPassword')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.login'));

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    public function test_an_unverified_user_is_sent_to_the_verification_notice(): void
    {
        $user = User::factory()->create([
            'email' => 'unverified@example.test',
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get('/app')
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Menunggu verifikasi Super Admin');
    }

    public function test_public_registration_page_is_available(): void
    {
        $this->get('/app/register')
            ->assertOk()
            ->assertSee('Buat akun baru');
    }

    public function test_a_user_can_log_in(): void
    {
        $user = User::factory()->create([
            'username' => 'admin-login',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        Livewire::test(Login::class)
            ->set('username', 'admin-login')
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('app.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_login_uses_username_instead_of_email(): void
    {
        User::factory()->create([
            'username' => 'login-username',
            'email' => 'login-email@example.com',
            'password' => 'password',
        ]);

        Livewire::test(Login::class)
            ->set('username', 'login-email@example.com')
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['username']);

        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'username' => 'admin-login',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        Livewire::test(Login::class)
            ->set('username', 'admin-login')
            ->set('password', 'wrong-password')
            ->call('login')
            ->assertHasErrors(['username']);

        $this->assertGuest();
    }

    public function test_a_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('app.logout'))
            ->assertRedirect(route('app.login'));

        $this->assertGuest();
    }
}
