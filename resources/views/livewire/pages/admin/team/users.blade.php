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
use App\Models\User;

new #[Layout('layouts::app', ['title' => 'Users'])] class extends Component {
    use WithPagination;

    #[Validate('required|min:3')]
    public string $name = '';
    #[Validate('required|email|min:3')]
    public string $email = '';
    #[Validate('required|min:3')]
    public string $password = '';
    #[Validate('required|integer|exists:roles,id')]
    public ?int $role_checked = null;

    public int $per_page = 10;
    public bool $is_editing = false;
    public ?User $editingUser = null;

    public Collection $roles;

    public function mount()
    {
        $isAdmin = auth()
            ->user()
            ->hasAnyRole(['admin', 'super-admin']);

        if (!$isAdmin) {
            $this->redirect(route('admin.dashboard'), navigate: true);
        }

        $this->roles = Role::latest()->get();
    }

    #[Computed]
    public function users()
    {
        return User::latest()->paginate($this->per_page);
    }

    public function add(): void
    {
        $this->attempt(
            action: function () {
                $this->validate();
                $payload = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => bcrypt($this->password),
                ];

                $role = Role::findOrFail($this->role_checked);

                if ($this->is_editing) {
                    $this->editingUser->update($payload);
                    $this->editingUser->syncRoles($role);
                } else {
                    User::create($payload)->assignRole($role);
                }
            },
            onSuccess: fn() => Flux::toast(heading: 'Success', text: $this->is_editing ? 'User updated successfully' : 'User created successfully', variant: 'success'),
            onFailureMessage: $this->is_editing ? 'Something went wrong while updating this user.' : 'Something went wrong while creating this user.',
            resetForm: true,
        );
    }

    public function edit(int $id): void
    {
        $this->attempt(
            action: function () use ($id) {
                $this->editingUser = User::findOrFail($id);
                $this->name = $this->editingUser->name;
                $this->email = $this->editingUser->email;
                $this->is_editing = true;
                $this->role_checked = $this->editingUser->roles->pluck('id')->first();
            },
            onFailureMessage: 'That user no longer exists. It may have already been deleted.',
        );
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'email', 'password', 'is_editing', 'editingUser', 'role_checked']);
    }

    public function delete(int $id): void
    {
        $this->is_editing = false;
        $this->attempt(action: fn() => User::findOrFail($id)->delete(), onSuccess: fn() => Flux::toast(heading: 'Success', text: 'User deleted successfully', variant: 'success'), onFailureMessage: 'That user no longer exists. It may have already been deleted.');
    }

    private function attempt(callable $action, ?callable $onSuccess = null, string $onFailureMessage = 'Something went wrong.', bool $resetForm = false): void
    {
        try {
            $action();
        } catch (ModelNotFoundException) {
            Flux::toast(heading: 'Error', text: 'That user no longer exists. It may have already been deleted.', variant: 'danger');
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
            $this->reset(['name', 'email', 'password', 'is_editing', 'editingUser', 'role_checked']);
        }

        unset($this->users);
    }
}; ?>

<x-pages::team.layout :heading="__('Users')" :subheading="__('Manage your team users')">
    <div class="md:grid-cols-3 grid gap-8 w-full">
        <form wire:submit="add" class="my-6 w-full space-y-4 px-2">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />
            <flux:input wire:model="email" :label="__('Email')" type="email" required autofocus autocomplete="email" />
            <flux:input wire:model="password" :label="__('Password')" type="password" required autofocus
                autocomplete="password" />

            <flux:radio.group wire:model="role_checked" label="Roles" variant="pills"
                class="max-h-24 h-full overflow-y-auto ">
                @forelse ($this->roles as $role)
                    <flux:radio :label="$role->name" :value="$role->id" class="cursor-pointer" />
                @empty
                @endforelse
            </flux:radio.group>

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit" class="w-full" data-test="add-user-button">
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
            <flux:table :paginate="$this->users">
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    <flux:table.column>Email Address</flux:table.column>
                    <flux:table.column>Role</flux:table.column>
                    <flux:table.column align="end">Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->users as $user)
                        <flux:table.row :key="$user->id">
                            <flux:table.cell variant="strong">{{ $user->name }}</flux:table.cell>
                            <flux:table.cell variant="strong">{{ $user->email }}</flux:table.cell>
                            <flux:table.cell variant="strong">
                                @php
                                    $role = $user->roles()->pluck('name');
                                @endphp
                                @if (count($role) > 0)
                                    <flux:badge size="sm">{{ $role->first() }}</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell class="py-0" align="end">
                                <flux:dropdown>
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                    </flux:button>

                                    <flux:menu>
                                        <flux:menu.item icon="pencil" wire:click="edit({{ $user->id }})">
                                            Edit
                                        </flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item variant="danger" icon="trash"
                                            wire:click="delete({{ $user->id }})" wire:confirm='Delete this user?'>
                                            Delete
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>

                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell align="center" colspan="2" variant="strong" class="py-12">
                                {{ __('No User present') }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-pages::team.layout>
