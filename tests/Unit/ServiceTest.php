<?php

namespace Tests\Unit;

use App\Models\Location;
use App\Models\Service;
use Carbon\Carbon;
use Database\Seeders\LocationSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a service and retrieve its values.
     */
    public function test_service_can_be_created_and_attributes_are_cast(): void
    {
        $location = Location::factory()->create();

        $service = Service::factory()->create([
            'name' => 'Servicio de Celebración',
            'location_id' => $location->id,
            'schedule_days' => ['Sunday'],
            'schedule_time' => '11:00:00',
            'schedule_end_time' => '13:00:00',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('services', [
            'name' => 'Servicio de Celebración',
            'location_id' => $location->id,
        ]);

        $this->assertIsArray($service->schedule_days);
        $this->assertEquals(['Sunday'], $service->schedule_days);
        $this->assertTrue($service->is_active);
    }

    /**
     * Test service location relationship.
     */
    public function test_service_belongs_to_location(): void
    {
        $service = Service::factory()->create();

        $this->assertInstanceOf(Location::class, $service->location);
    }

    /**
     * Test calculation of next occurrence of a service.
     */
    public function test_get_next_occurrence_calculation(): void
    {
        // Define service on Tuesday and Friday, from 10:00 to 12:00
        $service = Service::factory()->make([
            'schedule_days' => ['Tuesday', 'Friday'],
            'schedule_time' => '10:00:00',
            'schedule_end_time' => '12:00:00',
        ]);

        // Case A: Today is Friday June 26, 2026 at 10:00 AM (during service)
        // Next occurrence should be today, Friday June 26, 2026 (since it ends at 12:00)
        $fromA = Carbon::parse('2026-06-26 10:00:00'); // This is a Friday
        $nextA = $service->getNextOccurrence($fromA);

        $this->assertNotNull($nextA);
        $this->assertEquals('2026-06-26 10:00:00', $nextA->toDateTimeString());

        // Case B: Today is Friday June 26, 2026 at 20:00 PM (after service has ended)
        // Next occurrence should be Tuesday June 30, 2026 at 10:00 AM
        $fromB = Carbon::parse('2026-06-26 20:00:00');
        $nextB = $service->getNextOccurrence($fromB);

        $this->assertNotNull($nextB);
        $this->assertEquals('2026-06-30 10:00:00', $nextB->toDateTimeString());

        // Case C: Today is Monday June 22, 2026 at 09:00 AM
        // Next occurrence should be Tuesday June 23, 2026 at 10:00 AM
        $fromC = Carbon::parse('2026-06-22 09:00:00'); // This is a Monday
        $nextC = $service->getNextOccurrence($fromC);

        $this->assertNotNull($nextC);
        $this->assertEquals('2026-06-23 10:00:00', $nextC->toDateTimeString());
    }

    /**
     * Test that ServiceSeeder successfully populates services.
     */
    public function test_service_seeder_populates_services(): void
    {
        $this->seed(LocationSeeder::class);
        $this->seed(ServiceSeeder::class);

        $this->assertDatabaseHas('services', [
            'name' => 'Servicio Familiar de Celebración',
        ]);

        $this->assertDatabaseHas('services', [
            'name' => 'Reunión de Oración y Milagros',
        ]);

        $this->assertDatabaseHas('services', [
            'name' => 'Estudio Bíblico y Comunión',
        ]);
    }
}
