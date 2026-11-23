<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->timestamps();
        });

        Schema::create('menu_page', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('order')->default(1); // position of this page within the menu
            $table->timestamps();

            $table->unique(['menu_id', 'page_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_page');
        Schema::dropIfExists('menus');
    }
};
