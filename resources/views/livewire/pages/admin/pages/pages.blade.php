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
use App\Models\Page;
use Symfony\Component\Process\Process;

new #[Layout('layouts::app', ['title' => 'Pages'])] class extends Component {
    use WithPagination;

    #[Validate('required|min:3')]
    public string $name = '';
    #[Validate('required')]
    public string $group_checked = '';
    #[Validate('sometimes|array')]
    public array $roles_checked = [];

    public int $per_page = 10;
    public bool $is_editing = false;
    public ?Page $page = null;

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
    public function pages()
    {
        return Page::latest()->paginate($this->per_page);
    }

    public function add(): void
    {
        $is_editing = $this->is_editing;
        $page = null;

        $this->attempt(
            action: function () use ($is_editing, &$page) {
                $this->validate();

                $payload = [
                    'name' => $this->name,
                    'group' => $this->group_checked,
                ];

                $roles = collect();
                if (count($this->roles_checked) > 0) {
                    $roles = Role::whereIn('id', (array) $this->roles_checked)->get();
                }

                if ($is_editing) {
                    $page = $this->page;
                    $page->update($payload);

                    if (count($this->roles_checked) > 0) {
                        $oldAbilities = array_values($page->abilities());
                        Role::permission($oldAbilities)->get()->each(fn($r) => $r->revokePermissionTo($oldAbilities));

                        $roles->each(fn($r) => $r->givePermissionTo(array_values($page->abilities())));
                    }
                } else {
                    $process = new Process([PHP_BINARY, base_path('artisan'), 'make:volt-page', $this->name, $this->group_checked === 'auth' ? '--auth' : '--guest']);

                    $process->setTimeout(30);
                    $process->run();

                    if (!$process->isSuccessful()) {
                        throw new Exception('Failed to generate page: ' . $process->getErrorOutput(), 1);
                    }

                    $page = Page::latest()->first();

                    if ($page && count($this->roles_checked) > 0) {
                        $roles->each(fn($r) => $r->givePermissionTo(array_values($page->abilities())));
                    }
                }
            },
            onSuccess: function () use ($is_editing, &$page) {
                return Flux::toast(
                    heading: 'Success',
                    text: $is_editing ? 'Page updated successfully' : 'Page created successfully',
                    variant: 'success',
                    link: [
                        'text' => 'View page',
                        'href' => $page->group == 'guest' ? route($page->slug) : route("admin.{$page->slug}"),
                        'navigate' => true,
                    ],
                );
            },

            onFailureMessage: $is_editing ? 'Something went wrong while updating this page.' : 'Something went wrong while creating this page.',
            resetForm: true,
        );
    }

    public function edit(int $page_id): void
    {
        $this->attempt(
            action: function () use ($page_id) {
                $this->page = Page::findOrFail($page_id);
                $this->name = $this->page->name;
                $this->group_checked = $this->page->group;
                $this->is_editing = true;
                $this->roles_checked = $this->page->roles->pluck('id')->toArray();
            },
            onFailureMessage: 'That page no longer exists. It may have already been deleted.',
        );
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'group_checked', 'is_editing', 'page', 'roles_checked']);
    }

    public function delete(int $id): void
    {
        $this->is_editing = false;
        $this->attempt(
            action: function () use ($id) {
                $page = Page::findOrFail($id);
                $directory = $page->group === 'guest' ? 'frontend' : 'admin';
                $component = "pages.{$directory}.{$page->slug}";
                $path = resource_path('views/livewire/' . str_replace('.', '/', $component) . '.blade.php');

                if (file_exists($path)) {
                    unlink($path);
                }

                $page->delete();
            },
            onSuccess: fn() => Flux::toast(heading: 'Success', text: 'Page deleted successfully', variant: 'success'),
            onFailureMessage: 'That page no longer exists. It may have already been deleted.',
        );
    }

    private function attempt(callable $action, ?callable $onSuccess = null, string $onFailureMessage = 'Something went wrong.', bool $resetForm = false): void
    {
        try {
            $action();
        } catch (ModelNotFoundException) {
            Flux::toast(heading: 'Error', text: 'That page no longer exists. It may have already been deleted.', variant: 'danger');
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
            $this->reset(['name', 'group_checked', 'is_editing', 'page', 'roles_checked']);
        }

        unset($this->pages);
    }
}; ?>

<x-pages::pages.layout :heading="__('Pages')" :subheading="__('Manage your pages')">
    <div class="md:grid-cols-3 grid gap-8 w-full">
        <form wire:submit="add" class="my-6 w-full space-y-4 px-2">
            <flux:input wire:model="name" :disabled="$this->is_editing" :label="__('Name')" type="text" required
                autofocus autocomplete="name"
                description="Parent and child routes should be separated usinga full stop `.`" />

            <flux:radio.group wire:model="group_checked" label="Group" variant="pills"
                class="max-h-24 h-full overflow-y-auto">
                @forelse (['guest', 'auth'] as $group)
                    <flux:radio :label="$group" :value="$group" class="cursor-pointer" />
                @empty
                @endforelse
            </flux:radio.group>

            <flux:checkbox.group wire:model="roles_checked" label="Roles" variant="pills"
                class="max-h-24 h-full overflow-y-auto">
                @forelse ($this->roles as $role)
                    <flux:checkbox :label="$role->name" :value="$role->id" class="cursor-pointer" />
                @empty
                @endforelse
            </flux:checkbox.group>

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit" class="w-full" data-test="add-page-button">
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
            <flux:table :paginate="$this->pages">
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    <flux:table.column>Roles</flux:table.column>
                    <flux:table.column align="end">Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->pages as $page)
                        <flux:table.row :key="$page->id">
                            <flux:table.cell variant="strong">
                                <a target="_blank"
                                    href="{{ $page->group == 'guest' ? route($page->slug) : route("admin.{$page->slug}") }}">
                                    {{ $page->name }}
                                </a>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">
                                @if ($page->group === 'guest')
                                    <flux:badge size="sm" variant="subtle">Public</flux:badge>
                                @else
                                    @forelse ($page->roles as $role)
                                        <flux:badge size="sm">{{ $role->name }}</flux:badge>
                                    @empty
                                    @endforelse
                                @endif

                            </flux:table.cell>
                            <flux:table.cell class="py-0" align="end">
                                <flux:dropdown>
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                    </flux:button>

                                    <flux:menu>
                                        <flux:menu.item icon="pencil" wire:click="edit({{ $page->id }})">
                                            Edit
                                        </flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item variant="danger" icon="trash"
                                            wire:click="delete({{ $page->id }})" wire:confirm='Delete this page?'>
                                            Delete
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>

                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell align="center" colspan="2" variant="strong" class="py-12">
                                {{ __('No Page present') }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-pages::pages.layout>
