@props([
    'sidebar' => false,
])

@if ($sidebar)
    <flux:sidebar.brand
        class="[&_div]:font-sansation [&_div]:font-bold [&_div]:lowercase [&_div]:tracking-wider  [&_div]:text-lg"
        :name="config('app.name', 'Laravel')" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center">
            <img src="{{ asset('storage/img/logo.png') }}" class="w-full h-full" alt="">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand
        class="[&_div]:font-sansation [&_div]:font-bold [&_div]:lowercase [&_div]:tracking-wider  [&_div]:text-lg"
        :name="config('app.name', 'Laravel')" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center">
            <img src="{{ asset('storage/img/logo.png') }}" class="w-full h-full" alt="">
        </x-slot>
    </flux:brand>
@endif
