<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\{PaymentStage, PaymentStatus};

class OrderPayment extends Model
{
    protected $casts = [
        'stage' => PaymentStage::class,
        'status' => PaymentStatus::class,
        'paid_at' => 'datetime',
        'link_expires_at' => 'datetime',
    ];

    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
