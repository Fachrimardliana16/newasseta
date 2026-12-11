<?php

namespace Tests\Feature\Security;

use App\Settings\InternalFormSettings;
use App\Support\InternalFormAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class InternalFormExpiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_internal_link_token_is_rejected(): void
    {
        $settings = app(InternalFormSettings::class);
        $token = Str::random(64);

        $settings->complaint_token = $token;
        $settings->complaint_enabled = true;
        $settings->complaint_expires_at = now()->subMinute()->format('Y-m-d H:i:s');
        $settings->save();

        $this->assertFalse(InternalFormAccess::isTokenValid('complaint', $token));

        $settings->complaint_expires_at = now()->addDay()->format('Y-m-d H:i:s');
        $settings->save();

        $this->assertTrue(InternalFormAccess::isTokenValid('complaint', $token));
    }
}
