<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_content_security_policy_allows_google_fonts(): void
    {
        $this->withoutVite();

        $response = $this->get('/app/login');

        $response->assertOk();

        $policy = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString('https://fonts.googleapis.com', $policy);
        $this->assertStringContainsString('https://fonts.gstatic.com', $policy);
    }
}
