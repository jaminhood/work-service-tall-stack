@props(['title'])

<div
    class="relative h-80 flex-1 overflow-hidden w-full border border-neutral-200 dark:border-neutral-700 flex justify-center items-center">
    <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 -z-10" />
    <div class="text-center space-y-4">
        <flux:heading class="capitalize" size="xl" level="1">{{ __($title) }}</flux:heading>
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ url('/') }}" icon="home" wire:navigate />
            {{-- <flux:breadcrumbs.item href="#">Blog</flux:breadcrumbs.item> --}}
            <flux:breadcrumbs.item class="capitalize">{{ __($title) }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>
</div>
