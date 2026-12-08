<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Glosarium');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('app.manual'))->assertRedirect(route('app.login'));
    }
}
