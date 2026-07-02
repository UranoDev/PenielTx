<?php

namespace Tests\Unit;

use App\Models\Location;
use Database\Seeders\LocationSeeder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a location and retrieve its values.
     */
    public function test_location_can_be_created_and_attributes_are_cast(): void
    {
        $location = Location::factory()->create([
            'name' => 'Main Sanctuary',
            'address' => '123 Blessing St, Hope City',
            'latitude' => 19.432608,
            'longitude' => -99.133208,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('locations', [
            'name' => 'Main Sanctuary',
            'address' => '123 Blessing St, Hope City',
        ]);

        $this->assertIsFloat($location->latitude);
        $this->assertIsFloat($location->longitude);
        $this->assertIsBool($location->is_active);

        $this->assertEquals(19.432608, $location->latitude);
        $this->assertEquals(-99.133208, $location->longitude);
        $this->assertTrue($location->is_active);
    }

    /**
     * Test relationships are defined on Location model.
     */
    public function test_location_has_services_and_ministries_relationships(): void
    {
        $location = new Location;

        $this->assertInstanceOf(HasMany::class, $location->services());
        $this->assertInstanceOf(HasMany::class, $location->ministries());
    }

    /**
     * Test that LocationSeeder successfully populates locations table.
     */
    public function test_location_seeder_populates_locations(): void
    {
        $this->seed(LocationSeeder::class);

        $this->assertDatabaseHas('locations', [
            'name' => 'Sede Principal Tequisquiapan',
        ]);

        $this->assertDatabaseHas('locations', [
            'name' => 'Extensión San Juan del Río',
        ]);
    }
}
