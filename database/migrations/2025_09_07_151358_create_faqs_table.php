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
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();

            $table->json('question'); // {"ar": "...", "en": "..."}
            $table->json('answer');   // {"ar": "...", "en": "..."}

            $table->string('type')->nullable();      // e.g., 'general', 'technical'
            $table->boolean('status')->default(1);   // 1 = active, 0 = inactive
            $table->integer('ord')->default(0);      // order for sorting

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
