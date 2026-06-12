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
        Schema::table('questions', function (Blueprint $table) {
            $table->string('category_id')->nullable()->change();
            $table->string('topic_id')->nullable()->change();
        });
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('category_id')->nullable();
            $table->string('topic_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('questions', function (Blueprint $table) {
        //     $table->unsignedBigInteger('category_id')->nullable()->change();
        //     $table->unsignedBigInteger('topic_id')->nullable()->change();
        // });
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['category_id', 'topic_id']);
        });
    }
};
