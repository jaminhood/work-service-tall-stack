<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<flux:card class="space-y-2 relative overflow-hidden flex flex-col items-center justify-center">
    <div class="rounded-full overflow-hidden w-32 aspect-square">
        <img src="{{ asset('storage/img/service-1.jpg') }}" class="w-full h-full object-cover" alt="">
    </div>
    <flux:link href="{{ route('admin.categories.show', 'Repair') }}" wire:navigate class="no-underline! cursor-pointer">
        <flux:heading size="xl" class="text-center">{{ __('Repairs') }}</flux:heading>
    </flux:link>
    <div class="flex justify-center items-center gap-2 flex-col">
        <flux:avatar.group>
            <flux:avatar circle size="xs" tooltip="Caleb Porzio" src="https://unavatar.io/x/taylorotwell" />
            <flux:avatar circle size="xs" tooltip="Adam Wathan" src="https://unavatar.io/x/adamwathan" />
            <flux:avatar circle size="xs" tooltip="Jeffrey Way" src="https://unavatar.io/x/jeffrey_way" />
            <flux:avatar circle size="xs" tooltip="2 more">2+</flux:avatar>
        </flux:avatar.group>
        <flux:text class="text-center">{{ __('5 experts available') }}</flux:text>
    </div>
</flux:card>
