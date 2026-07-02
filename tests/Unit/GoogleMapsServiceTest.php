<?php

namespace Tests\Unit;

use App\Services\GoogleMapsService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleMapsServiceTest extends TestCase
{
    /**
     * Test geocoding returns expected lat/lng and formatted address on success.
     */
    public function test_geocode_address_returns_coordinates_on_success(): void
    {
        // Set environment variable for API key
        config(['services.google.maps_key' => 'mock-api-key']);
        putenv('GOOGLE_MAPS_API_KEY=mock-api-key');

        Http::fake([
            'maps.googleapis.com/maps/api/geocode/json*' => Http::response([
                'status' => 'OK',
                'results' => [
                    [
                        'formatted_address' => 'Calle Niños Héroes 15, Centro, 76750 Tequisquiapan, Qro., Mexico',
                        'geometry' => [
                            'location' => [
                                'lat' => 20.522295,
                                'lng' => -99.889392,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $service = new GoogleMapsService;
        $result = $service->geocodeAddress('Calle Niños Héroes 15, Tequisquiapan');

        $this->assertNotNull($result);
        $this->assertEquals(20.522295, $result['lat']);
        $this->assertEquals(-99.889392, $result['lng']);
        $this->assertEquals('Calle Niños Héroes 15, Centro, 76750 Tequisquiapan, Qro., Mexico', $result['formatted_address']);
    }

    /**
     * Test geocoding returns null on failure or empty results.
     */
    public function test_geocode_address_returns_null_on_failure(): void
    {
        putenv('GOOGLE_MAPS_API_KEY=mock-api-key');

        Http::fake([
            'maps.googleapis.com/maps/api/geocode/json*' => Http::response([
                'status' => 'ZERO_RESULTS',
                'results' => [],
            ], 200),
        ]);

        $service = new GoogleMapsService;
        $result = $service->geocodeAddress('Invalid Non Existent Address 999999');

        $this->assertNull($result);
    }

    /**
     * Test geocoding returns null when API key is missing.
     */
    public function test_geocode_address_returns_null_when_api_key_is_missing(): void
    {
        putenv('GOOGLE_MAPS_API_KEY=');

        $service = new GoogleMapsService;
        $result = $service->geocodeAddress('Calle Niños Héroes 15, Tequisquiapan');

        $this->assertNull($result);
    }
}
