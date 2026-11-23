<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'current_lat' => 'float',
            'current_lng' => 'float',
            'last_seen_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(DriverAssignment::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(DriverLocation::class);
    }

    public function latestLocation(): HasOne
    {
        return $this->hasOne(DriverLocation::class)->latestOfMany('recorded_at');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('is_verified', true);
    }

    /**
     * Store a new GPS ping and keep the driver's last known position in sync.
     */
    public function recordLocation(float $lat, float $lng, ?int $shipmentId = null, ?float $speedKmh = null, ?int $heading = null): DriverLocation
    {
        $location = $this->locations()->create([
            'shipment_id' => $shipmentId,
            'lat' => $lat,
            'lng' => $lng,
            'speed_kmh' => $speedKmh,
            'heading' => $heading,
            'recorded_at' => now(),
        ]);

        $this->update(['current_lat' => $lat, 'current_lng' => $lng, 'last_seen_at' => now()]);

        return $location;
    }
}
