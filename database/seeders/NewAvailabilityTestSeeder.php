<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeacherAvailability;
use App\Models\User;
use Carbon\Carbon;

class NewAvailabilityTestSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role_id', 3)->first();
        
        if ($teacher) {
            // Clear existing data
            TeacherAvailability::where('teacher_id', $teacher->id)->delete();
            
            // Create availability for different days
            // Sunday: 3:00 PM - 8:00 PM
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::now()->next('Sunday')->format('Y-m-d'),
                'from_time' => '15:00:00',
                'to_time' => '20:00:00',
            ]);
            
            // Monday: 9:00 AM - 12:00 PM
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::now()->next('Monday')->format('Y-m-d'),
                'from_time' => '09:00:00',
                'to_time' => '12:00:00',
            ]);
            
            // Tuesday: 2:00 PM - 6:00 PM
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::now()->next('Tuesday')->format('Y-m-d'),
                'from_time' => '14:00:00',
                'to_time' => '18:00:00',
            ]);
            
            // Wednesday: 10:00 AM - 2:00 PM
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::now()->next('Wednesday')->format('Y-m-d'),
                'from_time' => '10:00:00',
                'to_time' => '14:00:00',
            ]);
            
            // Thursday: 4:00 PM - 8:00 PM
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::now()->next('Thursday')->format('Y-m-d'),
                'from_time' => '16:00:00',
                'to_time' => '20:00:00',
            ]);
            
            echo "Test availability data created!\n";
            echo "Available days and times:\n";
            echo "Sunday: 3:00 PM - 8:00 PM (times: 3:00, 3:30, 4:00, 4:30, 5:00, 5:30, 6:00, 6:30, 7:00, 7:30)\n";
            echo "Monday: 9:00 AM - 12:00 PM (times: 9:00, 9:30, 10:00, 10:30, 11:00, 11:30)\n";
            echo "Tuesday: 2:00 PM - 6:00 PM (times: 2:00, 2:30, 3:00, 3:30, 4:00, 4:30, 5:00, 5:30)\n";
            echo "Wednesday: 10:00 AM - 2:00 PM (times: 10:00, 10:30, 11:00, 11:30, 12:00, 12:30, 1:00, 1:30)\n";
            echo "Thursday: 4:00 PM - 8:00 PM (times: 4:00, 4:30, 5:00, 5:30, 6:00, 6:30, 7:00, 7:30)\n";
        } else {
            echo "No teacher found!\n";
        }
    }
}
