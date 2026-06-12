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
        Schema::table('user_balances', function (Blueprint $table) {
            $table->float('balance_money')->default(0)->after('balance_minutes');
            // $table->date('bonuses')->nullable()->after('balance_money');
            $table->date('bonuses_expiry')->nullable()->after('bonuses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_balances', function (Blueprint $table) {
            $table->dropColumn(['bonuses_expiry', 'balance_money']);
        });
    }
};
