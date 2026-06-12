<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
        Schema::table('users', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                DB::statement("ALTER TABLE `users` MODIFY `status` ENUM('draft','pending','needs_review','active','suspended','banned') NOT NULL DEFAULT 'draft'");
            } else {
                $table->string('status')->default('draft')->change();
            }

            $table->integer('register_steps')->default(0)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                DB::statement("ALTER TABLE `users` MODIFY `status` ENUM('pending','needs_review','active','suspended','banned') NOT NULL DEFAULT 'pending'");
            } else {
                $table->string('status')->default('pending')->change();
            }

            $table->dropColumn('register_steps');
        });
    }
};
