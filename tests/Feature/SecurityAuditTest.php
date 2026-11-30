<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_csrf_protection_token_is_present_on_forms()
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('csrf-token', false);
    }

    public function test_xss_inputs_are_escaped_in_views()
    {
        $response = $this->get(route('booking.lookup', ['keyword' => '<script>alert("xss")</script>']));
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&amp;quot;xss&amp;quot;');
    }
}
