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
            $table->string('title', 255)->nullable()->change();
            $table->string('slug', 255)->nullable()->change();
            $table->unsignedBigInteger('subject_id')->nullable()->change();
            $table->unsignedBigInteger('grade_level_id')->nullable()->change();
            $table->string('language', 255)->nullable()->change();
            $table->integer('duration_minutes')->nullable()->change();
            $table->integer('min_students')->nullable()->change();
            $table->integer('max_students')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_groups', function (Blueprint $table) {
            $table->string('title', 255)->nullable(false)->change();
            $table->string('slug', 255)->nullable(false)->change();
            $table->unsignedBigInteger('subject_id')->nullable(false)->change();
            $table->unsignedBigInteger('grade_level_id')->nullable(false)->change();
            $table->string('language', 255)->nullable(false)->change();
            $table->integer('duration_minutes')->nullable(false)->change();
        });
    }
};
