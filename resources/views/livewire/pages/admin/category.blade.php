<?php

use Livewire\WithPagination;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

new #[Layout('layouts::app')] class extends Component {
    use WithPagination;

    public $category = '';

    public function mount($category = null)
    {
        $this->category = $category;
    }

    public function rendering($view): void
    {
        $view->title(ucfirst($this->category));
    }
}; ?>

<div>
    <div class="relative mb-6 w-full space-y-6">
        <flux:heading class="capitalize" size="xl" level="1">{{ $category }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="col-span-2 space-y-6">
            <div class="space-y-4">
                <div class="grid grid-cols-4 gap-8">
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <flux:card class="space-y-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <flux:heading>Experts</flux:heading>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center gap-2 sm:gap-4">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Caleb Porzio</flux:heading>
                            <flux:text class="max-sm:hidden">caleb@laravel-livewire.com</flux:text>
                        </div>
                        <div class="bg-primary rounded-full p-2 cursor-pointer ml-auto">
                            <flux:icon.chat-bubble-left-right class="size-6" />
                        </div>
                    </div>

                    <flux:separator />

                    <div class="flex items-center gap-2 sm:gap-4">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Caleb Porzio
                            </flux:heading>
                            <flux:text class="max-sm:hidden">caleb@laravel-livewire.com</flux:text>
                        </div>
                        <div class="bg-primary rounded-full p-2 cursor-pointer ml-auto">
                            <flux:icon.chat-bubble-left-right class="size-6" />
                        </div>
                    </div>

                    <flux:separator />

                    <div class="flex items-center gap-2 sm:gap-4">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Caleb Porzio
                            </flux:heading>
                            <flux:text class="max-sm:hidden">caleb@laravel-livewire.com</flux:text>
                        </div>
                        <div class="bg-primary rounded-full p-2 cursor-pointer ml-auto">
                            <flux:icon.chat-bubble-left-right class="size-6" />
                        </div>
                    </div>

                    <flux:separator />

                    <div class="flex items-center gap-2 sm:gap-4">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Caleb Porzio
                            </flux:heading>
                            <flux:text class="max-sm:hidden">caleb@laravel-livewire.com</flux:text>
                        </div>
                        <div class="bg-primary rounded-full p-2 cursor-pointer ml-auto">
                            <flux:icon.chat-bubble-left-right class="size-6" />
                        </div>
                    </div>

                    <flux:separator />
                    <div class="flex items-center gap-2 sm:gap-4">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Caleb Porzio
                            </flux:heading>
                            <flux:text class="max-sm:hidden">caleb@laravel-livewire.com</flux:text>
                        </div>
                        <div class="bg-primary rounded-full p-2 cursor-pointer ml-auto">
                            <flux:icon.chat-bubble-left-right class="size-6" />
                        </div>
                    </div>
                </div>
            </flux:card>
        </div>
    </div>
</div>
