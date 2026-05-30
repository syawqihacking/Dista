<?php

namespace Database\Factories;

use App\Models\Ship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ship>
 */
class ShipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['KM Sabuk Nusantara', 'KM Sangke Palang', 'SB Bahari Express', 'KM Dharma Lautan']).' '.fake()->numberBetween(1, 99),
            'type' => fake()->randomElement(['Ferry', 'Speedboat']),
            'capacity_economy' => fake()->numberBetween(100, 300),
            'capacity_business' => fake()->numberBetween(20, 80),
            'capacity_vip' => fake()->numberBetween(0, 30),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the ship is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
