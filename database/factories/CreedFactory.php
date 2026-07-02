<?php

namespace Database\Factories;

use App\Models\Creed;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Creed>
 */
class CreedFactory extends Factory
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
            'short_description' => $this->faker->sentence(10),
            'long_description' => $this->faker->paragraph(4),
            'image_path' => null,
            'is_active' => true,
        ];
    }
}
