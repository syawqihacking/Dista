<?php

namespace App\Models;

use Database\Factories\ShipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'type',
    'capacity_economy',
    'capacity_business',
    'capacity_vip',
    'image_path',
    'description',
    'is_active',
])]
class Ship extends Model
{
    /** @use HasFactory<ShipFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = [
        'type' => 'Ferry',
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
            'capacity_economy' => 'integer',
            'capacity_business' => 'integer',
            'capacity_vip' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the total capacity across all classes.
     */
    public function getTotalCapacityAttribute(): int
    {
        return $this->capacity_economy + $this->capacity_business + $this->capacity_vip;
    }

    /**
     * Get the schedules for the ship.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Scope to only active ships.
     */
    public function scopeActive($query)
    {
        return $query->where('ships.is_active', true);
    }
}
