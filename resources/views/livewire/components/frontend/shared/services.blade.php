<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Computed;

new class extends Component {}; ?>

<x-section class="flex justify-center relative z-0">
    <div class="flex flex-col items-center">
        <flux:separator class="[&~span]:text-2xl!" text="{{ __('Everything your BRAND needs.') }}" />
        <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-8 w-full mt-8">
            <div
                class="sm:col-span-2 h-80 relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
                <img src="https://i.pinimg.com/736x/f1/37/b1/f137b1914b1b9358e9ff9c0a76b852f3.jpg"
                    class="absolute inset-0 w-full h-full object-cover -z-10">
                <div class="relative z-0 bg-[rgba(44,44,44,.5)] w-full h-full flex flex-col items-start justify-end p-4">
                    <flux:heading class="text-center text-4xl! text-white">
                        {{ __('Website Designs') }}
                    </flux:heading>
                </div>
            </div>
            <div class="h-80 relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
                <img src="https://i.pinimg.com/736x/66/b4/36/66b436381b297f5cb20de8491fd8d382.jpg"
                    class="absolute inset-0 w-full h-full object-cover -z-10">
                <div
                    class="relative z-0 bg-[rgba(44,44,44,.5)] w-full h-full flex flex-col items-start justify-end p-4">
                    <flux:heading class="text-center text-4xl! text-white">
                        {{ __('Business Email') }}
                    </flux:heading>
                </div>
            </div>
            <div class="h-80 relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
                <img src="https://i.pinimg.com/736x/da/a5/58/daa558f373802249d58ac2e5e3587ff5.jpg"
                    class="absolute inset-0 w-full h-full object-cover -z-10">
                <div
                    class="relative z-0 bg-[rgba(44,44,44,.5)] w-full h-full flex flex-col items-start justify-end p-4">
                    <flux:heading class="text-center text-4xl! text-white">
                        {{ __('Web Security') }}
                    </flux:heading>
                </div>
            </div>
            <div
                class="sm:col-span-2 h-80 relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
                <img src="https://i.pinimg.com/1200x/2c/5d/fe/2c5dfe3588bb2ff8f26ab563edfacda8.jpg"
                    class="absolute inset-0 w-full h-full object-cover -z-10">
                <div
                    class="relative z-0 bg-[rgba(44,44,44,.5)] w-full h-full flex flex-col items-start justify-end p-4">
                    <flux:heading class="text-center text-4xl! text-white">
                        {{ __('SEO-Friendly') }}
                    </flux:heading>
                </div>
            </div>
        </div>
    </div>
</x-section>
