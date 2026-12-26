<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\ExportProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class ExportProgressTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    public function test_progress_tracks_per_item_updates(): void
    {
        $key = 'test-progress-'.uniqid();

        ExportProgress::start($key, 10, 'Menyiapkan…');
        ExportProgress::advance($key, 3, 'Membuat halaman 3/10…');

        $progress = ExportProgress::get($key);

        $this->assertSame(3, $progress['done']);
        $this->assertSame(10, $progress['total']);
        $this->assertSame(30, $progress['percent']);
        $this->assertSame('Membuat halaman 3/10…', $progress['stage']);

        ExportProgress::finish($key, 'Selesai');

        $this->assertSame(100, ExportProgress::get($key)['percent']);

        ExportProgress::forget($key);

        $this->assertNull(ExportProgress::get($key));
    }

    public function test_progress_endpoint_returns_the_tracked_state(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $this->grantAppPermissions($user);

        $key = 'test-endpoint-'.uniqid();

        ExportProgress::start($key, 10);
        ExportProgress::advance($key, 4);

        $this->actingAs($user)
            ->getJson(route('export.progress', ['key' => $key]))
            ->assertOk()
            ->assertJson([
                'done' => 4,
                'total' => 10,
                'percent' => 40,
            ]);

        ExportProgress::forget($key);
    }
}
