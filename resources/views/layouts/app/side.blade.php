<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>


<body class="min-h-screen bg-white dark:bg-zinc-800 antialiased">
    <flux:sidebar sticky collapsible="mobile"
        class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <flux:sidebar.brand href="#" logo="{{ asset('storage/img/logo.png') }}" class="font-sansation"
                logo:dark="{{ asset('storage/img/logo.png') }}" :name="config('app.name', 'Laravel')" />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>
        <flux:sidebar.search placeholder="Search..." />


        @php
            use Illuminate\Support\Facades\Blade;
            use Illuminate\Support\HtmlString;

            $menu_items = [
                [
                    'name' => 'Home',
                    'route' => 'admin.dashboard',
                    'icon' => 'home',
                ],
                [
                    'name' => 'Bookings',
                    'route' => 'admin.categories',
                    'icon' => 'clipboard-document-check',
                ],
                [
                    'name' => 'Chat',
                    'route' => 'admin.categories',
                    'icon' => 'chat-bubble-left-right',
                ],
                [
                    'name' => 'Profile',
                    'route' => 'admin.categories',
                    'icon' => 'user',
                ],
            ];
        @endphp

        <flux:sidebar.nav>
            @foreach ($menu_items as $item)
                <flux:sidebar.item icon="{{ $item['icon'] }}" :href="route($item['route'])"
                    :current="request()->routeIs($item['route'])">{{ $item['name'] }}</flux:sidebar.item>
            @endforeach
        </flux:sidebar.nav>
        <flux:sidebar.spacer />

        <flux:card class="space-y-2 relative overflow-hidden flex flex-col items-center justify-center bg-primary/50">
            <flux:text class="text-center">{{ __('Join over 5,000+ users who uses the app') }}</flux:text>
            <flux:avatar.group>
                <flux:avatar circle size="xs" src="https://unavatar.io/x/taylorotwell" />
                <flux:avatar circle size="xs" src="https://unavatar.io/x/adamwathan" />
                <flux:avatar circle size="xs" src="https://unavatar.io/x/adamwathan" />
                <flux:avatar circle size="xs" src="https://unavatar.io/x/jeffrey_way" />
                <flux:avatar circle size="xs" src="https://unavatar.io/x/jeffrey_way" />
                <flux:avatar circle size="xs">99+</flux:avatar>
            </flux:avatar.group>
            <flux:heading size="xl" class="text-center">{{ __('Get App Now') }}
            </flux:heading>
            <div class="flex justify-center items-center gap-2 flex-col">
                <flux:button class="bg-white text-primary font-bold font-sansation cursor-pointer" variant="primary">
                    <x-slot name="icon">
                        <i class="fa-brands fa-google-play text-primary text-base"></i>
                    </x-slot>
                    Playstore
                </flux:button>
                <flux:button class="bg-white text-primary font-bold font-sansation cursor-pointer" variant="primary">
                    <x-slot name="icon">
                        <i class="fa-brands fa-app-store text-primary text-base"></i>
                    </x-slot>
                    App Store
                </flux:button>
            </div>
        </flux:card>

        <flux:dropdown position="top" align="start" class="max-lg:hidden">
            <flux:sidebar.profile avatar="https://fluxui.dev/img/demo/user.png" name="Olivia Martin" />
            <flux:menu>
                <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                    <flux:menu.radio>Truly Delta</flux:menu.radio>
                </flux:menu.radio.group>
                <flux:menu.separator />
                <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>
    <flux:header
        class="block! lg:flex! bg-white lg:bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
        <flux:navbar class="lg:hidden w-full">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
            <flux:dropdown position="top" align="start">
                <flux:profile avatar="https://fluxui.dev/img/demo/user.png" />
                <flux:menu>
                    <flux:menu.radio.group>
                        <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                        <flux:menu.radio>Truly Delta</flux:menu.radio>
                    </flux:menu.radio.group>
                    <flux:menu.separator />
                    <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
                </flux:menu>
            </flux:dropdown>
        </flux:navbar>
        {{-- <flux:navbar scrollable>
            <flux:navbar.item href="#" current>Dashboard</flux:navbar.item>
            <flux:navbar.item badge="32" href="#">Orders</flux:navbar.item>
            <flux:navbar.item href="#">Catalog</flux:navbar.item>
            <flux:navbar.item href="#">Configuration</flux:navbar.item>
        </flux:navbar> --}}

        <flux:dropdown class="ml-auto">
            <flux:button icon:trailing="bell-alert"></flux:button>

            <flux:menu>
                {{-- <flux:menu.group heading="Account">
                    <flux:menu.item>Profile</flux:menu.item>
                    <flux:menu.item>Permissions</flux:menu.item>
                </flux:menu.group>

                <flux:menu.group heading="Billing">
                    <flux:menu.item>Transactions</flux:menu.item>
                    <flux:menu.item>Payouts</flux:menu.item>
                    <flux:menu.item>Refunds</flux:menu.item>
                </flux:menu.group> --}}

                <flux:menu.item>
                    <div class="flex items-center gap-2 sm:gap-4 cursor-pointer">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Category Change</flux:heading>
                            <flux:text class="max-sm:hidden">
                                <strong>Repair</strong> category was just changed to <strong>Car Repair</strong>
                            </flux:text>
                        </div>
                    </div>
                </flux:menu.item>
                <flux:menu.separator />
                <flux:menu.item>
                    <div class="flex items-center gap-2 sm:gap-4 cursor-pointer">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>John Doe</flux:heading>
                            <flux:text class="max-sm:hidden flex items-center">
                                <flux:icon.chevron-double-right class="size-4" />
                                Hello There
                            </flux:text>
                        </div>
                    </div>
                </flux:menu.item>
                <flux:menu.separator />
                <flux:menu.item>
                    <div class="flex items-center gap-2 sm:gap-4 cursor-pointer">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Expert Accepted</flux:heading>
                            <flux:text class="max-sm:hidden">
                                <strong>John P.</strong> just accepted your booking
                            </flux:text>
                        </div>
                    </div>
                </flux:menu.item>
                <flux:menu.separator />
                <flux:menu.item>
                    <div class="flex items-center gap-2 sm:gap-4 cursor-pointer">
                        <flux:avatar circle size="lg" class="max-sm:size-8"
                            src="https://unavatar.io/github/calebporzio" />
                        <div class="flex flex-col">
                            <flux:heading>Service Booked</flux:heading>
                            <flux:text class="max-sm:hidden">
                                You just booked for a <strong>Car Repair</strong> service
                            </flux:text>
                        </div>
                    </div>
                </flux:menu.item>
                <flux:menu.separator />
                <flux:button variant="primary" class="w-full">See All Notifications</flux:button>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    {{-- <flux:card class="space-y-6">
                <div class="flex">
                    <div class="flex-1">
                        <flux:heading>{{ __('Repairs') }}</flux:heading>

                        <flux:text class="mt-2">
                            <flux:heading size="xl">{{ __('Introduction to Algorithms') }}</flux:heading>
                            <flux:text class="mt-2">{{ __('Topic: Sorting Algorithms Overview') }}</flux:text>
                        </flux:text>
                    </div>

                    <div class="-mx-2 -mt-2">
                        <flux:badge color="green">{{ __('Live') }}</flux:badge>
                    </div>
                </div>

                <div class="flex gap-2 items-end">
                    <flux:spacer />
                    <flux:heading size="xl" class="text-accent-content text-4xl">{{ __('04:42') }}
                    </flux:heading>
                    <flux:text>{{ __('of 5 minutes') }}</flux:text>
                </div>
            </flux:card> --}}
    @fluxScripts
</body>

</html>
