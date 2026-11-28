<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_root_url_responds_without_a_server_error(): void
    {
        $response = $this->get('/');

        // The root currently redirects to the panel login; the replacement UI may return 200.
        $this->assertContains($response->getStatusCode(), [200, 302]);
    }
}
