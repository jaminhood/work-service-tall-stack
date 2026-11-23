<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number', 20)->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pickup_address_id')->constrained('addresses')->restrictOnDelete();
            $table->foreignId('delivery_address_id')->constrained('addresses')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('service_type')->default('standard'); // standard | express | same_day
            $table->string('status')->default('pending');        // see App\Enums\ShipmentStatus
            $table->string('description')->nullable();
            $table->decimal('total_weight_kg', 8, 2)->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();

            // Pricing (minor units)
            $table->unsignedBigInteger('delivery_fee')->default(0);
            $table->unsignedBigInteger('cod_amount')->default(0); // cash to collect on delivery
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->char('currency', 3)->default('NGN');
            $table->string('payment_status')->default('unpaid'); // unpaid | paid | refunded

            $table->string('delivery_otp', 6)->nullable(); // recipient confirms with this code
            $table->timestamp('scheduled_pickup_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['driver_id', 'status']);
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
