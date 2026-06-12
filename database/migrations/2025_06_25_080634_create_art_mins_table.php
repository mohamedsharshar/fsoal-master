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
        Schema::create('art_mins', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable(); 
            $table->integer('category_id')->nullable();; 
            $table->integer('ord')->default(0); 
            $table->string('name', 125)->nullable(); 
            $table->string('name_en', 125)->nullable(); 
            $table->text('img')->nullable(); 
            $table->string('img_thumbnail', 150)->nullable();
            $table->text('details')->nullable();
            $table->text('details_en')->nullable();
            $table->enum('is_active', ['Y', 'N'])->default('Y'); 
            $table->date('date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('art_mins');
    }
};
