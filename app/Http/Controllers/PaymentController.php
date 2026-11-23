<?php

namespace App\Http\Controllers;

use App\Enums\{PaymentStatus, PaymentStage, OrderStatus};
use App\Notifications\{PaymentReceivedNotification, AdminPaymentReceivedNotification};
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\OrderPayment;

class PaymentController extends Controller
{
  public function handle(Request $request)
  {
    // 1. Verify the request actually came from Paystack
    $signature = $request->header('x-paystack-signature');
    $computed = hash_hmac('sha512', $request->getContent(), config('services.paystack.secret_key'));

    if (!$signature || !hash_equals($computed, $signature)) {
      Log::warning('Paystack webhook: invalid signature');
      abort(401);
    }

    $payload = $request->input();

    if ($payload['event'] !== 'charge.success') {
      return response()->json(['status' => 'ignored']); // we only care about successful charges
    }

    $gatewayReference = $payload['data']['reference'];

    // 2. Re-verify with Paystack's API — don't trust the webhook body alone
    $verification = Http::withToken(config('services.paystack.secret_key'))
      ->get("https://api.paystack.co/transaction/verify/{$gatewayReference}")
      ->json();

    if (!($verification['status'] ?? false) || $verification['data']['status'] !== 'success') {
      Log::warning('Paystack webhook: verification failed', ['reference' => $gatewayReference]);
      return response()->json(['status' => 'unverified'], 400);
    }

    // 3. Match to our payment record
    $payment = OrderPayment::where('payment_reference', $gatewayReference)->first();

    if (!$payment) {
      Log::error('Paystack webhook: no matching OrderPayment', ['reference' => $gatewayReference]);
      return response()->json(['status' => 'not_found'], 404);
    }

    // 4. Idempotency guard — Paystack can retry webhooks
    if ($payment->status === PaymentStatus::Paid) {
      return response()->json(['status' => 'already_processed']);
    }

    // 5. Confirm the amount actually matches what we expected (in kobo)
    $expectedKobo = (int) round($payment->amount * 100);
    if ($verification['data']['amount'] !== $expectedKobo) {
      Log::error('Paystack webhook: amount mismatch', [
        'expected' => $expectedKobo,
        'received' => $verification['data']['amount'],
      ]);
      return response()->json(['status' => 'amount_mismatch'], 400);
    }

    // 6. Your original update logic
    $payment->update([
      'status' => PaymentStatus::Paid,
      'payment_reference' => $gatewayReference,
      'paid_at' => now(),
    ]);

    $order = $payment->order;

    match ($payment->stage) {
      PaymentStage::Deposit => $order->update(['status' => OrderStatus::InProgress]),
      PaymentStage::Final => $order->isFullyPaid()
        ? $order->update(['status' => OrderStatus::Completed])
        : null,
      default => null,
    };

    $order->notify(new PaymentReceivedNotification($payment));
    Notification::route('mail', env('ADMIN_EMAIL'))
      ->notify(new AdminPaymentReceivedNotification($payment));

    return response()->json(['status' => 'success']);
  }
}
