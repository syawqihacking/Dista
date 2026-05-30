<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPassenger extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'booking_id',
        'passenger_id',
        'seat_number',
    ];

    /**
     * Get the booking.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the passenger.
     */
    public function passenger(): BelongsTo
    {
        return $this->belongsTo(Passenger::class);
    }
}
