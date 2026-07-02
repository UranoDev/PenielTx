<?php

namespace Database\Factories;

use App\Models\CounselingSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

class CounselingSlotFactory extends Factory
{
    protected $model = CounselingSlot::class;

    public function definition(): array
    {
        return [
            'day_of_week' => $this->faker->randomElement(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'max_appointments' => 1,
            'is_active' => true,
        ];
    }
}
