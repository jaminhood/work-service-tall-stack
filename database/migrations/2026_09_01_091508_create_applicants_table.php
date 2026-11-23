<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\StudentStatusEnum;
use App\Enums\CoursesEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique()->nullable();
            $table->enum('course', array_column(CoursesEnum::cases(), 'value'));
            $table->string('duration')->default("3 Months");
            $table->string('receipt_path');
            $table->enum('status', array_column(StudentStatusEnum::cases(), 'value'))->default(StudentStatusEnum::PENDING->value);
            $table->bigInteger('cohort')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
