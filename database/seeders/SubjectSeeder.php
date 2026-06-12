<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'name' => ['en' => 'Physics', 'ar' => 'الفيزياء'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'Chemistry', 'ar' => 'الكيمياء'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'Islamic Education', 'ar' => 'التربية الإسلامية'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'Social Studies', 'ar' => 'الدراسات الاجتماعية'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'English Language', 'ar' => 'اللغة الإنجليزية'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'Arabic Language', 'ar' => 'اللغة العربية'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'Science', 'ar' => 'العلوم'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
            [
                'name' => ['en' => 'Mathematics', 'ar' => 'الرياضيات'],
                'description' => ['en' => 'More than 5400 students', 'ar' => 'أكثر من 5400 طالب'],

                'status' => Subject::STATUS_ACTIVE,
            ],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
