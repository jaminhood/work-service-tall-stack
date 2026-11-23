<?php

use Livewire\Volt\Component;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Flux\Flux;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use App\Models\Menu;
use App\Models\Page;

new #[Layout('layouts::app', ['title' => 'Menus'])] class extends Component {
    use WithPagination;

    #[Validate('required|min:3')]
    public string $name = '';
    #[Validate('required')]
    public string $position = '';
    #[Validate('required|array|min:1')]
    public array $pages_checked = [];

    public int $per_menu = 10;
    public bool $is_editing = false;
    public ?Menu $menu = null;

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
    public function pages()
    {
        return Page::latest()->paginate(5, pageName: 'pages');
    }

    #[Computed]
    public function menus()
    {
        return Menu::latest()->paginate($this->per_menu, pageName: 'menus');
    }

    public function add(): void
    {
        $this->attempt(
            action: function () {
                $this->validate();

                $payload = [
                    'name' => $this->name,
                    'position' => $this->position,
                ];

                $syncData = collect($this->pages_checked)->mapWithKeys(fn($pageId, $order) => [$pageId => ['order' => $order]])->toArray();

                if ($this->is_editing) {
                    $this->menu->update($payload);
                    $this->menu->pages()->sync($syncData);
                } else {
                    $menu = Menu::create($payload);
                    $menu->pages()->sync($syncData);
                }
            },
            onSuccess: fn() => Flux::toast(heading: 'Success', text: $this->is_editing ? 'Menu updated successfully' : 'Menu created successfully', variant: 'success'),
            onFailureMessage: $this->is_editing ? 'Something went wrong while updating this menu.' : 'Something went wrong while creating this menu.',
            resetForm: true,
        );
    }

    public function edit(int $menu_id): void
    {
        $this->attempt(
            action: function () use ($menu_id) {
                $this->menu = Menu::findOrFail($menu_id);
                $this->name = $this->menu->name;
                $this->position = $this->menu->position;
                $this->is_editing = true;
                $this->pages_checked = $this->menu->pages->pluck('id')->toArray();
            },
            onFailureMessage: 'That menu no longer exists. It may have already been deleted.',
        );
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'position', 'is_editing', 'menu', 'pages_checked']);
    }

    public function delete(int $id): void
    {
        $this->is_editing = false;
        $this->attempt(
            action: function () use ($id) {
                $menu = Menu::findOrFail($id);
                $menu->delete();
            },
            onSuccess: fn() => Flux::toast(heading: 'Success', text: 'Menu deleted successfully', variant: 'success'),
            onFailureMessage: 'That menu no longer exists. It may have already been deleted.',
        );
    }

    private function attempt(callable $action, ?callable $onSuccess = null, string $onFailureMessage = 'Something went wrong.', bool $resetForm = false): void
    {
        try {
            $action();
        } catch (ModelNotFoundException) {
            Flux::toast(heading: 'Error', text: 'That menu no longer exists. It may have already been deleted.', variant: 'danger');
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
            $this->reset(['name', 'position', 'is_editing', 'menu', 'pages_checked']);
        }

        unset($this->menus);
    }
}; ?>

<x-pages::pages.layout :heading="__('Menus')" :subheading="__('Manage your menus')">
    <div class="md:grid-cols-3 grid gap-8 w-full">
        <form wire:submit="add" class="my-6 w-full space-y-4 px-2">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <flux:select wire:model="position" :label="__('Position')" placeholder="Choose position...">
                <flux:select.option value="admin-sidebar">Admin Sidebar</flux:select.option>
                <flux:select.option value="frontend-nav-menu">Frontend Nav Menu</flux:select.option>
            </flux:select>

            <flux:checkbox.group wire:model="pages_checked" label="Pages" variant="cards" class="flex-col"
                class="max-h-24 h-full overflow-y-auto">
                @forelse ($this->pages as $page)
                    <flux:checkbox :value="$page->id" icon="cube" class="capitalize" :label="$page->name"
                        description="{{ $page->group }} page" />
                @empty
                @endforelse
            </flux:checkbox.group>

            <flux:pagination :paginator="$this->pages" />

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit" class="w-full" data-test="add-menu-button">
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
            <flux:table :paginate="$this->menus">
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    <flux:table.column>Pages</flux:table.column>
                    <flux:table.column align="end">Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->menus as $menu)
                        <flux:table.row :key="$menu->id">
                            <flux:table.cell variant="strong">{{ $menu->name }}</flux:table.cell>
                            <flux:table.cell variant="strong">
                                @if ($menu->group === 'guest')
                                    <flux:badge size="sm" variant="subtle">Public</flux:badge>
                                @else
                                    @forelse ($menu->pages as $page)
                                        <flux:badge size="sm">{{ $page->name }}</flux:badge>
                                    @empty
                                    @endforelse
                                @endif

                            </flux:table.cell>
                            <flux:table.cell class="py-0" align="end">
                                <flux:dropdown>
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                    </flux:button>

                                    <flux:menu>
                                        <flux:menu.item icon="pencil" wire:click="edit({{ $menu->id }})">
                                            Edit
                                        </flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item variant="danger" icon="trash"
                                            wire:click="delete({{ $menu->id }})" wire:confirm='Delete this menu?'>
                                            Delete
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>

                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell align="center" colspan="2" variant="strong" class="py-12">
                                {{ __('No Menu present') }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-pages::pages.layout>
