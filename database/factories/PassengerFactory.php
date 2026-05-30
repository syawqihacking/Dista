<?php

namespace Database\Factories;

use App\Models\Passenger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Passenger>
 */
class PassengerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'nik' => fake()->numerify('################'),
            'phone' => fake()->phoneNumber(),
            'type' => 'dewasa',
        ];
    }

    /**
     * Indicate the passenger is a child.
     */
    public function child(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'anak',
        ]);
    }
}
