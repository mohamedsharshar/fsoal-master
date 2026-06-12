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
            Schema::dropIfExists('teacher_groups');

            $table->id();
            $table->json('title');
            $table->string('slug');
            $table->string('banner_path')->nullable();
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('grade_level_id');
            $table->string('language');
            $table->integer('duration_minutes');
            $table->integer('capacity');
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_pattern')->nullable();
            $table->json('session_times')->nullable();
            $table->json('short_description');
            $table->string('intro_video_path')->nullable();
            $table->string('intro_video_type')->nullable();
            $table->string('intro_video_embed')->nullable();
            $table->unsignedBigInteger('lesson_plan_id')->nullable();
            $table->boolean('is_free')->default(true);
            $table->decimal('price_per_student', 8, 2)->nullable();
            $table->string('currency')->default('SAR');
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
            $table->json('class_notes')->nullable();
            $table->json('class_title')->nullable();
            $table->timestamp('class_start_time')->nullable();
            $table->integer('class_duration')->nullable();
            $table->unsignedBigInteger('curriculum_id')->nullable();
            $table->enum('type', ['package', 'class']);

            $table->integer('discount_amount')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('user_added')->nullable();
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
