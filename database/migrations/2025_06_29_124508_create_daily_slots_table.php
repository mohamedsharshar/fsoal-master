<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_slots', function (Blueprint $table) {
            $table->id();
            $table->integer('teacher_availability_id')->default(0);
            $table->integer('weekly_schedule_id')->default(0);
            $table->integer('teacher_id')->default(0);
            $table->integer('subject_id')->default(0);
            $table->datetime('start_time');
            $table->datetime('end_time');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_booked')->default(false);
             $table->boolean('is_paid')->default(false);
             $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_slots');
    }
};
