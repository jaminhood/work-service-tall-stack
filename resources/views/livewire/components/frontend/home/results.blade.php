<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $steps = [
        [
            'title' => 'Developers With Years of Experience',
            'description' => 'We have seasoned developers with years of hands-on experience working on real life projects',
        ],
        [
            'title' => '20+ Completed Projects',
            'description' => 'Over the years we have been able to successfully complete over 20 exclusive projects for clients both locally and internationally',
        ],
        [
            'title' => 'Over 95% Customer Satisfaction',
            'description' => 'Our clients are often satisfied with our jobs which makes them returning customers st the end of the day',
        ],
    ];
}; ?>

<x-section
    class="items-center flex justify-center relative z-0 border-y border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
    <div class="flex flex-col items-center max-w-5xl w-full mx-auto">
        <flux:separator class="[&~span]:text-2xl!" text="{{ __('Proven Results, Real Impact') }}" />
        <div class="grid sm:grid-cols-2 gap-8 w-full mt-20">
            <div class="relative h-160">
                <div
                    class="h-120 w-80 relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
                    <img src="https://i.pinimg.com/736x/6a/69/00/6a69004261a0ef23e5898166c6a528b4.jpg"
                        class="absolute inset-0 w-full h-full object-cover -z-10">
                </div>
                <div
                    class="h-120 w-80 absolute bottom-0 right-0 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 z-0">
                    <img src="https://i.pinimg.com/736x/32/21/39/32213931101976e91f09205027f84e5c.jpg"
                        class="absolute inset-0 w-full h-full object-cover -z-10">
                </div>
            </div>
            <div class="sm:h-160 flex items-center">
                <x-frontend.stepper :steps="$steps" />
            </div>
        </div>
    </div>
</x-section>
