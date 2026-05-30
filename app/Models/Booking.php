<?php

namespace App\Models;

use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'booking_code',
    'user_id',
    'schedule_id',
    'ticket_class',
    'passenger_count',
    'subtotal',
    'service_fee',
    'total_amount',
    'status',
    'expires_at',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = [
        'ticket_class' => 'ekonomi',
        'status' => 'pending',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Generate a unique booking code.
     */
    public static function generateBookingCode(): string
    {
        do {
            $code = 'ST-'.strtoupper(Str::random(6));
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * Get the user that placed the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the schedule for the booking.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Get the passengers for the booking.
     */
    public function passengers(): BelongsToMany
    {
        return $this->belongsToMany(Passenger::class, 'booking_passengers')
            ->withPivot('seat_number')
            ->withTimestamps();
    }

    /**
     * Get the payment for the booking.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the tickets for the booking.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Scope to pending bookings.
     */
    public function scopePending($query)
    {
        return $query->where('bookings.status', 'pending');
    }

    /**
     * Scope to confirmed bookings.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('bookings.status', 'confirmed');
    }

    /**
     * Cancel expired pending bookings that do not have any uploaded payment.
     * Restores the ship seat capacity automatically.
     */
    public static function cancelExpiredBookings(): int
    {
        $expiredBookings = self::pending()
            ->where('expires_at', '<', now())
            ->whereDoesntHave('payment')
            ->with('schedule')
            ->get();

        $count = 0;
        foreach ($expiredBookings as $booking) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($booking, &$count) {
                $booking->update(['status' => 'cancelled']);
                
                // Restore seats
                $field = Schedule::getSeatsColumn($booking->ticket_class);
                if ($booking->schedule) {
                    $booking->schedule->increment($field, $booking->passenger_count);
                }
                
                $count++;
            });
        }

        return $count;
    }
}
