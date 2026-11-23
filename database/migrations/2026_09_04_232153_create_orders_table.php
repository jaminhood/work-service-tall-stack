<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\OrderStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_reference')->unique(); // e.g. ORD-7F3K9A2X
            $table->string('name');
            $table->string('email');
            $table->string('whatsapp');
            $table->enum('order_type', ['one-time', 'recurring']); // one-time | recurring
            $table->enum('status', array_column(OrderStatus::cases(), 'value'))->default(OrderStatus::PendingContact->value);
            $table->decimal('total_amount', 12, 2)->nullable(); // set once you've quoted them
            $table->string('currency', 3)->default('NGN');
            $table->text('notes')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
