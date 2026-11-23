<?php

use App\Models\{Order, OrderPayment};
use Livewire\WithPagination;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use App\Enums\{OrderStatus, PaymentStatus};
use App\Services\OrderPaymentService;
use App\Notifications\PaymentLinkNotification;

new #[Layout('layouts::app', ['title' => 'Orders'])] class extends Component {
    use WithPagination;

    public ?Order $order = null;
    public $orderStatus = null;
    public $totalAmount = null;
    public $generatePayment = 0;
    public array $paymentStatuses = [];

    public function clickOrder(?Order $order = null)
    {
        $this->order = $order;
        $this->orderStatus = $order?->status?->value ?? null;
        $this->totalAmount = $order?->total_amount ?? null;
        $this->syncPaymentStatuses();
    }

    protected function syncPaymentStatuses(): void
    {
        $this->paymentStatuses = $this->order ? $this->order->payments->mapWithKeys(fn($p) => [$p->id => $p->status?->value])->all() : [];
    }

    public function updatedPaymentStatuses($value, $paymentId)
    {
        if (!$this->order || !PaymentStatus::tryFrom($value)) {
            return;
        }

        // Scoped through the order so a tampered ID can't touch someone else's payment
        $this->order
            ->payments()
            ->findOrFail($paymentId)
            ->update(['status' => $value]);
    }

    public function sendMail(OrderPayment $payment)
    {
        $payment->order->notify(new PaymentLinkNotification($payment));
    }

    #[Computed]
    public function orders()
    {
        return Order::latest()->paginate(10, pageName: 'order_us');
    }

    public function confirmAmount(OrderPaymentService $service)
    {
        if (!$this->order) {
            return;
        }

        $this->validate([
            'totalAmount' => 'required|numeric|min:0.01',
        ]);

        $this->order->update(['total_amount' => $this->totalAmount]);

        $hasStarted = in_array($this->order->status, [OrderStatus::InProgress, OrderStatus::Completed]);

        if ($hasStarted) {
            $this->addError('totalAmount', 'Cannot change the price once payment stages are underway.');
            return;
        }

        $this->order->payments()->delete();

        $service->generateStages($this->order);
        $service->generateLinkFor($this->order->nextUnpaidPayment());

        $this->dispatch('amount-confirmed'); // for a toast, etc.
    }

    public function generateLinkForPayment(OrderPaymentService $service)
    {
        if (!$this->order) {
            return;
        }

        $service->generateLinkFor($this->order->nextUnpaidPayment());
    }

    public function updatedOrderStatus($value)
    {
        if (!$this->order) {
            return;
        }

        $this->order->update([
            'status' => $value,
        ]);
    }
}; ?>

<div>
    <div class="relative mb-6 w-full space-y-6">
        <flux:heading class="capitalize" size="xl" level="1">{{ __('orders') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <div class="md:grid-cols-4 grid gap-8 w-full">
            <div class="p-4 {{ $this->order !== null ? 'md:col-span-2' : 'md:col-span-4' }}" wire:transition>
                <flux:table :paginate="$this->orders">
                    <flux:table.columns>
                        <flux:table.column>Name</flux:table.column>
                        <flux:table.column>Email</flux:table.column>
                        <flux:table.column>Whatsapp Number</flux:table.column>
                        <flux:table.column align="end">Type</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse ($this->orders as $order)
                            <flux:table.row wire:transition :key="$order->id"
                                wire:click="clickOrder('{{ $order->order_reference }}')" class="cursor-pointer">
                                <flux:table.cell variant="strong">{{ $order->name }}</flux:table.cell>
                                <flux:table.cell>{{ $order->email }}</flux:table.cell>
                                <flux:table.cell variant="strong">{{ $order->whatsapp }}</flux:table.cell>
                                <flux:table.cell class="py-0" align="end">
                                    @php
                                        $badge = match ($order->order_type) {
                                            'one-time' => ['color' => 'lime', 'icon' => 'bolt', 'label' => 'One-time'],
                                            'recurring' => [
                                                'color' => 'blue',
                                                'icon' => 'arrow-path',
                                                'label' => 'Recurring',
                                            ],
                                            default => null,
                                        };
                                    @endphp

                                    @if ($badge)
                                        <flux:badge color="{{ $badge['color'] }}" icon="{{ $badge['icon'] }}"
                                            size="sm" inset="top bottom" class="capitalize">
                                            {{ implode(' ', explode('-', $badge['label'])) }}
                                        </flux:badge>
                                    @endif
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell align="center" colspan="4" variant="strong" class="py-12">
                                    {{ __('No Menu present') }}
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>

            @if ($this->order)
                <div wire:transition class="transition-all ease-in-out duration-300 col-span-2">
                    <flux:card size="sm" class="hover:bg-zinc-50 dark:hover:bg-zinc-700 h-140 flex flex-col">
                        <div class="space-y-4">
                            <flux:heading size="xl" class="flex items-center gap-2">
                                {{ $this->order->name }}
                                <flux:icon name="shopping-cart" class="ml-auto text-zinc-400" variant="solid" />
                            </flux:heading>
                            <flux:subheading class="flex items-center gap-2">
                                <flux:icon name="envelope" class="text-zinc-400 size-4" />
                                {{ $this->order->email }}
                            </flux:subheading>
                            <flux:subheading class="flex items-center gap-2">
                                <i class="fa-brands fa-whatsapp"></i>
                                {{ $this->order->whatsapp }}
                            </flux:subheading>

                            @php
                                $badge = match ($this->order->order_type) {
                                    'one-time' => ['color' => 'lime', 'icon' => 'bolt', 'label' => 'One-time'],
                                    'recurring' => [
                                        'color' => 'blue',
                                        'icon' => 'arrow-path',
                                        'label' => 'Recurring',
                                    ],
                                    default => null,
                                };
                            @endphp

                            @if ($badge)
                                <flux:badge color="{{ $badge['color'] }}" icon="{{ $badge['icon'] }}" size="sm"
                                    inset="top bottom" class="capitalize">
                                    {{ implode(' ', explode('-', $badge['label'])) }}
                                </flux:badge>
                            @endif

                            <flux:spacer />
                            <flux:input.group>
                                <flux:input class="max-w-fit" wire:model="totalAmount" placeholder="$99.99" />
                                <flux:button wire:click="confirmAmount">Confirm</flux:button>
                                <flux:select class="capitalize" wire:model.live="orderStatus"
                                    placeholder="Change Status...">
                                    @foreach (OrderStatus::cases() as $status)
                                        <flux:select.option value="{{ $status->value }}">
                                            {{ implode(' ', explode('_', $status->value)) }}
                                        </flux:select.option>
                                    @endforeach
                                </flux:select>
                            </flux:input.group>

                            @php $next = $this->order->nextUnpaidPayment(); @endphp
                            @foreach ($this->order->payments as $payment)
                                <flux:callout icon="banknotes" color="lime" inline
                                    wire:key="payment-{{ $payment->id }}">
                                    <flux:callout.heading>
                                        ₦{{ $payment->amount }}
                                    </flux:callout.heading>

                                    <x-slot name="actions">
                                        @if ($payment->payment_link)
                                            <flux:button variant="primary" color="blue" class="cursor-pointer"
                                                wire:click='sendMail({{ $payment->id }})'>
                                                Send Mail
                                            </flux:button>
                                            <flux:select class="capitalize"
                                                wire:model.live="paymentStatuses.{{ $payment->id }}"
                                                placeholder="Change Status...">
                                                @foreach (PaymentStatus::cases() as $status)
                                                    <flux:select.option value="{{ $status->value }}">
                                                        {{ implode(' ', explode('_', $status->value)) }}
                                                    </flux:select.option>
                                                @endforeach
                                            </flux:select>
                                        @elseif ($payment->is($next))
                                            <flux:button wire:click="generateLinkForPayment" variant="outline"
                                                color="blue">
                                                Generate Payment
                                            </flux:button>
                                        @endif
                                    </x-slot>
                                </flux:callout>
                            @endforeach

                            <flux:text>{{ $this->order->message }}</flux:text>
                        </div>

                        <flux:spacer />

                        <div class="space-x-2 flex">
                            <flux:button variant="primary" class="w-full cursor-pointer">Send Email</flux:button>
                            <flux:button variant="ghost" class="w-full cursor-pointer" wire:click="clickOrder">
                                Close
                            </flux:button>
                        </div>
                    </flux:card>
                </div>
            @endif
        </div>
    </div>
</div>
