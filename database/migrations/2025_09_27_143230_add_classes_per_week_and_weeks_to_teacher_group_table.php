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
            $table->integer('weeks')->default(1);
            $table->integer('classes_per_week')->default(1);
            $table->dropColumn('capacity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_group', function (Blueprint $table) {
            $table->dropColumn(['weeks', 'classes_per_week']);
            $table->integer('capacity')->nullable();
        });
    }
};
