<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\Creed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicQuienesSomosTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the /quienes-somos route renders successfully.
     */
    public function test_quienes_somos_page_renders_successfully(): void
    {
        // Seed some data
        $creed = Creed::factory()->create([
            'name' => 'La Divina Trinidad',
            'short_description' => 'Un solo Dios manifestado en tres personas.',
            'is_active' => true,
        ]);

        $teamMember = TeamMember::factory()->create([
            'name' => 'Pastor Esteban',
            'position' => 'Pastor Principal',
            'is_active' => true,
        ]);

        $response = $this->get('/quienes-somos');

        $response->assertStatus(200);
        $response->assertSee('¿Quiénes Somos?');
        $response->assertSee('Nuestra Misión');
        $response->assertSee('La Divina Trinidad');
        $response->assertSee('Pastor Esteban');
    }
}
