<x-layouts::app.header :title="$title ?? null">
    <livewire:components.frontend.home.hero />
    <livewire:components.frontend.shared.services />
    <livewire:components.frontend.home.results />
    <livewire:components.frontend.home.features />
    <livewire:components.frontend.shared.pricing />
    {{-- <livewire:components.frontend.home.testimonials /> --}}
    <livewire:components.frontend.shared.join />
    <livewire:components.frontend.shared.contact />
</x-layouts::app.header>
