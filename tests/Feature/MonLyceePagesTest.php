<?php

namespace Tests\Feature;

use Tests\TestCase;

class MonLyceePagesTest extends TestCase
{
    public function test_the_three_pages_render_with_the_shared_layout(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Apprendre.')
            ->assertSee('À propos')
            ->assertSee('Contact');

        $this->get('/a-propos')
            ->assertOk()
            ->assertSee('Un lieu pour apprendre')
            ->assertSee('À propos');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Une question ?')
            ->assertSee('contact@lycee-demo.example');
    }

    public function test_the_health_route_returns_json(): void
    {
        $this->getJson('/health')
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);
    }
}
