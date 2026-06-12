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
        Schema::create('user_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->default(0);
            $table->integer('role_id')->default(0);
            $table->integer('curriculum_id')->default(0);
            $table->integer('subject_id')->default(0);
            $table->text('type')->nullable();
            $table->json('name')->nullable();
            $table->text('file')->nullable();
            $table->json('description')->nullable();
            $table->json('notes')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_documents');
    }
};
