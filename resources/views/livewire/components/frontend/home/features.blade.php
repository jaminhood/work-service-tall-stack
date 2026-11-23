<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<x-section class="flex justify-center relative z-0">
    <div
        class="col-span-2 h-180 relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
        <img src="https://i.pinimg.com/1200x/f5/d7/de/f5d7de1e238ef7a6141d12cc6afddb56.jpg"
            class="absolute inset-0 w-full h-full object-cover -z-10">
        <div class="relative z-0 bg-[rgba(44,44,44,.5)] w-full h-full flex flex-col justify-end">
            <div class="grid sm:grid-cols-3 grid-cols-2 gap-8 w-full bg-[rgba(44,44,44,.5)] p-4">
                <flux:card class="py-4 order-1">
                    <flux:heading size="xl" class="mt-1 mb-3">Confidence Booster</flux:heading>
                    <flux:text class="font-medium text-xs">
                        We offer you a fully functional website which you can boldly show to
                        your customers and instantly look professional
                    </flux:text>
                </flux:card>
                <flux:card class="py-4 sm:order-2 col-span-2 sm:col-span-1 order-4">
                    <flux:heading size="xl" class="mt-1 mb-3">Business Email</flux:heading>
                    <flux:text class="font-medium text-xs">
                        We provide a customized business email where customers can reach you asides your regular
                        `brand@gmail.com`, we now offer you <flux:badge variant="solid" color="teal" size="sm">
                            support@brand.com</flux:badge>
                    </flux:text>
                </flux:card>
                <flux:card class="py-4 order-3">
                    <flux:heading size="xl" class="mt-1 mb-3">Custom CMS</flux:heading>
                    <flux:text class="font-medium text-xs">
                        We offer you a user-friendly CMS system where you get to manually make minor changes to your
                        site without necessarily needing the help of a developer
                    </flux:text>
                </flux:card>
            </div>
        </div>
    </div>
</x-section>
