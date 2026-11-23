<?php

use Livewire\Volt\Component;
use Spatie\Permission\Models\{Role, Permission};
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Flux\Flux;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Database\Eloquent\Collection;

new #[Layout('layouts::app', ['title' => 'Roles'])] class extends Component {
    use WithPagination;

    #[Validate('required|min:3')]
    public string $role = '';

    #[Validate('sometimes|array')]
    public $permissions_checked = [];

    public int $per_page = 10;
    public bool $is_editing = false;
    public ?Role $editingRole = null;

    public Collection $permissions;

    public function mount()
    {
        $isAdmin = auth()
            ->user()
            ->hasAnyRole(['admin', 'super-admin']);

        if (!$isAdmin) {
            $this->redirect(route('admin.dashboard'), navigate: true);
        }
        $this->permissions = Permission::latest()->get();
    }

    #[Computed]
    public function roles()
    {
        return Role::latest()->paginate($this->per_page);
    }

    public function add(): void
    {
        $this->attempt(
            action: function () {
                $this->validate();
                $payload = ['name' => $this->role];

                $permission_ids = [];
                if (count($this->permissions_checked) > 0) {
                    $permission_list_checked = Permission::whereIn('id', $this->permissions_checked)->get();
                    $permission_ids = $permission_list_checked->pluck('id')->toArray();
                }

                if ($this->is_editing) {
                    $this->editingRole->update($payload);
                    $this->editingRole->syncPermissions($permission_ids);
                } else {
                    $role = Role::create($payload);

                    if (count($permission_ids) > 0) {
                        $role->syncPermissions($permission_ids);
                    }
                }
            },
            onSuccess: fn() => Flux::toast(heading: 'Success', text: $this->is_editing ? 'Role updated successfully' : 'Role created successfully', variant: 'success'),
            onFailureMessage: $this->is_editing ? 'Something went wrong while updating this role.' : 'Something went wrong while creating this role.',
            resetForm: true,
        );
    }

    public function edit(int $id): void
    {
        $this->attempt(
            action: function () use ($id) {
                $this->editingRole = Role::findOrFail($id);
                $this->role = $this->editingRole->name;
                $this->is_editing = true;
                $this->permissions_checked = $this->editingRole->permissions->pluck('id')->toArray();
            },
            onFailureMessage: 'That role no longer exists. It may have already been deleted.',
        );
    }

    public function cancelEdit(): void
    {
        $this->reset(['role', 'is_editing', 'editingRole', 'permissions_checked']);
    }

    public function delete(int $id): void
    {
        $this->is_editing = false;
        $this->attempt(action: fn() => Role::findOrFail($id)->delete(), onSuccess: fn() => Flux::toast(heading: 'Success', text: 'Role deleted successfully', variant: 'success'), onFailureMessage: 'That role no longer exists. It may have already been deleted.');
    }

    private function attempt(callable $action, ?callable $onSuccess = null, string $onFailureMessage = 'Something went wrong.', bool $resetForm = false): void
    {
        try {
            $action();
        } catch (ModelNotFoundException) {
            Flux::toast(heading: 'Error', text: 'That role no longer exists. It may have already been deleted.', variant: 'danger');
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
            $this->reset(['role', 'is_editing', 'editingRole', 'permissions_checked']);
        }

        unset($this->roles);
    }
}; ?>

<x-pages::team.layout :heading="__('Roles')" :subheading="__('Manage your team roles')">
    <div class="md:grid-cols-3 grid gap-8 w-full">
        <form wire:submit="add" class="my-6 w-full space-y-6 px-2">
            <flux:input wire:model="role" :label="__('Role Name')" type="text" required autofocus autocomplete="role" />

            <flux:checkbox.group wire:model="permissions_checked" label="Permissions" variant="pills"
                class="max-h-24 h-full overflow-y-auto ">
                @forelse ($this->permissions as $permission)
                    <flux:checkbox :label="$permission->name" :value="$permission->id" class="cursor-pointer" />
                @empty
                    <flux:text>{{ __('No permission present') }}</flux:text>
                @endforelse
            </flux:checkbox.group>

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit" class="w-full" data-test="add-role-button">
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
            <flux:table :paginate="$this->roles">
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    <flux:table.column align="end">Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->roles as $role)
                        <flux:table.row :key="$role->id">
                            <flux:table.cell variant="strong">{{ $role->name }}</flux:table.cell>
                            <flux:table.cell class="py-0" align="end">
                                <flux:dropdown>
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                    </flux:button>

                                    <flux:menu>
                                        <flux:menu.item icon="pencil" wire:click="edit({{ $role->id }})">Edit
                                        </flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item variant="danger" icon="trash"
                                            wire:click="delete({{ $role->id }})" wire:confirm='Delete this role?'>
                                            Delete
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>

                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell align="center" colspan="2" variant="strong" class="py-12">
                                {{ __('No Role present') }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-pages::team.layout>
