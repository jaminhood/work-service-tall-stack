<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Enums\{OrderStatus, PaymentStatus};

class Order extends Model
{
    use Notifiable;

    protected $casts = [
        'status' => OrderStatus::class,
        'contacted_at' => 'datetime',
    ];

    protected $guarded = [];

    public function payments()
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function nextUnpaidPayment(): ?OrderPayment
    {
        return $this->payments()
            ->where('status', '!=', PaymentStatus::Paid)
            ->orderBy('id')
            ->first();
    }

    public function isFullyPaid(): bool
    {
        return $this->payments()->where('status', '!=', PaymentStatus::Paid)->doesntExist();
    }

    public function getRouteKeyName(): string
    {
        return 'order_reference';
    }
}
