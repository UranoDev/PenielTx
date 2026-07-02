<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Sermon;
use App\Models\Service;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicResourcesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingsSeeder::class);
    }

    /**
     * Test the public resources page is accessible and displays seeded sermons.
     */
    public function test_public_resources_page_is_accessible_and_shows_sermons(): void
    {
        Sermon::factory()->create([
            'title' => 'El Poder de la Gracia Divina',
            'youtube_video_id' => '78_8g21V_H8',
            'is_active' => true,
        ]);

        $response = $this->get('/recursos');
        $response->assertStatus(200);
        $response->assertSee('El Poder de la Gracia Divina');
        $response->assertSee('78_8g21V_H8');
    }

    /**
     * Test selecting a specific sermon via query parameter loads it correctly.
     */
    public function test_public_resources_page_loads_selected_sermon_by_query_param(): void
    {
        Sermon::factory()->create([
            'title' => 'First Sermon',
            'youtube_video_id' => 'dQw4w9WgXcQ',
            'preached_at' => '2026-07-02',
            'is_active' => true,
        ]);

        Sermon::factory()->create([
            'title' => 'Selected Sermon',
            'youtube_video_id' => '78_8g21V_H8',
            'preached_at' => '2026-07-01',
            'is_active' => true,
        ]);

        // Default loads First Sermon
        $response = $this->get('/recursos');
        $response->assertStatus(200);
        $response->assertSee('First Sermon');
        $response->assertSee('embed/dQw4w9WgXcQ');

        // Loading with ?v=78_8g21V_H8 loads Selected Sermon
        $response = $this->get('/recursos?v=78_8g21V_H8');
        $response->assertStatus(200);
        $response->assertSee('Selected Sermon');
        $response->assertSee('embed/78_8g21V_H8');
    }

    /**
     * Test upcoming activities / services are rendered on the resources page.
     */
    public function test_public_resources_page_shows_upcoming_services_reused_as_events(): void
    {
        $location = Location::factory()->create([
            'name' => 'Sede Principal',
        ]);

        Service::factory()->create([
            'name' => 'Culto Dominical Especial',
            'location_id' => $location->id,
            'schedule_days' => ['Sunday'], // Ensure it has a near upcoming day
            'schedule_time' => '11:00:00',
            'is_active' => true,
        ]);

        $response = $this->get('/recursos');
        $response->assertStatus(200);
        $response->assertSee('Culto Dominical Especial');
        $response->assertSee('Sede Principal');
    }
}
