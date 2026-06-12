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
        Schema::table('teacher_groups', function (Blueprint $table) {
            $table->text('schedule_days')->nullable()->change();
            $table->string('schedule_time')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_groups', function (Blueprint $table) {
            $table->text('schedule_days')->change();
            $table->string('schedule_time')->change();
        });
    }
};
