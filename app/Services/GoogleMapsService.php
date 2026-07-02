<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class GoogleMapsService
{
    protected string $apiKey;

    protected string $baseUrl = 'https://maps.googleapis.com/maps/api/geocode';

    public function __construct()
    {
        $this->apiKey = env('GOOGLE_MAPS_API_KEY') ?: '';

        if (empty($this->apiKey) && Schema::hasTable('settings')) {
            $this->apiKey = setting('google_maps_api_key', '');
        }
    }

    /**
     * Geocode an address using Google Maps Geocoding API.
     * Returns an array with latitude, longitude, and formatted address, or null if failed.
     *
     * @return array{lat: float, lng: float, formatted_address: string}|null
     */
    public function geocodeAddress(string $address): ?array
    {
        if (empty($this->apiKey)) {
            // Log warning or return null when API key is missing
            Log::warning('Google Maps API key is empty. Geocoding skipped.');

            return null;
        }

        $response = Http::get("{$this->baseUrl}/json", [
            'address' => $address,
            'key' => $this->apiKey,
        ]);

        if ($response->successful() && $response->json('status') === 'OK') {
            $result = $response->json('results.0');
            if ($result) {
                return [
                    'lat' => (float) data_get($result, 'geometry.location.lat'),
                    'lng' => (float) data_get($result, 'geometry.location.lng'),
                    'formatted_address' => (string) data_get($result, 'formatted_address'),
                ];
            }
        }

        return null;
    }
}
