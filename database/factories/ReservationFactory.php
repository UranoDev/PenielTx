<?php

namespace Database\Factories;

use App\Models\CounselingSlot;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        return [
            'counseling_slot_id' => CounselingSlot::factory(),
            'name' => $this->faker->name,
            'email' => $this->faker->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'date' => $this->faker->dateTimeBetween('now', '+14 days')->format('Y-m-d'),
            'status' => 'pending',
            'notes' => $this->faker->sentence,
        ];
    }
}
