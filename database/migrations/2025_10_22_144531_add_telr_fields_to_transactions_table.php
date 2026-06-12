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
        Schema::table('transactions', function (Blueprint $table) {
            Schema::table('transactions', function (Blueprint $table) {
            $table->text('telr_ref')->nullable();
            $table->string('telr_cart_id')->nullable();
            $table->float('to_user_old_balance')->nullable();
            $table->float('to_user_new_balance')->nullable();
            $table->string('telr_status')->nullable();
        });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'telr_ref',
                'telr_cart_id',
                'to_user_old_balance',
                'to_user_new_balance',
                'telr_status',
            ]);
        });
    }
};
