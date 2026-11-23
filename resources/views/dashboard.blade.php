<x-layouts::app :title="__('Dashboard')">
    <flux:heading size="xl" level="1">Good afternoon, Olivia</flux:heading>
    <flux:text class="mb-6 mt-2 text-base">How can we help you today?</flux:text>

    <div class="grid grid-cols-3 gap-4">
        <div class="col-span-2 space-y-6">
            <flux:separator variant="subtle" />
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <div>
                        <flux:heading class="font-sansation text-lg! font-bold! mb-0!">
                            Categories
                        </flux:heading>
                    </div>
                    <div>
                        <flux:button variant="ghost" class="cursor-pointer">
                            View All
                        </flux:button>
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-8">
                    <livewire:components.admin.shared.category-card />
                    <livewire:components.admin.shared.category-card />
                    <livewire:components.admin.shared.category-card />
                    <livewire:components.admin.shared.category-card />
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <div>
                        <flux:heading class="font-sansation text-lg! font-bold! mb-0!">
                            Featured Services
                        </flux:heading>
                    </div>
                    <div>
                        <flux:button variant="ghost" class="cursor-pointer">
                            View All
                        </flux:button>
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-8">
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                    <livewire:components.admin.shared.service-card />
                </div>
            </div>

        </div>

        <div class="space-y-6">
            <livewire:components.admin.home.news />

            <flux:card>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <flux:heading>Recent Bookings</flux:heading>
                        <flux:text class="mt-1">Your latest booking activity.</flux:text>
                    </div>
                    <flux:button size="sm" icon="plus">Booking a Service</flux:button>
                </div>
                <flux:table bleed container:class="mt-6">
                    <flux:table.columns>
                        <flux:table.column>Service</flux:table.column>
                        <flux:table.column>Date</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                        <flux:table.column align="end">Amount</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        <flux:table.row>
                            <flux:table.cell>Lindsey Aminoff</flux:table.cell>
                            <flux:table.cell>Jul 29, 10:45 AM</flux:table.cell>
                            <flux:table.cell class="py-0">
                                <flux:badge color="green" size="sm">Paid</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">$49.00</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>Hanna Lubin</flux:table.cell>
                            <flux:table.cell>Jul 28, 2:15 PM</flux:table.cell>
                            <flux:table.cell class="py-0">
                                <flux:badge color="green" size="sm">Paid</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">$312.00</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>Kianna Bushevi</flux:table.cell>
                            <flux:table.cell>Jul 30, 4:05 PM</flux:table.cell>
                            <flux:table.cell class="py-0">
                                <flux:badge color="zinc" size="sm">Refunded</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">$132.00</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>Gustavo Geidt</flux:table.cell>
                            <flux:table.cell>Jul 27, 9:30 AM</flux:table.cell>
                            <flux:table.cell class="py-0">
                                <flux:badge color="green" size="sm">Paid</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">$31.00</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>Lindsey Aminoff</flux:table.cell>
                            <flux:table.cell>Jul 29, 10:45 AM</flux:table.cell>
                            <flux:table.cell class="py-0">
                                <flux:badge color="green" size="sm">Paid</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">$49.00</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.row>
                                <flux:table.cell>Gustavo Geidt</flux:table.cell>
                                <flux:table.cell>Jul 27, 9:30 AM</flux:table.cell>
                                <flux:table.cell class="py-0">
                                    <flux:badge color="green" size="sm">Paid</flux:badge>
                                </flux:table.cell>
                                <flux:table.cell variant="strong">$31.00</flux:table.cell>
                            </flux:table.row>
                    </flux:table.rows>
                </flux:table>
                <flux:button variant="primary" class="w-full bg-primary text-white cursor-pointer hover:bg-primary/60">
                    See All Bookings
                </flux:button>
            </flux:card>
        </div>
    </div>
</x-layouts::app>
