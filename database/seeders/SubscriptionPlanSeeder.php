<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('subscription_plans')->insert([
            [
                'name' => json_encode(['ar' => 'الباقة البرونزية', 'en' => 'Bronze Plan']),
                'price_per_month' => 100.00,
                'hours_included' => 10,
                'features' => json_encode([
                    'ar' => 'محتوى تعليمي أساسي، دروس تفاعلية، اختبارات شهرية، دعم للطلاب في المرحلة الابتدائية',
                    'en' => 'Basic educational content, interactive lessons, monthly quizzes, support for primary school students'
                ]),
                'discount_percentage' => 0,
                'discount_amount' => 0,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => json_encode(['ar' => 'الباقة الفضية', 'en' => 'Silver Plan']),
                'price_per_month' => 200.00,
                'hours_included' => 25,
                'features' => json_encode([
                    'ar' => 'محتوى تعليمي متوسط، مراجعات دورية، اختبارات تفاعلية، دعم للطلاب في المرحلة الإعدادية',
                    'en' => 'Intermediate educational content, regular reviews, interactive tests, support for preparatory school students'
                ]),
                'discount_percentage' => 5,
                'discount_amount' => 10,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => json_encode(['ar' => 'الباقة الذهبية', 'en' => 'Gold Plan']),
                'price_per_month' => 400.00,
                'hours_included' => 60,
                'features' => json_encode([
                    'ar' => 'محتوى تعليمي متقدم، محاضرات مباشرة، بنك أسئلة، دعم للطلاب في المرحلة الثانوية',
                    'en' => 'Advanced educational content, live lectures, question bank, support for secondary school students'
                ]),
                'discount_percentage' => 15,
                'discount_amount' => 50,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
           
        ]);
    }
}
