<x-layouts::app.header :title="$title ?? null">
    <flux:main class="p-0! row-span-full!">
        <x-frontend.page-hero :title="$title ?? 'Page'" />

        <div class="p-6 max-w-7xl w-full mx-auto">
            {{ $slot }}
        </div>
    </flux:main>
</x-layouts::app.header>
