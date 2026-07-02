<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the homepage loads successfully and renders the institutional layout.
     */
    public function test_homepage_renders_institutional_layout_elements(): void
    {
        $response = $this->get('/');

        // Verify status code
        $response->assertStatus(200);

        // Verify layout brand elements
        $response->assertSee('Peniel');
        $response->assertSee('Tequisquiapan');

        // Verify navigation links
        $response->assertSee('Inicio');
        $response->assertSee('¿Quiénes Somos?');
        $response->assertSee('Ministerios');
        $response->assertSee('Recursos');
        $response->assertSee('Donaciones');
        $response->assertSee('Contacto');

        // Verify layout sections & components
        $response->assertSee('Soy Nuevo');
        $response->assertSee('Nuestra Esencia');
        $response->assertSee('Reunión General de Domingo');
        $response->assertSee('Conversa con un Pastor');

        // Verify SEO & metadata (14-09)
        $response->assertSee('meta name="description"', false);
        $response->assertSee('meta property="og:title"', false);
        $response->assertSee('meta property="og:description"', false);
        $response->assertSee('meta property="og:type"', false);
    }
}
