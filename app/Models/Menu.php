<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'position'])]
class Menu extends Model
{
    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Page::class)
            ->withPivot('order')
            ->withTimestamps()
            ->orderBy('menu_page.order');
    }

    protected static function booted(): void
    {
        static::deleting(function (Menu $menu) {
            $menu->pages()->detach();
        });
    }
}
