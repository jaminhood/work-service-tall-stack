<?php

namespace App\Models;

use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Shipment extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => ShipmentStatus::class,
            'total_weight_kg' => 'float',
            'distance_km' => 'float',
            'scheduled_pickup_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function pickupAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'pickup_address_id');
    }

    public function deliveryAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'delivery_address_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ShipmentStatusHistory::class)->orderBy('created_at');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(DriverAssignment::class);
    }

    public function proofOfDelivery(): HasOne
    {
        return $this->hasOne(ProofOfDelivery::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(DriverLocation::class);
    }

    /** Shipments that are still moving (not delivered, failed or cancelled). */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            ShipmentStatus::Delivered->value,
            ShipmentStatus::Failed->value,
            ShipmentStatus::Cancelled->value,
        ]);
    }

    public function getTotalFormattedAttribute(): string
    {
        return number_format($this->total_amount / 100, 2);
    }

    /**
     * Change the status and log it to the tracking timeline in one transaction.
     */
    public function recordStatus(
        ShipmentStatus $status,
        ?string $note = null,
        ?int $changedBy = null,
        ?float $lat = null,
        ?float $lng = null,
    ): ShipmentStatusHistory {
        return DB::transaction(function () use ($status, $note, $changedBy, $lat, $lng) {
            $now = now();

            $this->status = $status;

            if ($status === ShipmentStatus::PickedUp && ! $this->picked_up_at) {
                $this->picked_up_at = $now;
            }
            if ($status === ShipmentStatus::Delivered && ! $this->delivered_at) {
                $this->delivered_at = $now;
            }
            if ($status === ShipmentStatus::Cancelled && ! $this->cancelled_at) {
                $this->cancelled_at = $now;
            }

            $this->save();

            return $this->statusHistories()->create([
                'status' => $status->value,
                'note' => $note ?? $status->label(),
                'changed_by' => $changedBy,
                'lat' => $lat,
                'lng' => $lng,
            ]);
        });
    }
}
