<?php

namespace App\Models;

use Database\Factories\RouteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'origin_port',
    'destination_port',
    'origin_code',
    'destination_code',
    'estimated_duration_minutes',
    'distance_km',
    'is_active',
])]
class Route extends Model
{
    /** @use HasFactory<RouteFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estimated_duration_minutes' => 'integer',
            'distance_km' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get formatted duration string (e.g. "6 jam 30 menit").
     */
    public function getFormattedDurationAttribute(): string
    {
        $hours = intdiv($this->estimated_duration_minutes, 60);
        $minutes = $this->estimated_duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours} jam {$minutes} menit";
        }

        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$minutes} menit";
    }

    /**
     * Get display name (e.g. "Sumenep → Kangean").
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->origin_port} → {$this->destination_port}";
    }

    /**
     * Get the schedules for the route.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Scope to only active routes.
     */
    public function scopeActive($query)
    {
        return $query->where('routes.is_active', true);
    }
}
