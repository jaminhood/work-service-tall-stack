@props([
    'name' => '',
    'current' => false,
    'href' => '',
])

<div class="group">
    <flux:sidebar.brand
        class="[&_div]:tracking-wider py-6 {{ $current ? 'bg-white [&>div]:text-primary' : 'group-hover:bg-white [&>div]:group-hover:text-primary' }} rounded-2xl transition ease-in-out duration-300  [*]:transition [*]:ease-in-out [*]:duration-300"
        :name="$name" :href="$href" wire:navigate>
        <x-slot name="logo" class="flex aspect-square size-10 items-center justify-center">
            <span
                class="icon {{ $current ? 'bg-primary text-white' : 'bg-white text-primary group-hover:bg-primary [&>svg]:group-hover:text-white' }} size-9 flex justify-center items-center rounded-full">
                {{ $slot ?? '' }}
            </span>
        </x-slot>
    </flux:sidebar.brand>
</div>
