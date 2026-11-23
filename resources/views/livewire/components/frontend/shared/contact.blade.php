<?php

use Livewire\Volt\Component;
use App\Models\Contact;
use Livewire\Attributes\Validate;
use Flux\Flux;

new class extends Component {
    #[Validate('required|min:3')]
    public string $name = '';
    #[Validate('required|email')]
    public string $email = '';
    #[Validate('sometimes|string')]
    public string $subject = '';
    #[Validate('sometimes|string')]
    public string $message = '';

    public function submit()
    {
        $this->validate();
        Contact::create($this->pull());
        Flux::toast(heading: 'Success', text: 'Message sent successfully', variant: 'success');
        $this->reset();
    }
}; ?>

<x-section class="flex justify-center relative z-0">
    <flux:separator class="[&~span]:text-2xl!" text="{{ __('Get in touch with our team') }}" />
    <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-8 w-full mt-8 md:items-center">
        <div class="space-y-8 order-1">
            <flux:callout icon="envelope">
                <flux:callout.heading>Email</flux:callout.heading>
                <flux:callout.text>
                    You can reach Amanda, our customer service representative through
                    <flux:callout.link href="mailto:admin@nexbit-tech.com">admin@nexbit-tech.com</flux:callout.link>
                </flux:callout.text>
            </flux:callout>
            <flux:callout>
                <x-slot name="icon">
                    <i class="fa-brands fa-whatsapp"></i>
                </x-slot>
                <flux:callout.heading>WhatsApp</flux:callout.heading>
                <flux:callout.text>
                    You can reach us on WhatsApp through
                    <flux:callout.link href="https://wa.link/cd61mk">https://wa.link/cd61mk</flux:callout.link>
                </flux:callout.text>
            </flux:callout>
        </div>
        <div class="overflow-hidden rounded-xl min-h-80 h-full sm:order-4 sm:col-span-2 md:col-span-1 md:order-2">
            <img src="https://i.pinimg.com/736x/8f/a3/5c/8fa35c606b7c5fa6257b809270a84ea6.jpg"
                class="object-cover w-full h-full" />
        </div>
        <div class="order-3">
            <flux:text class="text-xl mb-4">
                {{ __('Get In Touch') }}
            </flux:text>
            <form class="space-y-4" wire:submit='submit'>
                <flux:input type="text" label="Name" wire:model='name' badge="required" required />
                <flux:input type="email" label="Email" badge="required" wire:model='email' required />
                <flux:input type="text" label="Subject" wire:model='subject' />
                <flux:textarea resize="none" label="Message" wire:model='message' />
                <flux:button variant="primary" class="w-full cursor-pointer" type="submit">{{ __('Send') }}</flux:button>
            </form>
        </div>
    </div>
</x-section>
