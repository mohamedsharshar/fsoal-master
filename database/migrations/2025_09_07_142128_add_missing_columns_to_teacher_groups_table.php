<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('teacher_groups', function (Blueprint $table) {
            if (!Schema::hasColumn('teacher_groups', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }
        });

        if (Schema::hasColumn('teacher_groups', 'slug')) {
            $groups = \App\Models\TeacherGroup::whereNull('slug')->get();
            foreach ($groups as $group) {
                $group->slug = Str::slug($group->title);
                $group->save();
            }

            Schema::table('teacher_groups', function (Blueprint $table) {
                $table->string('slug')->nullable(false)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_groups', function (Blueprint $table) {
            if (Schema::hasColumn('teacher_groups', 'slug')) {
                $table->dropColumn([
                    'slug',
                ]);
            }
        });
    }
};
