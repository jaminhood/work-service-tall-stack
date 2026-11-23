<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\EmailStatusEnum;
use App\Enums\EmailTypeEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
            $table->enum('type', array_column(EmailTypeEnum::cases(), 'value'));
            $table->string('recipient');
            $table->string('subject');
            $table->enum('status', array_column(EmailStatusEnum::cases(), 'value'))->default(EmailStatusEnum::REJECTED->value);
            $table->bigInteger('cohort')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};
