<?php

namespace App\Models;

use Database\Factories\ScheduleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'ship_id',
    'route_id',
    'departure_date',
    'departure_time',
    'arrival_time',
    'price_economy',
    'price_business',
    'price_vip',
    'available_economy',
    'available_business',
    'available_vip',
    'status',
])]
class Schedule extends Model
{
    /** @use HasFactory<ScheduleFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = [
        'status' => 'aktif',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'price_economy' => 'decimal:2',
            'price_business' => 'decimal:2',
            'price_vip' => 'decimal:2',
            'available_economy' => 'integer',
            'available_business' => 'integer',
            'available_vip' => 'integer',
        ];
    }

    /**
     * Get the price for a given ticket class.
     */
    public function getPriceForClass(string $ticketClass): float
    {
        return match ($ticketClass) {
            'bisnis' => (float) $this->price_business,
            'vip' => (float) $this->price_vip,
            default => (float) $this->price_economy,
        };
    }

    /**
     * Get the available seats column name for a given ticket class.
     */
    public static function getSeatsColumn(string $ticketClass): string
    {
        return match ($ticketClass) {
            'bisnis' => 'available_business',
            'vip' => 'available_vip',
            default => 'available_economy',
        };
    }

    /**
     * Get the available seats for a given ticket class.
     */
    public function getAvailableForClass(string $ticketClass): int
    {
        $column = self::getSeatsColumn($ticketClass);

        return (int) $this->{$column};
    }

    /**
     * Get the ship for the schedule.
     */
    public function ship(): BelongsTo
    {
        return $this->belongsTo(Ship::class);
    }

    /**
     * Get the route for the schedule.
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get the bookings for the schedule.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Scope to only active schedules.
     */
    public function scopeActive($query)
    {
        return $query->where('schedules.status', 'aktif');
    }

    /**
     * Scope to upcoming schedules.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('schedules.departure_date', '>=', now()->toDateString());
    }
}
