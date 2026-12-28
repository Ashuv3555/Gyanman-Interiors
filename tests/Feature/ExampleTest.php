<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_all_frontend_pages_render(): void
    {
        foreach (['/', '/about', '/services', '/projects', '/process', '/contact'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_sitemap_and_robots_are_accessible(): void
    {
        $this->get('/sitemap.xml')->assertStatus(200);
        $this->get('/robots.txt')->assertStatus(200);
    }
}
