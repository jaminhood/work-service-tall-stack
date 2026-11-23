<?php

use App\Models\Contact;
use Livewire\WithPagination;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

new #[Layout('layouts::app', ['title' => 'Contact Us'])] class extends Component {
    use WithPagination;

    public ?Contact $contact = null;

    #[Computed]
    public function contacts()
    {
        return Contact::latest()->paginate(10, pageName: 'contact_us');
    }

    public function clickContact(?Contact $contact = null)
    {
        $this->contact = $contact;
    }
}; ?>

<div>
    <div class="relative mb-6 w-full space-y-6">
        <flux:heading class="capitalize" size="xl" level="1">{{ __('contact us') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <div class="md:grid-cols-3 grid gap-8 w-full">
            <div class="p-4 {{ $this->contact !== null ? 'md:col-span-2' : 'md:col-span-3' }}" wire:transition>
                <flux:table :paginate="$this->contacts">
                    <flux:table.columns>
                        <flux:table.column>Name</flux:table.column>
                        <flux:table.column>Email</flux:table.column>
                        <flux:table.column>Subject</flux:table.column>
                        <flux:table.column align="end">Actions</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse ($this->contacts as $contact)
                            <flux:table.row wire:transition :key="$contact->id"
                                wire:click="clickContact({{ $contact }})" class="cursor-pointer">
                                <flux:table.cell variant="strong">{{ $contact->name }}</flux:table.cell>
                                <flux:table.cell>{{ $contact->email }}</flux:table.cell>
                                <flux:table.cell>{{ $contact->subject }}</flux:table.cell>
                                <flux:table.cell class="py-0" align="end">
                                    <flux:dropdown>
                                        <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                        </flux:button>

                                        <flux:menu>
                                            <flux:menu.item icon="pencil" wire:click="edit({{ $contact->id }})">
                                                Edit
                                            </flux:menu.item>
                                            <flux:menu.separator />
                                            <flux:menu.item variant="danger" icon="trash"
                                                wire:click="delete({{ $contact->id }})"
                                                wire:confirm='Delete this menu?'>
                                                Delete
                                            </flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>

                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell align="center" colspan="4" variant="strong" class="py-12">
                                    {{ __('No Menu present') }}
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>
            </div>

            @if ($this->contact)
                <div wire:transition class="transition-all ease-in-out duration-300">
                    <flux:card size="sm" class="hover:bg-zinc-50 dark:hover:bg-zinc-700 h-140 flex flex-col">
                        <div class="space-y-4">
                            <flux:heading size="xl" class="flex items-center gap-2">
                                {{ $this->contact->name }}
                                <flux:icon name="envelope" class="ml-auto text-zinc-400" variant="solid" />
                            </flux:heading>
                            <flux:subheading class="flex items-center gap-2">
                                <flux:icon name="arrow-uturn-right" class="text-zinc-400 size-4" />
                                {{ $this->contact->email }}
                            </flux:subheading>
                            <flux:heading>{{ $this->contact->subject }}</flux:heading>
                            <flux:text>{{ $this->contact->message }}</flux:text>
                        </div>

                        <flux:spacer />

                        <div class="space-x-2 flex">
                            <flux:button variant="primary" class="w-full cursor-pointer">Send Email</flux:button>
                            <flux:button variant="ghost" class="w-full cursor-pointer" wire:click="clickContact">
                                Close
                            </flux:button>
                        </div>
                    </flux:card>
                </div>
            @endif
        </div>
    </div>
</div>
