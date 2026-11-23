<?php

use Livewire\Volt\Component;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Flux\Flux;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('layouts::app', ['title' => 'Permissions'])] class extends Component {
    use WithPagination;

    #[Validate('required|min:3')]
    public string $permission = '';

    public int $per_page = 10;
    public bool $is_editing = false;
    public ?Permission $editingPermission = null;

    public function mount()
    {
        $isAdmin = auth()
            ->user()
            ->hasAnyRole(['admin', 'super-admin']);

        if (!$isAdmin) {
            $this->redirect(route('admin.dashboard'), navigate: true);
        }
    }

    #[Computed]
    public function permissions()
    {
        return Permission::latest()->paginate($this->per_page);
    }

    public function add(): void
    {
        $this->attempt(
            action: function () {
                $this->validate();
                $this->is_editing ? $this->editingPermission->update(['name' => $this->permission]) : Permission::create(['name' => $this->permission]);
            },
            onSuccess: fn() => Flux::toast(heading: 'Success', text: $this->is_editing ? 'Permission updated successfully' : 'Permission created successfully', variant: 'success'),
            onFailureMessage: $this->is_editing ? 'Something went wrong while updating this permission.' : 'Something went wrong while creating this permission.',
            resetForm: true,
        );
    }

    public function edit(int $id): void
    {
        $this->attempt(
            action: function () use ($id) {
                $this->editingPermission = Permission::findOrFail($id);
                $this->permission = $this->editingPermission->name;
                $this->is_editing = true;
            },
            onFailureMessage: 'That permission no longer exists. It may have already been deleted.',
        );
    }

    public function cancelEdit(): void
    {
        $this->reset(['permission', 'is_editing', 'editingPermission']);
    }

    public function delete(int $id): void
    {
        $this->is_editing = false;
        $this->attempt(action: fn() => Permission::findOrFail($id)->delete(), onSuccess: fn() => 'Permission deleted successfully', onFailureMessage: 'That permission no longer exists. It may have already been deleted.');
    }

    private function attempt(callable $action, ?callable $onSuccess = null, string $onFailureMessage = 'Something went wrong.', bool $resetForm = false): void
    {
        try {
            $action();
        } catch (ModelNotFoundException) {
            Flux::toast(heading: 'Error', text: 'That permission no longer exists. It may have already been deleted.', variant: 'danger');
            return;
        } catch (\Throwable $e) {
            report($e); // logs to storage/logs/laravel.log with full trace
            Flux::toast(heading: 'Error', text: $e->getMessage() ?? $onFailureMessage, variant: 'danger');
            return;
        }

        if ($onSuccess) {
            $onSuccess();
        }

        if ($resetForm) {
            $this->reset(['permission', 'is_editing', 'editingPermission']);
        }

        unset($this->permissions);
    }
}; ?>

<x-pages::team.layout :heading="__('Permissions')" :subheading="__('Manage your team permissions')">
    <div class="md:grid-cols-3 grid gap-8 w-full">
        <form wire:submit="add" class="my-6 w-full space-y-6">
            <flux:input wire:model="permission" :label="__('Permission Name')" type="text" required autofocus
                autocomplete="permission" />

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit" class="w-full" data-test="add-permission-button">
                    {{ __($is_editing ? 'Update' : 'Add') }}
                </flux:button>

                @if ($is_editing)
                    <flux:button variant="ghost" type="button" wire:click="cancelEdit">
                        {{ __('Cancel') }}
                    </flux:button>
                @endif
            </div>
        </form>

        <div class="md:col-span-2">
            <flux:table :paginate="$this->permissions">
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    <flux:table.column align="end">Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->permissions as $permission)
                        <flux:table.row :key="$permission->id">
                            <flux:table.cell variant="strong">{{ $permission->name }}</flux:table.cell>
                            <flux:table.cell class="py-0" align="end">
                                <flux:dropdown>
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                    </flux:button>

                                    <flux:menu>
                                        <flux:menu.item icon="pencil" wire:click="edit({{ $permission->id }})">Edit
                                        </flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item variant="danger" icon="trash"
                                            wire:click="delete({{ $permission->id }})"
                                            wire:confirm='Delete this permission?'>
                                            Delete
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>

                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell align="center" colspan="2" variant="strong" class="py-12">
                                {{ __('No Permission present') }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-pages::team.layout>
