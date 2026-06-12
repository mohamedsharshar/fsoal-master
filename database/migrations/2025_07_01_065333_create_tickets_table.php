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
        Schema::create('tickets', function (Blueprint $table) {
          $table->id();
          $table->integer('parent_id')->default(0);

          // المستخدم أو المشرف
          $table->integer('user_id')->default(0);
          $table->integer('admin_id')->default(0);

          $table->integer('other_user_id')->default(0); 
          // محتوى التذكرة أو الرد
          $table->json('subject')->nullable(); 
          $table->json('message')->nullable();
          $table->json('reply')->nullable();

          $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
          $table->enum('status', ['open', 'pending', 'resolved', 'closed'])->default(null);


            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
