<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800 font-just">
    <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-700 bg-primary space-y-8">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('admin.dashboard') }}" wire:navigate />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <div class="flex items-center gap-2 px-1 py-1.5 text-center text-sm flex-col">
            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()"
                size="xl"class="rounded-full! after:rounded-full! bg-white text-primary font-bold font-sansation" />
            <div class="grid flex-1 leading-tight items-center">
                <flux:heading class="truncate text-base tracking-widest">{{ auth()->user()->name }}</flux:heading>
                <flux:text class="truncate text-xs tracking-widest">
                    {{ '@' }}{{ auth()->user()->email }}
                </flux:text>
            </div>
        </div>

        @php
            use Illuminate\Support\Facades\Blade;
            use Illuminate\Support\HtmlString;

            $menu_items = [
                [
                    'name' => 'Home',
                    'route' => 'admin.dashboard',
                    'icon' => '<x-icons.home class="size-5 fill-current" />',
                ],
                [
                    'name' => 'Bookings',
                    'route' => 'admin.dashboard',
                    'icon' => '<x-icons.home class="size-5 fill-current" />',
                ],
                [
                    'name' => 'Chat',
                    'route' => 'admin.dashboard',
                    'icon' => '<x-app-logo-icon class="size-5 fill-current" />',
                ],
                [
                    'name' => 'Profile',
                    'route' => 'admin.dashboard',
                    'icon' => '<x-app-logo-icon class="size-5 fill-current" />',
                ],
            ];
        @endphp

        <flux:sidebar.nav class="space-y-6">
            @foreach ($menu_items as $item)
                <x-sidebar-menu-item name="{{ $item['name'] }}" :href="route($item['route'])" :current="request()->routeIs($item['route'])">
                    {{ new HtmlString(Blade::render($item['icon'])) }}
                </x-sidebar-menu-item>
            @endforeach
        </flux:sidebar.nav>

        <flux:spacer />

        <img src="{{ asset('storage/img/sidebar-pattern.png') }}" class="w-full absolute bottom-0 left-0 -z-50"
            alt="">

    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
