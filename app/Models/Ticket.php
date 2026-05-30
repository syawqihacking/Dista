<?php

namespace App\Models;

use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'booking_id',
    'passenger_id',
    'ticket_code',
    'qr_code_path',
    'status',
    'boarded_at',
])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'boarded_at' => 'datetime',
        ];
    }

    /**
     * Generate a unique ticket code.
     */
    public static function generateTicketCode(): string
    {
        do {
            $code = 'TKT-'.strtoupper(Str::random(6));
        } while (static::where('ticket_code', $code)->exists());

        return $code;
    }

    /**
     * Get the booking for the ticket.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the passenger for the ticket.
     */
    public function passenger(): BelongsTo
    {
        return $this->belongsTo(Passenger::class);
    }
}
