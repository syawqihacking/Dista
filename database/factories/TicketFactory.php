<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Passenger;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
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
            'passenger_id' => Passenger::factory(),
            'ticket_code' => Ticket::generateTicketCode(),
            'status' => 'active',
        ];
    }
}
