<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(15),
            'image_path' => null,
            'location_id' => Location::factory(),
            'schedule_days' => ['Sunday'],
            'schedule_time' => '10:00:00',
            'schedule_end_time' => '12:00:00',
            'is_active' => true,
        ];
    }
}
