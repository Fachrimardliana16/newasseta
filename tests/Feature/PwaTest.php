<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_ships_pwa_install_guidance_and_manifest_metadata(): void
    {
        $this->get('/app/login')
            ->assertOk()
            ->assertSee('pwa-install-banner', false)
            ->assertSee('Cara pasang di iPhone / iPad (Safari):')
            ->assertSee('Tambahkan ke Layar Utama')
            ->assertSee('pwa-install-ios-nonsafari', false)
            ->assertSee('apple-touch-icon', false)
            ->assertSee('manifest.webmanifest', false);

        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);

        $this->assertIsArray($manifest);
        $this->assertSame('/app', $manifest['start_url'] ?? null);
        $this->assertSame('standalone', $manifest['display'] ?? null);
        $this->assertContains('standalone', $manifest['display_override'] ?? []);
        $this->assertNotEmpty($manifest['icons'] ?? []);
    }

    public function test_authenticated_layout_offers_install_app_entry(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('super_admin', 'web'));
        $this->enableTwoFactorFor($user);

        $this->actingAs($user)
            ->get('/app')
            ->assertOk()
            ->assertSee('Pasang Aplikasi');
    }
}
