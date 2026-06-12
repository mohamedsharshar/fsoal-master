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
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->unsignedBigInteger('stage_id')->nullable()->after('date_of_birth');
            $table->unsignedBigInteger('curriculum_id')->nullable()->after('stage_id');
            $table->string('otp')->nullable()->after('status');
            $table->timestamp('otp_expires_at')->nullable()->after('otp');
            $table->string('verification_status')->default('pending')->after('otp_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'stage_id',
                'curriculum_id',
                'otp',
                'otp_expires_at',
                'verification_status'
            ]);
        });
    }
};
