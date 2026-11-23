<?php

use App\Models\Applicant;
use Livewire\WithPagination;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

new #[Layout('layouts::app', ['title' => 'Applicants'])] class extends Component {
    use WithPagination;

    public ?Applicant $applicant = null;

    #[Computed]
    public function applicants()
    {
        return Applicant::latest()->paginate(10, pageName: 'applicant_us');
    }

    public function clickApplicant(?Applicant $applicant = null)
    {
        $this->applicant = $applicant;
    }
}; ?>

<div>
    <div class="relative mb-6 w-full space-y-6">
        <flux:heading class="capitalize" size="xl" level="1">{{ __('applicants') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>


    <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <div class="md:grid-cols-3 grid gap-8 w-full">
            <div class="p-4 md:col-span-3" wire:transition>
                <flux:table :paginate="$this->applicants">
                    <flux:table.columns>
                        <flux:table.column>Name</flux:table.column>
                        <flux:table.column>Email</flux:table.column>
                        <flux:table.column>Course</flux:table.column>
                        <flux:table.column align="end">Actions</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse ($this->applicants as $applicant)
                            <flux:table.row wire:transition :key="$applicant->id"
                                wire:click="clickApplicant({{ $applicant }})" class="cursor-pointer">
                                <flux:table.cell variant="strong">{{ $applicant->name }}</flux:table.cell>
                                <flux:table.cell>{{ $applicant->email }}</flux:table.cell>
                                <flux:table.cell>{{ $applicant->course }}</flux:table.cell>
                                <flux:table.cell class="py-0" align="end">
                                    <flux:dropdown>
                                        <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                        </flux:button>

                                        <flux:menu>
                                            <flux:menu.item icon="pencil" target="_blank"
                                                href="{{ asset('storage/' . $applicant->receipt_path) }}">
                                                view receipt
                                            </flux:menu.item>
                                            <flux:menu.separator />
                                            <flux:menu.item variant="danger" icon="trash"
                                                wire:click="delete({{ $applicant->id }})"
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
        </div>
    </div>
</div>
