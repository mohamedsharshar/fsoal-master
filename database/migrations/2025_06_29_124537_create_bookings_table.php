<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->integer('teacher_id')->default(0);
            $table->integer('student_id')->default(0);
            $table->integer('daily_slot_id')->default(0);
            $table->integer('subject_id')->default(0);
            $table->dateTime('booking_date');
            $table->boolean('is_paid')->default(false); 
            $table->enum('status', ['pending', 'approved', 'cancelled'])
            ->default('pending');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
