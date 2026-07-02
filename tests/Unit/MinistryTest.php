<?php

namespace Tests\Unit;

use App\Models\Location;
use App\Models\Ministry;
use Database\Seeders\MinistrySeeder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinistryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a ministry and retrieve its values.
     */
    public function test_ministry_can_be_created_and_attributes_are_cast(): void
    {
        $ministry = Ministry::factory()->create([
            'name' => 'Alabanza',
            'description' => 'Ministerio de alabanza y adoración',
            'schedule_text' => 'los martes y viernes de 10:00 a 12:00',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('ministries', [
            'name' => 'Alabanza',
            'description' => 'Ministerio de alabanza y adoración',
            'schedule_text' => 'los martes y viernes de 10:00 a 12:00',
        ]);

        $this->assertIsBool($ministry->is_active);
        $this->assertTrue($ministry->is_active);
    }

    /**
     * Test relationships are defined on Ministry model.
     */
    public function test_ministry_has_location_relationship(): void
    {
        $ministry = new Ministry;

        $this->assertInstanceOf(BelongsTo::class, $ministry->location());
    }

    /**
     * Test that Ministry can belong to a Location.
     */
    public function test_ministry_belongs_to_location(): void
    {
        $location = Location::factory()->create();
        $ministry = Ministry::factory()->create([
            'location_id' => $location->id,
        ]);

        $this->assertNotNull($ministry->location);
        $this->assertEquals($location->id, $ministry->location->id);
    }

    /**
     * Test that MinistrySeeder successfully populates ministries table.
     */
    public function test_ministry_seeder_populates_ministries(): void
    {
        $this->seed(MinistrySeeder::class);

        $this->assertDatabaseHas('ministries', [
            'name' => 'Peniel Kids (Niños)',
        ]);

        $this->assertDatabaseHas('ministries', [
            'name' => 'Jóvenes Peniel (Youth)',
        ]);

        $this->assertDatabaseHas('ministries', [
            'name' => 'Células en Hogares (Grupos de Conexión)',
        ]);
    }
}
