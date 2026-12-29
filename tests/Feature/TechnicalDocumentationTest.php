<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\NavigationMenu;
use App\Support\TechnicalFaq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class TechnicalDocumentationTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function superAdmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('super_admin', 'web'));
        $this->grantAppPermissions($user);
        $this->enableTwoFactorFor($user);

        return $user;
    }

    public function test_super_admin_can_open_technical_documentation(): void
    {
        $this->actingAs($this->superAdmin())
            ->get(route('app.technical-documentation'))
            ->assertOk()
            ->assertSee('Technical Documentation')
            ->assertSee('Khusus Super Admin')
            ->assertSee('Arsitektur Aplikasi')
            ->assertSee('Basis Data')
            ->assertSee('PasswordConfirmation')
            ->assertSee('Deployment')
            ->assertSee('Troubleshooting Teknis')
            ->assertSee('Laravel')
            ->assertSee('FAQ Lengkap Sistem ASSETA')
            ->assertSee('Berapa lama konfirmasi password berlaku')
            ->assertSee('Kenapa saldo bisa berbeda setelah edit atau delete')
            ->assertSee('161 pertanyaan dan jawaban teknis');
    }

    public function test_faq_content_covers_all_groups_without_empty_entries(): void
    {
        $groups = TechnicalFaq::groups();

        $this->assertGreaterThanOrEqual(15, count($groups));

        $total = 0;

        foreach ($groups as $group) {
            $this->assertNotEmpty($group['id']);
            $this->assertNotEmpty($group['title']);
            $this->assertNotEmpty($group['description']);
            $this->assertNotEmpty($group['items']);

            foreach ($group['items'] as $item) {
                $this->assertNotEmpty(trim($item['q']));
                $this->assertNotEmpty(trim($item['a']));
                $total++;
            }
        }

        $this->assertGreaterThanOrEqual(150, $total);
    }

    public function test_non_super_admin_cannot_open_technical_documentation(): void
    {
        $regular = User::factory()->create();
        $this->grantAppPermissions($regular);
        $this->enableTwoFactorFor($regular);

        $this->actingAs($regular)
            ->get(route('app.technical-documentation'))
            ->assertForbidden();

        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin', 'web'));
        $this->grantAppPermissions($admin);
        $this->enableTwoFactorFor($admin);

        $this->actingAs($admin)
            ->get(route('app.technical-documentation'))
            ->assertForbidden();
    }

    public function test_guests_are_redirected_to_login_for_technical_documentation(): void
    {
        $this->get(route('app.technical-documentation'))->assertRedirect(route('app.login'));
    }

    public function test_profile_menu_shows_technical_documentation_only_for_super_admin(): void
    {
        $this->actingAs($this->superAdmin())
            ->get('/app')
            ->assertOk()
            ->assertSee(route('app.manual'), false)
            ->assertSee(route('app.technical-documentation'), false);

        $regular = User::factory()->create();
        $this->grantAppPermissions($regular);
        $this->enableTwoFactorFor($regular);

        $this->actingAs($regular)
            ->get('/app')
            ->assertOk()
            ->assertSee(route('app.manual'), false)
            ->assertDontSee(route('app.technical-documentation'), false);
    }

    public function test_admin_panel_navigation_no_longer_contains_documentation_items(): void
    {
        $adminGroups = NavigationMenu::adminGroups();
        $labels = [];
        $keys = [];

        foreach ($adminGroups as $group) {
            foreach ($group['items'] as $item) {
                $labels[] = $item['label'];
                $keys[] = NavigationMenu::itemKey($item);
            }
        }

        $this->assertNotContains('Dokumen Aplikasi', array_column($adminGroups, 'label'));
        $this->assertNotContains('Manual Book', $labels);
        $this->assertNotContains('Technical Documentation', $labels);
        $this->assertNotContains('app.manual', $keys);
        $this->assertStringNotContainsString('docs.google.com', implode(' ', $keys));
        $this->assertContains('Kembali ke Aplikasi', $labels);
    }
}
