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
        Schema::table('lesson_plans', function (Blueprint $table) {
            $table->unsignedBigInteger('curriculum_id')->nullable();
            $table->string('lang')->nullable();
            $table->dropColumn(['materials', 'activities', 'homework']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lesson_plans', function (Blueprint $table) {
            $table->dropColumn(['curriculum_id', 'lang']);
            $table->json('objectives')->nullable();
            $table->json('materials')->nullable();
            $table->json('activities')->nullable();
        });
    }
};
