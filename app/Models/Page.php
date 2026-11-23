<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug', 'route', 'group'])]
class Page extends Model
{
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class)
            ->withPivot('order')
            ->withTimestamps();
    }

    protected static function booted(): void
    {
        static::created(function (Page $page) {
            if ($page->group !== 'auth') {
                return;
            }

            $permissions = collect(['create', 'read', 'update', 'delete'])
                ->map(fn($ability) => Permission::firstOrCreate([
                    'name' => "{$ability}-{$page->slug}",
                    'guard_name' => 'web',
                ]));

            Role::whereIn('name', ['admin', 'super-admin'])
                ->get()
                ->each(fn(Role $role) => $role->givePermissionTo($permissions));
        });

        static::deleting(function (Page $page) {
            $page->menus()->detach();

            if ($page->group === 'auth') {
                Permission::where('name', 'like', "%-{$page->slug}")->delete();
            }
        });
    }

    protected static function generateUniqueSlug(string $slug): string
    {
        if (! static::where('slug', $slug)->exists()) {
            return $slug;
        }

        $max = static::where('slug', 'like', "{$slug}-%")
            ->pluck('slug')
            ->map(fn($s) => (int) Str::after($s, "{$slug}-"))
            ->filter()
            ->max();

        return "{$slug}-" . (($max ?? 0) + 1);
    }

    public function abilities(): array
    {
        return collect(['create', 'read', 'update', 'delete'])
            ->mapWithKeys(fn($a) => ["{$a}" => "{$a}-{$this->slug}"])
            ->toArray();
    }

    protected function roles(): Attribute
    {
        return Attribute::make(
            get: fn() => Role::permission(array_values($this->abilities()))->get(),
        );
    }

    public static function sidebarPages()
    {
        return static::where('group', 'auth')->get()->filter(
            fn($page) => auth()->user()->can($page->abilities()['read'])
        );
    }

    public static function guestPages()
    {
        return static::where('group', 'guest')->get();
    }
}
