<?php

namespace Database\Factories;

use App\Models\Route;
use App\Models\Schedule;
use App\Models\Ship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ship = Ship::inRandomOrder()->first() ?? Ship::factory()->create();
        $route = Route::inRandomOrder()->first() ?? Route::factory()->create();

        $priceEconomy = fake()->randomElement([85000, 90000, 95000, 100000, 110000, 125000, 150000]);

        return [
            'ship_id' => $ship->id,
            'route_id' => $route->id,
            'departure_date' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'departure_time' => fake()->randomElement(['06:00', '08:00', '09:00', '10:00', '14:00', '16:00']),
            'arrival_time' => fake()->randomElement(['12:00', '14:00', '15:30', '16:00', '20:00', '22:00']),
            'price_economy' => $priceEconomy,
            'price_business' => $priceEconomy * 1.6,
            'price_vip' => $priceEconomy * 2.8,
            'available_economy' => $ship->capacity_economy,
            'available_business' => $ship->capacity_business,
            'available_vip' => $ship->capacity_vip,
            'status' => 'aktif',
        ];
    }
}
