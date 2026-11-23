<div>
    @include('partials.team-heading')

    <div class="flex items-start max-md:flex-col">
        <div class="me-10 w-full pb-4 md:w-[220px]">
            <flux:navlist aria-label="{{ __('Team') }}">
                <flux:navlist.item :href="route('admin.team.permissions')" wire:navigate>
                    {{ __('Permission') }}
                </flux:navlist.item>
                <flux:navlist.item :href="route('admin.team.roles')" wire:navigate>
                    {{ __('Roles') }}
                </flux:navlist.item>
                <flux:navlist.item :href="route('admin.team.users')" wire:navigate>
                    {{ __('Users') }}
                </flux:navlist.item>
            </flux:navlist>
        </div>

        <flux:separator class="md:hidden" />

        <div class="flex-1 self-stretch max-md:pt-6">
            <flux:heading>{{ $heading ?? '' }}</flux:heading>
            <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>

            <div class="mt-5 w-full max-w-5xl">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
