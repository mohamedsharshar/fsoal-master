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
        Schema::create('user_plans', function (Blueprint $table) {
                 $table->id();

                  // Foreign keys (user and plan)
                  $table->unsignedBigInteger('user_id')->default(0);
                  $table->unsignedBigInteger('plan_id')->default(0);
                  // Plan-related fields
                  $table->date('start_date')->nullable();
                  $table->date('end_date')->nullable();
                  $table->integer('amount')->default(0); 
                  $table->integer('total_balance')->default(0); 
                  $table->integer('amount_taken')->default(0);  
                  $table->integer('number_questions')->default(0); 
                  $table->string('currency', 10)->default('USD'); 
                  $table->enum('status', ['active', 'expired', 'cancelled'])->default('active'); 

                  $table->timestamps();
                  $table->softDeletes();
              

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_plans');
    }
};
