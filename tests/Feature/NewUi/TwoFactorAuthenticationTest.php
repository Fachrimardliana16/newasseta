<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\TwoFactorChallenge;
use App\Livewire\Auth\TwoFactorSetup;
use App\Models\User;
use App\Support\TwoFactorAuth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Role::findOrCreate('super_admin', 'web');
    }

    public function test_super_admin_without_two_factor_is_sent_to_setup_after_login(): void
    {
        $admin = $this->admin();

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('app.two-factor.setup'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_role_is_not_forced_to_setup_two_factor(): void
    {
        $admin = User::factory()->create([
            'password' => 'password',
        ]);
        $admin->assignRole(Role::findOrCreate('admin', 'web'));

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('app.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_super_admin_with_two_factor_receives_a_challenge_instead_of_a_session(): void
    {
        $admin = $this->admin();
        $this->enableTwoFactor($admin);

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('app.two-factor.challenge'));

        $this->assertGuest();
    }

    public function test_valid_totp_code_completes_login(): void
    {
        $admin = $this->admin();
        $secret = $this->enableTwoFactor($admin);

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login');

        Livewire::test(TwoFactorChallenge::class)
            ->set('code', TwoFactorAuth::codeAt($secret))
            ->call('verify')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/app/profile')->assertOk();
    }

    public function test_invalid_totp_code_is_rejected(): void
    {
        $admin = $this->admin();
        $secret = $this->enableTwoFactor($admin);
        $valid = TwoFactorAuth::codeAt($secret);
        $invalid = str_pad((string) (((int) $valid + 1) % 1000000), 6, '0', STR_PAD_LEFT);

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login');

        Livewire::test(TwoFactorChallenge::class)
            ->set('code', $invalid)
            ->call('verify')
            ->assertHasErrors('code');

        $this->assertGuest();
    }

    public function test_totp_accepts_small_clock_drift(): void
    {
        $secret = TwoFactorAuth::generateSecret();

        $this->assertTrue(TwoFactorAuth::verify($secret, TwoFactorAuth::codeAt($secret, time() - 60)));
        $this->assertTrue(TwoFactorAuth::verify($secret, TwoFactorAuth::codeAt($secret, time() + 60)));
        $this->assertFalse(TwoFactorAuth::verify($secret, TwoFactorAuth::codeAt($secret, time() - 180)));
    }

    public function test_recovery_code_can_be_used_once(): void
    {
        $admin = $this->admin();
        $this->enableTwoFactor($admin, ['RECOVERY01']);

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login');

        Livewire::test(TwoFactorChallenge::class)
            ->set('recoveryMode', true)
            ->set('code', 'RECOVERY01')
            ->call('verify')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($admin);
        $this->assertSame([], $admin->refresh()->twoFactorRecoveryCodes());
    }

    public function test_super_admin_must_setup_two_factor_before_reaching_the_app(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/app')
            ->assertRedirect(route('app.two-factor.setup'));
    }

    public function test_setup_confirms_and_stores_encrypted_secret(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin);

        $component = Livewire::test(TwoFactorSetup::class);
        $secret = $component->get('secret');

        $component
            ->set('code', TwoFactorAuth::codeAt($secret))
            ->call('confirm')
            ->assertHasNoErrors();

        $admin->refresh();

        $this->assertTrue($admin->hasEnabledTwoFactorAuthentication());
        $this->assertNotSame($secret, $admin->getRawOriginal('two_factor_secret'));
        $this->assertCount(8, $admin->twoFactorRecoveryCodes());
    }

    private function admin(): User
    {
        $admin = User::factory()->create([
            'password' => 'password',
        ]);

        $admin->assignRole('super_admin');

        return $admin;
    }

    /**
     * @param  array<int, string>  $recoveryCodes
     */
    private function enableTwoFactor(User $admin, array $recoveryCodes = ['RECOVERY01']): string
    {
        $secret = TwoFactorAuth::generateSecret();

        $admin->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recoveryCodes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        return $secret;
    }
}
