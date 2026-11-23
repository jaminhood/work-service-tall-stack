@props(['steps'])

<ol {{ $attributes->class('relative') }}>
    @foreach ($steps as $index => $step)
        <li class="relative pl-14 min-h-15 flex justify-center flex-col {{ !$loop->last ? 'pb-5' : '' }}">
            @unless ($loop->last)
                <span class="absolute left-5 top-10 bottom-0 w-px bg-zinc-700"></span>
            @endunless

            <span
                class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-full bg-zinc-700 text-sm font-semibold text-zinc-100">
                <flux:icon.cube />
            </span>

            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $step['title'] }}</h3>
            @isset($step['description'])
                <p class="mt-1 text-sm text-zinc-400">{{ $step['description'] }}</p>
            @endisset
        </li>
    @endforeach
</ol>
