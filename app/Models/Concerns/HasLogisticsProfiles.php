<?php

namespace App\Models\Concerns;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Add `use HasLogisticsProfiles;` to your App\Models\User model.
 */
trait HasLogisticsProfiles
{
    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }
}
