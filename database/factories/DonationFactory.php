<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'amount' => $this->faker->randomFloat(2, 50, 2000),
            'currency' => 'mxn',
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed']),
            'stripe_session_id' => 'cs_test_' . $this->faker->uuid(),
            'donor_name' => $this->faker->name(),
            'donor_email' => $this->faker->safeEmail(),
            'comment' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * State for completed donation.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }
}
