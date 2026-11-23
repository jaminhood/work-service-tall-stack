<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateCard extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Delivery fee in minor units for a given distance and weight.
     */
    public function quote(float $distanceKm, float $weightKg): int
    {
        $fee = $this->base_fee
            + (int) round($distanceKm * $this->per_km_fee)
            + (int) round($weightKg * $this->per_kg_fee);

        return max($fee, $this->minimum_fee);
    }
}
