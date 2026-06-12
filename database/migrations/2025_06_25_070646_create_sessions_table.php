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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();

            // معرفات الطالب والمدرس والموضوع كأعداد صحيحة
            $table->integer('student_id')->default(0);
            $table->integer('teacher_id')->default(0);
            $table->integer('subject_id')->default(0);

            // بيانات BigBlueButton
            $table->string('meeting_id', 191)->nullable()->index();
            $table->string('meeting_name')->nullable();

            $table->string('moderator_pw')->nullable();
            $table->string('attendee_pw')->nullable();
            $table->boolean('record')->default(false);

            // روابط دخول الطالب والمدرس
            $table->json('student_link')->nullable();
            $table->json('teacher_link')->nullable();
            $table->json('record_url')->nullable();

            // حالة الاجتماع وتتبع الزمن
            $table->enum('status', ['scheduled', 'waiting', 'live', 'ended', 'cancelled'])
                ->default('scheduled')
                ->index();
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->integer('duration')->default(0); // بالدقائق

            // رابط الـ callback عند نهاية الاجتماع
            $table->string('end_callback_url')->nullable();

            // سجل ردود BigBlueButton لأغراض الـ debugging
            $table->text('bbb_response_log')->nullable();

            // ملاحظات ورسوم وأرباح
            $table->text('notes_from_student')->nullable();
            $table->text('notes_from_teacher')->nullable();


            $table->integer('max_participants')->default(3);
            $table->text('welcome_message')->nullable();
            $table->boolean('allow_record')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
