<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StaticPagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('static_pages')->insert([
            [
                'ord' => 1,
                'name' => 'شروط الخدمة',
                'name_en' => 'Terms of Service',
                'details' => 'هنا تكتب شروط الخدمة بالعربية...',
                'details_en' => 'Terms of Service details in English...',
                'is_active' => 'Y',
                'user_ip' => null,
                'user_pc_info' => null,
                'user_added' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'ord' => 2,
                'name' => 'سياسة الخصوصية',
                'name_en' => 'Privacy Policy',
                'details' => 'هنا تكتب سياسة الخصوصية بالعربية...',
                'details_en' => 'Privacy Policy details in English...',
                'is_active' => 'Y',
                'user_ip' => null,
                'user_pc_info' => null,
                'user_added' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'ord' => 3,
                'name' => 'سياسة الإلغاء',
                'name_en' => 'Cancellation Policy',
                'details' => 'هنا تكتب سياسة الإلغاء بالعربية...',
                'details_en' => 'Cancellation Policy details in English...',
                'is_active' => 'Y',
                'user_ip' => null,
                'user_pc_info' => null,
                'user_added' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
} 