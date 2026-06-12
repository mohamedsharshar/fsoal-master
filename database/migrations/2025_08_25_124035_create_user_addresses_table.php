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
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // $table->foreignId('country_id')
            //     ->nullable()
            //     ->constrained('countries_cities')
            //     ->nullOnDelete();
            $table->enum('label', ['Home', 'Office', 'Other'])->default('Home'); // Dropdown + optional free text
            $table->string('custom_label', 191)->nullable();

            $table->string('address_line1', 191); // required
            $table->string('address_line2', 191)->nullable(); // optional

            $table->string('city', 191); // required
            $table->string('state', 191)->nullable(); // required if applicable
            $table->string('postal_code', 191)->nullable(); // required if applicable
            $table->string('country', 191); // required

            $table->string('phone', 191)->nullable(); // optional
            // $table->foreign('country_id')->references('id')->on('countries_cities')->nullOnDelete();
            // $table->foreign('city_id')->references('id')->on('cities')->nullOnDelete();
            // $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
