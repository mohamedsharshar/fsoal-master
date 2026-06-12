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
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->default(0)->references('id')->on('users')->onDelete('cascade');
            $table->string('user_key')->nullable()->unique();
            $table->enum('is_open_notifications',['Y','N'])->default('Y');
            $table->json('notes')->nullable();
            
            $table->json('bio')->nullable();
            $table->text('national_id_img')->nullable();
            $table->text('certificate_img')->nullable();
            $table->string('id_number')->nullable();
            $table->text('description')->nullable();
            $table->integer('deparment_id')->default(0);
            $table->integer('country_id')->default(0);
            $table->integer('city_id')->default(0);
            $table->string('region_id')->default(0);
            $table->string('address')->nullable();
            $table->string('longitude')->nullable(); 
            $table->string('latitude')->nullable();
            $table->text('iban')->nullable();
            $table->text('bank_name')->nullable();
        
			$table->timestamps();
			$table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};
