<footer>
    <div
        class="relative md:h-80 sm:h-60 h-40 flex-1 overflow-hidden w-full border border-neutral-200 dark:border-neutral-700 flex justify-center items-center">
        <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 -z-10" />
        <flux:text
            class="md:text-[20rem] sm:text-[12rem] text-[10rem] md:mt-60 sm:mt-40 mt-20 font-black tracking-widest pointer-events-none opacity-30">
            {{ __('NEXBIT') }}
        </flux:text>
    </div>

    <div class="border-t border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="max-w-7xl px-4 mx-auto w-full py-8 flex justify-between items-center">
            <flux:text class="text-xs">
                Copyright © {{ \Carbon\Carbon::now()->year }} {{ config('app.name', 'Laravel') }} | Powered by NexBiT
            </flux:text>
            <flux:text class="text-xs">
                All rights reserved.
            </flux:text>
        </div>
    </div>
</footer>
