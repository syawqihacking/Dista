<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'method' => fake()->randomElement(['bank_transfer', 'ewallet', 'qris']),
            'bank_name' => fake()->randomElement(['BCA', 'BRI', 'BNI', 'Mandiri']),
            'account_number' => fake()->numerify('##########'),
            'account_name' => fake()->name(),
            'amount' => fake()->numberBetween(90000, 500000),
            'status' => 'pending',
        ];
    }

    /**
     * Indicate the payment is verified.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'verified',
            'verified_at' => now(),
        ]);
    }
}
