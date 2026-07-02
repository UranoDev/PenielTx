<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Ministry;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMinistriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingsSeeder::class);
    }

    /**
     * Test the public ministries page displays active ministries and hides inactive ones.
     */
    public function test_public_ministries_page_displays_active_ministries(): void
    {
        $location = Location::factory()->create(['name' => 'Sede Hermosa']);

        $activeMinistry = Ministry::factory()->create([
            'name' => 'Ministerio de Alabanza Celestial',
            'description' => 'Trayendo el cielo a la tierra.',
            'location_id' => $location->id,
            'schedule_text' => 'todos los domingos a las 10:00',
            'is_active' => true,
        ]);

        $inactiveMinistry = Ministry::factory()->create([
            'name' => 'Grupo Secreto Inactivo',
            'is_active' => false,
        ]);

        $response = $this->get('/ministerios');

        $response->assertStatus(200);
        $response->assertSee('Ministerio de Alabanza Celestial');
        $response->assertSee('Trayendo el cielo a la tierra.');
        $response->assertSee('Sede Hermosa');

        // Should not show inactive ones
        $response->assertDontSee('Grupo Secreto Inactivo');
    }
}
