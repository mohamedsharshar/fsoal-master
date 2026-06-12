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
            $table->dropColumn('lesson_plan');
            $table->unsignedBigInteger('lesson_plan_id')->nullable();
            $table->boolean('share_lesson_plan')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_groups', function (Blueprint $table) {
            $table->dropColumn(['lesson_plan_id', 'share_lesson_plan']);
            $table->string('lesson_plan')->nullable();
        });
    }
};
