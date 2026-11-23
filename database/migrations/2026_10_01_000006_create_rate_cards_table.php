<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // All money columns in this schema are stored in minor units (kobo, cents)
        // as integers, which avoids floating-point rounding errors.
        Schema::create('rate_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('service_type'); // standard | express | same_day
            $table->unsignedBigInteger('base_fee')->default(0);
            $table->unsignedBigInteger('per_km_fee')->default(0);
            $table->unsignedBigInteger('per_kg_fee')->default(0);
            $table->unsignedBigInteger('minimum_fee')->default(0);
            $table->char('currency', 3)->default('NGN'); // change to your market's currency
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['service_type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rate_cards');
    }
};
