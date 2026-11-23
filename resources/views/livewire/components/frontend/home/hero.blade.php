<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Computed;

new class extends Component {
    #[Computed]
    public function images()
    {
        return [asset('storage/img/img-1.jpg'), asset('storage/img/img-2.jpg'), asset('storage/img/img-3.jpg'), asset('storage/img/img-4.jpg'), asset('storage/img/img-5.jpg'), asset('storage/img/img-6.jpg')];
    }
}; ?>

<x-section
    class="md:h-[80dvh] items-center flex justify-center relative z-0 border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
    <div class="flex flex-col items-center">
        <flux:subheading class="text-5xl! font-light! text-center">{{ __('Streamline Your Brand,') }}</flux:subheading>
        <flux:heading class="text-5xl! text-center">{{ __('Supercharge Your Business') }}</flux:heading>
        <flux:subheading size="lg" class="mt-6">
            {{ __('You can trust us because') }}
        </flux:subheading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('We build soutions that lasts') }}
        </flux:subheading>

        <div class="w-full h-68 flex overflow-x-auto [&::-webkit-scrollbar]:hidden">
            <div class="flex gap-4 h-full animate-spin pe-2.5">
                @foreach ($this->images as $image)
                    <div :key="$image"
                        class="relative h-full overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 w-60">
                        <img src="{{ $image }}" class="w-full h-full object-cover object-top" />
                    </div>
                @endforeach
            </div>
            <div class="flex gap-4 h-full animate-spin" aria-hidden="true">
                @foreach ($this->images as $image)
                    <div :key="$image"
                        class="relative h-full overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 w-60">
                        <img src="{{ $image }}" class="w-full h-full object-cover object-top" />
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-evenly items-center w-full mt-20 max-w-xl">
            <flux:subheading size="lg">
                {{ __('E-Commerce') }}
            </flux:subheading>
            <flux:separator vertical />
            <flux:subheading size="lg">
                {{ __('Landing Pages') }}
            </flux:subheading>
            <flux:separator vertical />
            <flux:subheading size="lg">
                {{ __('Portfolio') }}
            </flux:subheading>
        </div>
    </div>
</x-section>
