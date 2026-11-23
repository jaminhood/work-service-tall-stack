<?php

namespace App\Services;

use App\Models\{Order, OrderPayment};
use App\Enums\{PaymentStatus, PaymentStage, OrderStatus};
use App\Notifications\PaymentLinkNotification;
use Illuminate\Support\Facades\URL;

class OrderPaymentService
{
  public function generateStages(Order $order): void
  {
    foreach (PaymentStage::cases() as $stage) {
      $order->payments()->create([
        'stage' => $stage,
        'percentage' => $stage->percentage(),
        'amount' => round($order->total_amount * $stage->percentage() / 100, 2),
        'status' => PaymentStatus::Pending,
      ]);
    }

    $order->update(['status' => OrderStatus::AwaitingPayment]);
  }

  public function generateLinkFor(OrderPayment $payment): string
  {
    $expiresAt = now()->addDays(3);
    $link = URL::temporarySignedRoute(
      'orders.pay',
      $expiresAt,
      ['order' => $payment->order->order_reference, 'payment' => $payment->id]
    );

    $payment->update([
      'payment_link' => $link,
      'link_expires_at' => $expiresAt,
    ]);

    $payment->order->notify(new PaymentLinkNotification($payment));

    return $link;
  }
}
