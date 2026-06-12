<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_balances', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->default(0);
            $table->integer('role_id')->default(0);
            $table->string('type')->nullable();
            $table->integer('balance_minutes')->default(0);
            $table->string('status')->nullable();
            $table->string('bonuses')->nullable();
            $table->json('notes')->nullable();
			$table->timestamps();
			$table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_balances');
    }
};
