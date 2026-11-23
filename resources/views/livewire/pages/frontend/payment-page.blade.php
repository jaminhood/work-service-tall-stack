<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\{Order, OrderPayment};
use App\Enums\PaymentStatus;

new #[Layout('layouts::app.header', ['title' => 'Payment Page'])] class extends Component {
    //
    public ?Order $order = null;
    public ?OrderPayment $payment = null;
    public $error = null;

    public function mount(Order $order, OrderPayment $payment)
    {
        abort_unless($payment->order_id === $order->id, 404);

        $this->order = $order;
        $this->payment = $payment;
    }

    public function isPaid()
    {
        return $this->payment->status === PaymentStatus::Paid;
    }

    public function isExpired()
    {
        return !$this->isPaid() && $this->payment->link_expires_at && $this->payment->link_expires_at->isPast();
    }

    public function initiatePayment()
    {
        if ($this->isPaid() || $this->isExpired()) {
            return;
        }

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $this->order->email,
                'amount' => (int) round($this->payment->amount * 100),
                'reference' => $this->payment->payment_reference,
                // 'callback_url' => route('orders.pay.callback', $this->payment),
            ])
            ->json();

        if ($response['status'] ?? false) {
            $this->redirect($response['data']['authorization_url'], navigate: false);
            return;
        }

        $this->error = 'Could not start payment. Please try again or contact us.';
    }
}; ?>

<div>
    <div class="max-w-md mx-auto mt-12 p-8 bg-white rounded-xl shadow">
        @if ($this->isPaid())
            <div class="text-center">
                <div class="text-green-500 text-5xl mb-4">✓</div>
                <h1 class="text-xl font-semibold">Payment Received</h1>
                <p class="text-gray-500 mt-2">
                    We've already received this {{ ucfirst($payment->stage->value) }} payment of
                    ₦{{ number_format($payment->amount, 2) }} for order {{ $order->order_reference }}.
                </p>
            </div>
        @elseif ($this->isExpired())
            <div class="text-center">
                <div class="text-red-500 text-5xl mb-4">⏱</div>
                <h1 class="text-xl font-semibold">Payment Link Expired</h1>
                <p class="text-gray-500 mt-2">
                    This link for order {{ $order->order_reference }} has expired.
                    Reach out to us and we'll send a new one.
                </p>
                {{-- <a href="mailto:{{ config('mail.admin_address') }}" class="inline-block mt-4 text-blue-600 underline">
                    Contact support
                </a> --}}
            </div>
        @else
            <div>
                <h1 class="text-xl font-semibold mb-1">Complete Your Payment</h1>
                <p class="text-gray-500 mb-6">
                    Order {{ $order->order_reference }} — {{ ucfirst($payment->stage->value) }} payment
                </p>

                <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Amount due</span>
                        <span class="font-medium">₦{{ number_format($payment->amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Stage</span>
                        <span class="font-medium">{{ $payment->percentage }}%</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Link expires</span>
                        <span class="font-medium">{{ $payment->link_expires_at->diffForHumans() }}</span>
                    </div>
                </div>

                @if ($error)
                    <p class="text-red-500 text-sm mb-4">{{ $error }}</p>
                @endif

                <button wire:click="initiatePayment" wire:loading.attr="disabled"
                    class="w-full bg-black text-white py-3 rounded-lg font-medium disabled:opacity-50">
                    <span wire:loading.remove>Pay Now</span>
                    <span wire:loading>Processing...</span>
                </button>
            </div>
        @endif
    </div>
</div>
