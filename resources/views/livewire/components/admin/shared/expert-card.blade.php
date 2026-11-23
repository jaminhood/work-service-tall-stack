<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div class="flex items-center gap-2 sm:gap-4">
    <flux:avatar circle size="lg" class="max-sm:size-8" src="https://unavatar.io/github/calebporzio" />
    <div class="flex flex-col">
        <flux:heading>Caleb Porzio</flux:heading>
        <flux:text class="max-sm:hidden">{{ '@caleb' }}</flux:text>
    </div>
    <div class="bg-primary rounded-full p-2 cursor-pointer ml-auto">
        <flux:icon.chat-bubble-left-right class="size-6" />
    </div>
</div>
