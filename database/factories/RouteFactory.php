<?php

namespace Database\Factories;

use App\Models\Route;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Route>
 */
class RouteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ports = [
            ['Sumenep', 'SMP'],
            ['Kangean', 'KGN'],
            ['Sapeken', 'SPK'],
            ['Bali', 'DPS'],
            ['Surabaya', 'SUB'],
        ];

        $origin = fake()->randomElement($ports);
        $destination = fake()->randomElement(array_filter($ports, fn ($p) => $p[0] !== $origin[0]));

        return [
            'origin_port' => $origin[0],
            'destination_port' => $destination[0],
            'origin_code' => $origin[1],
            'destination_code' => $destination[1],
            'estimated_duration_minutes' => fake()->numberBetween(180, 720),
            'distance_km' => fake()->randomFloat(2, 50, 500),
            'is_active' => true,
        ];
    }
}
