<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create([
            'firstname' => 'Nama',
            'lastname' => 'Lama',
            'username' => 'namalama',
        ]);

        $this->actingAs($this->user);
    }

    public function test_profile_page_renders(): void
    {
        $this->get('/app/profile')
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Informasi Profil')
            ->assertSee('Ganti Password');
    }

    public function test_user_can_update_their_own_profile(): void
    {
        Livewire::test(Profile::class)
            ->set('form.firstname', 'Nama')
            ->set('form.lastname', 'Baru')
            ->set('form.username', 'namabaru')
            ->set('form.email', 'baru@example.test')
            ->call('saveProfile')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'firstname' => 'Nama',
            'lastname' => 'Baru',
            'username' => 'namabaru',
            'email' => 'baru@example.test',
        ]);
    }

    public function test_user_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');

        Livewire::test(Profile::class)
            ->set('photo', UploadedFile::fake()->image('avatar.jpg', 300, 300))
            ->call('saveProfile')
            ->assertHasNoErrors();

        $this->assertSame(1, $this->user->fresh()->getMedia('avatars')->count());
    }

    public function test_username_and_email_must_remain_unique(): void
    {
        User::factory()->create([
            'username' => 'sudahdipakai',
            'email' => 'dipakai@example.test',
        ]);

        Livewire::test(Profile::class)
            ->set('form.username', 'sudahdipakai')
            ->set('form.email', 'dipakai@example.test')
            ->call('saveProfile')
            ->assertHasErrors(['form.username', 'form.email']);
    }

    public function test_user_can_change_password_with_the_correct_current_password(): void
    {
        Livewire::test(Profile::class)
            ->set('currentPassword', 'password')
            ->set('newPassword', 'password-baru-123')
            ->set('newPasswordConfirmation', 'password-baru-123')
            ->call('savePassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('password-baru-123', $this->user->fresh()->password));
    }

    public function test_password_change_is_rejected_when_current_password_is_wrong(): void
    {
        Livewire::test(Profile::class)
            ->set('currentPassword', 'password-salah')
            ->set('newPassword', 'password-baru-123')
            ->set('newPasswordConfirmation', 'password-baru-123')
            ->call('savePassword')
            ->assertHasErrors('currentPassword');

        $this->assertTrue(Hash::check('password', $this->user->fresh()->password));
    }

    public function test_password_confirmation_must_match(): void
    {
        Livewire::test(Profile::class)
            ->set('currentPassword', 'password')
            ->set('newPassword', 'password-baru-123')
            ->set('newPasswordConfirmation', 'beda-password')
            ->call('savePassword')
            ->assertHasErrors('newPassword');
    }
}
