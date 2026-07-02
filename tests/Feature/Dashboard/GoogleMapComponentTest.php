<?php

namespace Tests\Feature\Dashboard;

use App\Models\Location;
use App\Models\Setting;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class GoogleMapComponentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingsSeeder::class);
    }

    /**
     * Test that the google map component renders fallback when no locations and no API key are provided.
     */
    public function test_component_renders_fallback_with_default_address_when_empty(): void
    {
        Setting::set('google_maps_api_key', '');

        $rendered = Blade::render('<x-google-map />');

        $this->assertStringContainsString('Ubicación de Iglesia Peniel', $rendered);
        $this->assertStringContainsString('Tequisquiapan, Querétaro, México.', $rendered);
    }

    /**
     * Test that the google map component renders fallback with specific location info when locations exist but no API key is set.
     */
    public function test_component_renders_fallback_with_location_info_when_no_api_key(): void
    {
        Setting::set('google_maps_api_key', '');

        $location = Location::factory()->create([
            'name' => 'Sede Especial',
            'address' => 'Dirección Secreta #10',
            'is_active' => true,
        ]);

        $rendered = Blade::render('<x-google-map :locations="$location" />', ['location' => $location]);

        $this->assertStringContainsString('Sede Especial', $rendered);
        $this->assertStringContainsString('Dirección Secreta #10', $rendered);
    }

    /**
     * Test that the map component renders the map container and initialization scripts when API key and locations are present.
     */
    public function test_component_renders_map_canvas_and_scripts_when_api_key_configured(): void
    {
        Setting::set('google_maps_api_key', 'super-secret-key-12345');

        $location = Location::factory()->create([
            'name' => 'Sede Activa',
            'address' => 'Dirección Secreta #10',
            'latitude' => 20.123,
            'longitude' => -99.123,
            'is_active' => true,
        ]);

        $rendered = Blade::render('
            <x-google-map :locations="$location" />
            @stack(\'scripts\')
        ', ['location' => $location]);

        // It should contain a map container with class style or id starting with frontend-map
        $this->assertStringContainsString('id="frontend-map-', $rendered);
        // It should contain the javascript block referencing the normalized locations JSON
        $this->assertStringContainsString('"name":"Sede Activa"', $rendered);
        $this->assertStringContainsString('"lat":20.123', $rendered);
        $this->assertStringContainsString('"lng":-99.123', $rendered);
    }
}
