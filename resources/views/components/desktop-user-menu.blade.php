<flux:card variant="soft" class="py-4 px-2">
    {{-- <flux:text class="font-medium">Page views</flux:text>

    <flux:heading size="xl" class="mt-1">153k</flux:heading>

    <flux:link href="#" class="text-sm" variant="subtle">
        compare to last month
    </flux:link> --}}

    <div class="flex items-center gap-2 px-1 py-1.5 text-center text-sm flex-col">
        <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" size="xl" />
        <div class="grid flex-1 text-sm leading-tight items-center">
            <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
            <flux:text class="truncate text-xs">{{ auth()->user()->email }}</flux:text>
        </div>
    </div>

    <flux:menu.separator />
    <flux:menu.radio.group>
        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
            {{ __('Settings') }}
        </flux:menu.item>
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                class="w-full cursor-pointer" data-test="logout-button">
                {{ __('Log out') }}
            </flux:menu.item>
        </form>
    </flux:menu.radio.group>
</flux:card>
