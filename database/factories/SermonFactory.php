<?php

namespace Database\Factories;

use App\Models\Sermon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sermon>
 */
class SermonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'youtube_video_id' => 'dQw4w9WgXcQ', // Default classic video id for testing
            'preached_at' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'passage' => 'Juan 3:16',
            'series' => $this->faker->word().' de Fe',
            'speaker' => 'Pr. '.$this->faker->name(),
            'is_active' => true,
        ];
    }
}
