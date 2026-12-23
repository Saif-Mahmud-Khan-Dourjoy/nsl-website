<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_layout(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<title>Neural Soft | AI Powered Enterprise Software Solution</title>', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('aria-label="Main"', false)
            ->assertSee('Start a Project')
            ->assertSee('Let&rsquo;s build the', false)
            ->assertSee('&copy; '.now()->year.' Neural Soft', false)
            ->assertSee('mailto:'.config('site.email'), false);
    }

    public function test_home_page_has_exactly_one_h1(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_site_config_is_read_from_env(): void
    {
        config(['site.email' => 'test@example.com']);

        $this->get('/')->assertSee('mailto:test@example.com', false);
    }

    public function test_app_runs_on_dhaka_time(): void
    {
        $this->assertSame('Asia/Dhaka', config('app.timezone'));
        $this->assertSame('Asia/Dhaka', now()->timezoneName);
    }

    public function test_hero_has_both_orbits_and_a_star_layer(): void
    {
        // The stars themselves are drawn by js/components/starfield.js along these two outlines.
        $this->get('/')
            ->assertOk()
            ->assertSee('x-data="starfield"', false)
            ->assertSee('data-ring="outer"', false)
            ->assertSee('data-ring="inner"', false)
            ->assertSee('x-ref="stars"', false);
    }
}
