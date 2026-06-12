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
        Schema::create('lesson_plans', function (Blueprint $table) {
            Schema::dropIfExists('lesson_plans');

            $table->id();
            $table->unsignedBigInteger('teacher_id');
            $table->json('title');
            $table->json('objectives')->nullable();
            $table->json('materials')->nullable();
            $table->json('activities')->nullable();
            $table->json('assessment')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('is_shared')->default(false);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_plans');
    }
};
