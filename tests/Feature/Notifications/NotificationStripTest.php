<?php

namespace Tests\Feature\Notifications;

use App\Livewire\Notifications\NotificationStrip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationStripTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    private function notifyUser(User $user, string $message, array $overrides = []): DatabaseNotification
    {
        return $user->notifications()->create(array_merge([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\TestNotification',
            'data' => ['message' => $message, 'type' => 'default'],
            'read_at' => null,
        ], $overrides));
    }

    public function test_only_the_three_newest_unread_notifications_are_shown(): void
    {
        $oldest = $this->notifyUser($this->user, 'Notifikasi paling lama');
        $middle = $this->notifyUser($this->user, 'Notifikasi ketiga');
        $second = $this->notifyUser($this->user, 'Notifikasi kedua');
        $newest = $this->notifyUser($this->user, 'Notifikasi terbaru');

        foreach ([[$oldest, 4], [$middle, 3], [$second, 2], [$newest, 1]] as [$notification, $minutes]) {
            DB::table('notifications')
                ->where('id', $notification->id)
                ->update(['created_at' => now()->subMinutes($minutes)]);
        }

        Livewire::test(NotificationStrip::class)
            ->assertSee('4 notifikasi belum dibaca')
            ->assertSee('Notifikasi terbaru')
            ->assertSee('Notifikasi kedua')
            ->assertSee('Notifikasi ketiga')
            ->assertDontSee('Notifikasi paling lama');
    }

    public function test_a_notification_can_be_marked_as_read(): void
    {
        $notification = $this->notifyUser($this->user, 'Notifikasi untuk dibaca');

        Livewire::test(NotificationStrip::class)
            ->assertSee('1 notifikasi belum dibaca')
            ->call('markAsRead', $notification->id)
            ->assertDontSee('notifikasi belum dibaca');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_all_notifications_can_be_marked_as_read(): void
    {
        $first = $this->notifyUser($this->user, 'Notifikasi satu');
        $second = $this->notifyUser($this->user, 'Notifikasi dua');

        Livewire::test(NotificationStrip::class)
            ->call('markAllAsRead')
            ->assertDontSee('notifikasi belum dibaca');

        $this->assertNotNull($first->fresh()->read_at);
        $this->assertNotNull($second->fresh()->read_at);
    }

    public function test_notifications_of_other_users_are_not_shown(): void
    {
        $other = User::factory()->create();
        $this->notifyUser($other, 'Notifikasi milik orang lain');

        Livewire::test(NotificationStrip::class)
            ->assertDontSee('Notifikasi milik orang lain')
            ->assertDontSee('notifikasi belum dibaca');
    }

    public function test_only_safe_urls_are_rendered_as_links(): void
    {
        $this->notifyUser($this->user, 'Notifikasi dengan tautan aman', [
            'data' => ['message' => 'Notifikasi dengan tautan aman', 'url' => '/app/assets', 'type' => 'default'],
        ]);
        $this->notifyUser($this->user, 'Notifikasi dengan tautan luar', [
            'data' => ['message' => 'Notifikasi dengan tautan luar', 'url' => 'https://evil.example/phish', 'type' => 'default'],
        ]);
        $this->notifyUser($this->user, 'Notifikasi dengan tautan protokol relatif', [
            'data' => ['message' => 'Notifikasi dengan tautan protokol relatif', 'url' => '//evil.example/phish', 'type' => 'default'],
        ]);

        Livewire::test(NotificationStrip::class)
            ->assertSeeHtml('href="/app/assets"')
            ->assertDontSeeHtml('href="https://evil.example')
            ->assertDontSeeHtml('href="//evil.example');
    }

    public function test_a_same_host_absolute_url_is_rendered_as_a_link(): void
    {
        $this->notifyUser($this->user, 'Notifikasi host sama', [
            'data' => ['message' => 'Notifikasi host sama', 'url' => url('/app/assets'), 'type' => 'default'],
        ]);

        Livewire::test(NotificationStrip::class)
            ->assertSeeHtml('href="'.e(url('/app/assets')).'"');
    }
}
