<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeacherGroup;
use App\Models\User;

class TeacherGroupScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role_id', 3)->first();
        
        if ($teacher) {
            // Create a teacher group with schedule
            TeacherGroup::create([
                'teacher_id' => $teacher->id,
                'title' => 'Math Class Schedule',
                'subject_id' => 1, // Add required subject_id
                'grade_level_id' => 1, // Add required grade_level_id
                'language' => 'ar', // Add required language
                'duration_minutes' => 30, // Add required duration_minutes
                'schedule_days' => json_encode([
                    'sun' => '15:30',
                    'mon' => '09:30', 
                    'wed' => '10:30'
                ]),
                'status' => 'published',
            ]);

            echo "Teacher group schedule created!\n";
            echo "Schedule: Sunday 15:30, Monday 09:30, Wednesday 10:30\n";
        } else {
            echo "No teacher found!\n";
        }
    }
}
