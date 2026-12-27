<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_security_headers(): void
    {
        $this->seed();
        Cache::forget('landing_content_v1');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Titip Kodingnya,');
        $response->assertSee('Beres Tugasnya!');
        $response->assertSee('FotoKitaPhotobooth');
        $response->assertSee('Karsa Nirmala');
        $response->assertSee('EmoARC');
        $response->assertSee('Hashi Abyadh');
        $response->assertSee('Gayatama 5 International Web Technology Competition');

        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeaderMissing('X-Powered-By');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringNotContainsString('unsafe-eval', $csp);
    }

    public function test_sitemap_endpoint_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<urlset', false);
    }

    public function test_oversized_payload_and_malformed_json_are_rejected(): void
    {
        $oversized = str_repeat('a', 70000);
        $this->call('POST', '/', [], [], [], ['CONTENT_LENGTH' => strlen($oversized)], $oversized)
            ->assertStatus(413);

        $this->call(
            'POST',
            '/',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            '{"broken":'
        )->assertStatus(400);
    }

    public function test_trace_method_is_blocked(): void
    {
        $this->call('TRACE', '/')->assertStatus(405);
    }
}
