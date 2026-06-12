<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
     
            $table->integer('from_user_id')->nullable()->after('id');
            $table->integer('to_user_id')->nullable()->after('from_user_id');
            $table->integer('group_id')->nullable()->after('to_user_id');
        });


        DB::statement('UPDATE feedback SET from_user_id = user_id, to_user_id = teacher_id');

        Schema::table('feedback', function (Blueprint $table) {
       
            $table->dropForeign(['user_id']);
            $table->dropForeign(['teacher_id']);
            $table->dropColumn(['user_id', 'teacher_id']);
        });
    }

    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->foreignId('user_id')->after('id')->constrained('users');
            $table->foreignId('lesson_id')->constrained('lessons');
            $table->foreignId('teacher_id')->nullable()->after('user_id')->constrained('users');
        });

        DB::statement('UPDATE feedback SET user_id = from_user_id, teacher_id = to_user_id');

        Schema::table('feedback', function (Blueprint $table) {
            $table->dropForeign(['from_user_id']);
            $table->dropForeign(['to_user_id']);
            $table->dropColumn(['from_user_id', 'to_user_id']);
        });
    }
};
