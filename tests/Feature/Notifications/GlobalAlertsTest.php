<?php

namespace Tests\Feature\Notifications;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class GlobalAlertsTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->grantAppPermissions($this->user);
    }

    public function test_flash_messages_render_once_below_the_navbar(): void
    {
        $response = $this->withSession([
            'status' => 'Pesan status unik',
            'success' => 'Pesan sukses unik',
            'error' => 'Pesan galat unik',
            'warning' => 'Pesan peringatan unik',
            'info' => 'Pesan info unik',
        ])->actingAs($this->user)->get('/app');

        $response->assertOk();

        $html = $response->getContent();
        $headerEnd = strpos($html, '</header>');

        $this->assertNotFalse($headerEnd);

        foreach (['Pesan status unik', 'Pesan sukses unik', 'Pesan galat unik', 'Pesan peringatan unik', 'Pesan info unik'] as $message) {
            $position = strpos($html, $message);

            $this->assertNotFalse($position, 'Pesan tidak ditemukan: '.$message);
            $this->assertGreaterThan($headerEnd, $position, 'Pesan tidak berada di bawah navbar: '.$message);
            $this->assertSame(1, substr_count($html, $message), 'Pesan tampil lebih dari sekali: '.$message);
        }
    }

    public function test_the_alert_area_listens_for_livewire_action_notifications(): void
    {
        $this->actingAs($this->user)
            ->get('/app')
            ->assertOk()
            ->assertSee('app-notification.window', false);
    }

    public function test_an_unread_database_notification_appears_below_the_navbar(): void
    {
        $this->user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\TestNotification',
            'data' => ['message' => 'Notifikasi dashboard unik', 'type' => 'default'],
        ]);

        $response = $this->actingAs($this->user)->get('/app');

        $response->assertOk();

        $html = $response->getContent();
        $headerEnd = strpos($html, '</header>');
        $position = strpos($html, 'Notifikasi dashboard unik');

        $this->assertNotFalse($headerEnd);
        $this->assertNotFalse($position);
        $this->assertGreaterThan($headerEnd, $position);
    }
}
