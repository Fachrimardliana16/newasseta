<?php

namespace Tests\Feature;

use App\Livewire\ManualBook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ManualBookTest extends TestCase
{
    use RefreshDatabase;

    public function test_any_authenticated_user_can_open_the_manual_book(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('app.manual'))
            ->assertOk()
            ->assertSee('Manual Book')
            ->assertSee('ASSETA')
            ->assertSee('Agenda &amp; Kegiatan', false)
            ->assertSee('Manajemen Aset')
            ->assertSee('Troubleshooting')
            ->assertSee('Glosarium')
            ->assertSee('Panduan Role')
            ->assertSee('Pengguna Biasa')
            ->assertSee('Laporan Stok ATK')
            ->assertSee('Menu Navigasi Role')
            ->assertSee('Scan Aset');
    }

    public function test_manual_book_has_distinct_guides_for_super_admin_admin_and_regular_user(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('app.manual'))
            ->assertOk()
            ->assertSee('Rutinitas Pengguna Biasa')
            ->assertDontSee('7.1 Registrasi &amp; Verifikasi Pengguna', false)
            ->assertDontSee('Audit Log, Exception &amp; Pengawasan Internal', false);

        Livewire::actingAs($user)
            ->test(ManualBook::class)
            ->assertSet('audience', 'user')
            ->call('setAudience', 'admin')
            ->assertSet('audience', 'admin')
            ->assertSee('Rutinitas Admin')
            ->assertSee('Tidak dapat membuka Panel Admin')
            ->assertDontSee('7.3 Role, Permission &amp; Menu Navigasi Role', false)
            ->assertDontSee('Rutinitas Pengguna Biasa');

        Livewire::actingAs($user)
            ->test(ManualBook::class)
            ->call('setAudience', 'super_admin')
            ->assertSet('audience', 'super_admin')
            ->assertSee('Rutinitas &amp; checklist Super Admin', false)
            ->assertSee('Catatan pengembangan')
            ->assertDontSee('Rutinitas Admin');

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(Role::findOrCreate('super_admin', 'web'));
        $this->enableTwoFactorFor($superAdmin);

        $this->actingAs($superAdmin)
            ->get(route('app.manual'))
            ->assertOk()
            ->assertSee('Rutinitas &amp; checklist Super Admin', false);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('app.manual'))->assertRedirect(route('app.login'));
    }
}
