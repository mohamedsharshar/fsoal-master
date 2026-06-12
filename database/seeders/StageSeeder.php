<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stage;

class StageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Stage::create([
            'name' => ['en' => 'Primary Stage', 'ar' => 'المرحلة الابتدائية'],
            'description' => ['en' => 'Primary education stage for young students', 'ar' => 'مرحلة التعليم الابتدائي للطلاب الصغار'],
            'status' => Stage::STATUS_ACTIVE,
        ]);

        Stage::create([
            'name' => ['en' => 'Middle Stage', 'ar' => 'المرحلة المتوسطة'],
            'description' => ['en' => 'Middle school stage for intermediate students', 'ar' => 'مرحلة المدرسة المتوسطة للطلاب المتوسطين'],
            'status' => Stage::STATUS_ACTIVE,
        ]);

        Stage::create([
            'name' => ['en' => 'High School Stage', 'ar' => 'المرحلة الثانوية'],
            'description' => ['en' => 'High school stage for advanced students', 'ar' => 'مرحلة المدرسة الثانوية للطلاب المتقدمين'],
            'status' => Stage::STATUS_ACTIVE,
        ]);

        Stage::create([
            'name' => ['en' => 'University Stage', 'ar' => 'المرحلة الجامعية'],
            'description' => ['en' => 'University level education', 'ar' => 'التعليم على المستوى الجامعي'],
            'status' => Stage::STATUS_INACTIVE,
        ]);
    }
} 