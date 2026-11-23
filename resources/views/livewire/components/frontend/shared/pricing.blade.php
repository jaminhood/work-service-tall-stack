<?php

use Livewire\Volt\Component;
use Flux\Flux;
use App\Models\Order;
use App\Enums\OrderStatus;
use App\Notifications\{OrderPlacedNotification, NewOrderAdminNotification};

new class extends Component {
    public string $name = '';
    public string $email = '';
    public string $whatsapp = '';
    public $order;

    public array $oneTime = [
        ['title' => 'Domain & Hosting for a year.'],
        ['title' => 'Domain Security'],
        ['title' => '2 Business Emails'],
        ['title' => 'Source files and documents'],
        ['title' => 'Single payment integration'],
        ['title' => '6 pages max', 'description' => '50k for an extra page'],
        //
    ];

    public array $recurring = [
        ['title' => 'Domain & Hosting for a year.'],
        ['title' => 'Domain Security'],
        ['title' => '10 Business Emails'],
        ['title' => 'Multi-payment integration'],
        ['title' => 'Access to source files and documents', 'description' => 'If needed'],
        ['title' => '6 pages max', 'description' => '30k for an extra page'],
        ['title' => 'Website maintenance', 'description' => '30k per month (free for first 3 months)'],
        // ['title'=>''],
    ];

    public function setOrder(string $order)
    {
        $this->order = $order;
        Flux::modal('order-now')->show();
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'whatsapp' => 'required|min:5',
            'order' => 'required|in:' . implode(',', ['one-time', 'recurring']),
        ]);

        $order = Order::create([
            'order_reference' => $this->generateReference(),
            'name' => $this->name,
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            'order_type' => $this->order,
            'status' => OrderStatus::PendingContact,
        ]);

        $order->notify(new OrderPlacedNotification($order)); // to customer
        Notification::route('mail', env('ADMIN_EMAIL'))->notify(new NewOrderAdminNotification($order)); // to you

        $this->reset(['name', 'email', 'whatsapp', 'order']);
        Flux::modal('order-now')->close();
        Flux::toast(heading: 'Success', text: 'Order sent successfully', variant: 'success');
    }

    private function generateReference(): string
    {
        do {
            $ref = 'ORD-' . strtoupper(Str::random(8));
        } while (Order::where('order_reference', $ref)->exists());

        return $ref;
    }
}; ?>

<x-section
    class="items-center flex justify-center relative z-0 border-y border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
    <flux:separator class="[&~span]:text-2xl!" text="{{ __('Simple Transparent Pricing') }}" />
    <div class="grid sm:grid-cols-2 gap-8 w-full mt-20 max-w-3xl mx-auto">
        <div>
            <flux:card class="space-y-6">
                <div class="text-center">
                    <flux:heading size="xl">{{ __('One-Time Plan') }}</flux:heading>
                    <flux:text class="mt-2">{{ __('We build, you maintain.') }}</flux:text>
                    <flux:heading size="xl" class="mt-1">200k</flux:heading>
                </div>
                <flux:text class="">{{ __('What we deliver upon completion:') }}</flux:text>
                <x-frontend.stepper :steps="$oneTime" />
                <div class="space-y-2">
                    <flux:button variant="primary" class="w-full cursor-pointer" wire:click="setOrder('one-time')">
                        {{ __('Order now') }}
                    </flux:button>
                    <flux:button variant="ghost" class="w-full">
                        {{ __('Note: Advanced fetures attracts extra charge') }}
                    </flux:button>
                </div>
            </flux:card>
        </div>
        <flux:card class="space-y-6">
            <div class="text-center">
                <flux:heading size="xl">{{ __('Recurring Plan') }}</flux:heading>
                <flux:text class="mt-2">{{ __('We build, we maintain.') }}</flux:text>
                <flux:heading size="xl" class="mt-1">250k</flux:heading>
            </div>
            <flux:text class="">{{ __('What we deliver upon completion:') }}</flux:text>
            <x-frontend.stepper :steps="$recurring" />
            <div class="space-y-2">
                <flux:button variant="primary" class="w-full cursor-pointer" wire:click="setOrder('recurring')">
                    {{ __('Order now') }}
                </flux:button>
                <flux:button variant="ghost" class="w-full">
                    {{ __('Note: Advanced fetures attracts extra charge') }}
                </flux:button>
            </div>
        </flux:card>
    </div>
    <flux:modal name="order-now" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">
                    {{ __('Order Now') }}
                </flux:heading>
                <flux:text class="my-2 text-xs">
                    {{ __('To apply please fill the form below, we would be sending you an email on the next step.') }}
                </flux:text>
                <flux:text class="my-2 text-xs">
                    <strong>{{ __('Note:') }}</strong>
                    {{ __(' The registration fee is 70,000 naira only (A one-time payment), affiliations can be discussed through emails') }}
                </flux:text>
            </div>
            <flux:input type="text" label="Fullname" wire:model='name' badge="required" required />
            <flux:input type="email" label="Email" badge="required" wire:model='email' required />
            <flux:input type="text" label="WhatsApp" badge="required" wire:model='whatsapp' required />

            <flux:select wire:model="order" required :label="__('Order Type')" placeholder="Choose a type...">
                @foreach (['one-time', 'recurring'] as $_order)
                    <flux:select.option value="{{ $_order }}">
                        {{ ucfirst(implode(' ', explode('-', $_order))) }}
                    </flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary" wire:click='submit'>Order</flux:button>
            </div>
        </div>
    </flux:modal>
</x-section>
