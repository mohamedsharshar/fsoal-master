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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('type')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->json('content_data')->nullable();
            $table->foreignId('creator_id')->constrained('users');
            $table->unsignedTinyInteger('status')->default(1);
            $table->integer('admin_id')->nullable();
            $table->integer('admin_status')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
