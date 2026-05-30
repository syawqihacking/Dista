<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ticketClass = fake()->randomElement(['ekonomi', 'bisnis', 'vip']);
        $passengerCount = fake()->numberBetween(1, 4);
        $basePrice = fake()->randomElement([90000, 100000, 125000, 150000]);
        $subtotal = $basePrice * $passengerCount;
        $serviceFee = 15000;

        return [
            'booking_code' => Booking::generateBookingCode(),
            'user_id' => User::factory(),
            'schedule_id' => Schedule::factory(),
            'ticket_class' => $ticketClass,
            'passenger_count' => $passengerCount,
            'subtotal' => $subtotal,
            'service_fee' => $serviceFee,
            'total_amount' => $subtotal + $serviceFee,
            'status' => 'pending',
            'expires_at' => now()->addHours(24),
        ];
    }

    /**
     * Indicate the booking is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
        ]);
    }

    /**
     * Indicate the booking is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}
