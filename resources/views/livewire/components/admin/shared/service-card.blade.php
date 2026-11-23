<?php

use Livewire\Volt\Component;
use Flux\Flux;

new class extends Component {
    public $id = null;

    public function mount()
    {
        $this->id = rand();
    }
}; ?>

<div>
    <flux:modal.trigger name="view-detail-{{ $this->getId() }}">
        <flux:card class="space-y-6 relative p-0 overflow-hidden cursor-pointer">
            <div class="absolute inset-0 -z-10">
                <img src="{{ asset('storage/img/service-1.jpg') }}" class="w-full h-full object-cover" alt="">
            </div>
            <div class="relative z-10 bg-primary/80 p-4 mt-40 space-y-2">
                <flux:heading size="xl" class="text-center">{{ __('Car Repairs') }}</flux:heading>
                <flux:text class="text-center uppercase font-bold tracking-widest">Repairs</flux:text>
                <div class="flex justify-center items-center gap-1">
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star class="size-4 text-yellow-300" />
                    <flux:separator vertical />
                    <flux:text class="font-sansation uppercase font-bold">4.0</flux:text>
                </div>
            </div>
        </flux:card>
    </flux:modal.trigger>

    <flux:modal name="view-detail-{{ $this->getId() }}" flyout variant="floating" class="md:w-lg">
        <div class="space-y-4">
            <img src="{{ asset('storage/img/service-1.jpg') }}" alt="Car Repairs"
                class="w-full aspect-video object-cover rounded-2xl">
            <flux:heading size="xl">{{ __('Car Repairs') }}</flux:heading>
            <flux:text class="font-bold tracking-widest">Category: Repairs</flux:text>
            <div class="flex justify-between items-center">
                <div class="flex justify-center items-center gap-1">
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star variant="solid" class="size-4 text-yellow-300" />
                    <flux:icon.star class="size-4 text-yellow-300" />
                </div>
                <flux:text class="font-sansation uppercase font-bold">4.0</flux:text>
            </div>
            <flux:separator />
            <flux:text class="tracking-widest w-full text-justify">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias ut voluptas molestiae ratione,
                blanditiis eius dolore libero quae qui vitae eos. Placeat, dignissimos. Assumenda enim deserunt esse,
                magnam facere inventore est illo cumque officia nisi culpa ipsum, temporibus, ullam possimus debitis.
                Dolore sed cumque facere assumenda maxime laborum at quia quibusdam sequi! Cupiditate laborum,
                consequuntur quia quae culpa earum minima sed labore soluta architecto odit perferendis assumenda unde
                natus corrupti voluptatem? Quibusdam sint enim accusamus provident dolore corrupti doloremque assumenda
                consectetur sed quia suscipit molestias debitis et praesentium, tempora voluptate repudiandae aperiam
                nemo ab aspernatur id dignissimos quas. Harum, commodi.
            </flux:text>
            <flux:separator />
            <flux:text class="font-bold tracking-widest font-sansation">Experts available for service</flux:text>
            <livewire:components.admin.shared.expert-card />
            <flux:separator />
            <livewire:components.admin.shared.expert-card />
            <flux:separator />
            <flux:modal.trigger name="book-service-{{ $this->getId() }}">
                <flux:button variant="primary" class="w-full bg-primary text-white cursor-pointer hover:bg-primary/60">
                    Book This Service
                </flux:button>
            </flux:modal.trigger>
        </div>
    </flux:modal>

    <flux:modal name="book-service-{{ $this->getId() }}" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Car Repairs</flux:heading>
            </div>
            <div>
                <flux:modal.trigger name="change-location-{{ $this->getId() }}">
                    <flux:input label="Location" icon:trailing="pencil-square" placeholder="Your location" disabled />
                </flux:modal.trigger>
            </div>
            <flux:textarea label="Service needs" resize="none" placeholder="Tell us about your service needs..." />
            <div class="flex">
                <flux:spacer />
                <flux:button class="bg-primary text-white cursor-pointer hover:bg-primary/60" variant="primary">
                    Book Service
                </flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal name="change-location-{{ $this->getId() }}" class="min-w-80">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Change Location</flux:heading>
            </div>
            <flux:input label="Address line 1" placeholder="e.g. 1, example street" />
            <flux:input label="Country" placeholder="e.g. Nigeria" />
            <flux:input label="State" placeholder="e.g. Edo" />
            <flux:input label="City" placeholder="e.g. Benin City" />

            <div class="flex justify-between items-center">
                <flux:checkbox label="Save Address" value="save-address" />
                <flux:button class="bg-primary text-white cursor-pointer hover:bg-primary/60" variant="primary">
                    Continue
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
