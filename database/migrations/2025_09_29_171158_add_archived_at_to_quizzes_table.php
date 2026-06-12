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
            $table->timestamp('archived_at')->nullable();
            $table->boolean('allow_export')->default(0);
            $table->boolean('allow_share')->default(0);
            $table->boolean('allow_print')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['archived_at', 'allow_export', 'allow_share', 'allow_print']);
        });
    }
};
