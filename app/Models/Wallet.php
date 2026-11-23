<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class Wallet extends Model
{
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest();
    }

    public function credit(int $amount, string $reference, ?string $description = null, ?int $shipmentId = null, array $meta = []): WalletTransaction
    {
        return $this->post('credit', $amount, $reference, $description, $shipmentId, $meta);
    }

    public function debit(int $amount, string $reference, ?string $description = null, ?int $shipmentId = null, array $meta = []): WalletTransaction
    {
        return $this->post('debit', $amount, $reference, $description, $shipmentId, $meta);
    }

    /**
     * Amounts are in minor units. The row is locked so two requests
     * cannot spend the same balance at once.
     */
    private function post(string $type, int $amount, string $reference, ?string $description, ?int $shipmentId, array $meta): WalletTransaction
    {
        if ($amount <= 0) {
            throw new RuntimeException('Amount must be greater than zero.');
        }

        return DB::transaction(function () use ($type, $amount, $reference, $description, $shipmentId, $meta) {
            $wallet = static::query()->lockForUpdate()->findOrFail($this->id);

            if ($type === 'debit' && $wallet->balance < $amount) {
                throw new RuntimeException('Insufficient wallet balance.');
            }

            $wallet->balance += $type === 'credit' ? $amount : -$amount;
            $wallet->save();
            $this->balance = $wallet->balance;

            return $wallet->transactions()->create([
                'shipment_id' => $shipmentId,
                'type' => $type,
                'amount' => $amount,
                'balance_after' => $wallet->balance,
                'reference' => $reference,
                'description' => $description,
                'meta' => $meta ?: null,
            ]);
        });
    }
}
