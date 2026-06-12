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
        Schema::table('quizzes', function (Blueprint $table) {
            $table->boolean('is_shuffled')->default(0)->change();
            $table->boolean('allow_export')->default(0)->change();
            $table->boolean('allow_print')->default(0)->change();
            $table->boolean('allow_share')->default(0)->change();
            $table->boolean('review_allowed')->default(0)->change();
            $table->integer('max_attempts')->default(1)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            //
        });
    }
};
