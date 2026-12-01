<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicStorageFallbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_load_public_disk_files_without_a_storage_symlink(): void
    {
        Storage::fake('public');

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl2nXQAAAAASUVORK5CYII=');
        Storage::disk('public')->put('fuel/receipts/test.png', $png);

        $response = $this->actingAs(User::factory()->create())
            ->get('/storage/fuel/receipts/test.png');

        $response->assertOk();
        $this->assertSame('image/png', $response->headers->get('content-type'));
    }

    public function test_guests_cannot_load_public_disk_files_through_the_fallback(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('fuel/receipts/private.png', 'file');

        $this->get('/storage/fuel/receipts/private.png')
            ->assertRedirect(route('app.login'));
    }
}
