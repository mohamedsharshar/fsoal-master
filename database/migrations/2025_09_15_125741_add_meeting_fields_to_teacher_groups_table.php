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
            $table->string('meeting_id')->nullable();
            $table->text('moderator_link')->nullable();
            $table->text('student_link')->nullable();
            $table->text('recording_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_groups', function (Blueprint $table) {
             $table->dropColumn([
                'meeting_id',
                'moderator_link',
                'student_link',
                'recording_link'
            ]);
        });
    }
};
