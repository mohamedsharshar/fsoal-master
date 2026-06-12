<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setting_ms', function (Blueprint $table) {
            $table->id(); // id (int, unsigned, auto_increment, primary key)
            $table->integer('type')->nullable();
            $table->string('name', 191)->nullable();
            $table->string('name_en', 191)->nullable();
            $table->integer('min_independent_login')->default(0);
            $table->integer('max_children_for_parent')->nullable();
            // $table->text('search_keywords')->nullable();
            // $table->string('country', 45)->nullable();
            // $table->string('img', 150)->nullable();
            // $table->string('file', 150)->nullable();
            // $table->string('tel', 20)->nullable();
            // $table->string('mobile', 20)->nullable();
            // $table->string('mobile2', 20)->nullable();
            // $table->string('whatsapp', 25)->nullable();
            // $table->string('messenger', 90)->nullable();
            // $table->string('fax', 20)->nullable();
            // $table->string('email', 250)->nullable();
            // $table->text('google_map')->nullable();
            // $table->string('google_map_url', 500)->nullable();
            // $table->string('latitude', 45)->nullable();
            // $table->string('longitude', 45)->nullable();
            // $table->string('email_server', 250)->nullable();
            // $table->string('address', 500)->nullable();
            // $table->string('address_en', 500)->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setting_ms');
    }
};
