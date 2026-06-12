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
            $table->unsignedBigInteger('subject_id')->after('teacher_id');
            $table->unsignedBigInteger('level_id')->nullable()->after('subject_id');
            $table->dateTime('lesson_date')->nullable()->after('level_id');
            $table->integer('duration')->nullable()->after('lesson_date');
            $table->json('lesson_outline')->nullable()->after('activities');
            $table->json('homework')->nullable()->after('lesson_outline');
            $table->json('notes')->nullable()->after('homework');
            $table->json('attachments')->nullable()->after('assessment');
            $table->boolean('is_template')->default(false)->after('attachments');
            $table->unsignedBigInteger('session_id')->nullable()->after('is_template');
            $table->unsignedBigInteger('original_template_id')->nullable()->after('session_id');
            $table->integer('version')->default(1)->after('original_template_id');

            $table->json('objectives')->change();
            $table->json('materials')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lesson_plans', function (Blueprint $table) {
            $table->dropColumn([
                'subject_id',
                'level_id',
                'lesson_date',
                'duration',
                'lesson_outline',
                'homework',
                'notes',
                // 'assessment_criteria',
                'attachments',
                'is_template',
                'session_id',
                'original_template_id',
                'version'
            ]);

            $table->text('objectives')->change();
            $table->text('materials')->change();
        });
    }
};
