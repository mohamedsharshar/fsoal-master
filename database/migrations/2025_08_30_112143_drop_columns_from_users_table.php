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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'stage_id')) {
                $table->dropColumn('stage_id');
            }

            if (Schema::hasColumn('users', 'curriculum_id')) {
                $table->dropColumn('curriculum_id');
            }

            if (Schema::hasColumn('users', 'otp')) {
                $table->dropColumn('otp');
            }

            if (Schema::hasColumn('users', 'otp_expires_at')) {
                $table->dropColumn('otp_expires_at');
            }

            if (Schema::hasColumn('users', 'verification_status')) {
                $table->dropColumn('verification_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('stage_id')->nullable()->after('date_of_birth');
            $table->unsignedBigInteger('curriculum_id')->nullable()->after('stage_id');
            $table->string('otp')->nullable()->after('status');
            $table->timestamp('otp_expires_at')->nullable()->after('otp');
            $table->string('verification_status')->default('pending')->after('otp_expires_at');
        });
    }
};
