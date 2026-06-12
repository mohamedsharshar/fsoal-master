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
        Schema::create('teacher_groups', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('banner_path')->nullable();
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('grade_level_id');
            $table->string('language');
            $table->integer('duration_minutes');
            $table->integer('capacity');
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_pattern')->nullable();
            $table->json('session_times');
            $table->text('description');
            $table->string('intro_video_path')->nullable();
            $table->string('intro_video_type')->nullable();
            $table->text('intro_video_embed')->nullable();
            $table->string('lesson_plan')->nullable();
            $table->boolean('is_free')->default(true);
            $table->decimal('price_per_student', 8, 2)->nullable();
            $table->string('currency')->default('USD');
            $table->json('tags')->nullable();
            $table->integer('min_students')->default(1);
            $table->integer('max_students')->default(10);
            $table->boolean('waitlist_enabled')->default(false);
            $table->timestamp('enrollment_deadline')->nullable();
            $table->boolean('is_public')->default(true);
            $table->string('invite_code')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->boolean('show_teacher_photo')->default(true);
            $table->boolean('show_teacher_bio')->default(true);
            $table->unsignedBigInteger('teacher_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_groups');
    }
};
