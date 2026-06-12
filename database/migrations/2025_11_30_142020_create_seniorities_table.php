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
        Schema::create('seniorities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->json('display_name');
            $table->text('description')->nullable();
            $table->json('eligibility_rules')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('seniority_id')->nullable()->constrained('seniorities')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['seniority_id']);
            $table->dropColumn('seniority_id');
        });
        Schema::dropIfExists('seniorities');
    }
};
