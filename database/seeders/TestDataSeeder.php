<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeacherAvailability;
use App\Models\User;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role_id', 3)->first();
        
        if ($teacher) {
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::tomorrow()->format('Y-m-d'),
                'from_time' => '09:00:00',
                'to_time' => '11:00:00',
            ]);
            
            TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'date' => Carbon::tomorrow()->addDay()->format('Y-m-d'),
                'from_time' => '14:00:00',
                'to_time' => '16:00:00',
            ]);
            
            echo "Test data created successfully!\n";
        } else {
            echo "No teacher found!\n";
        }
    }
}
