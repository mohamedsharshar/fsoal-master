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
        Schema::create('platform_posts', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('content');
            $table->string('cover_image')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->integer('status')->default(1);
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->integer('author')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_posts');
    }
};
