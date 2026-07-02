<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'position' => $this->faker->jobTitle(),
            'photo_path' => null,
            'bio' => $this->faker->paragraph(3),
            'sort_order' => $this->faker->numberBetween(0, 50),
            'tag' => $this->faker->word(),
            'is_active' => true,
        ];
    }
}
