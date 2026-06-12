<?php

namespace Database\Seeders;

use App\Models\Curriculum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\TeacherAvailability;
use App\Models\WeeklySchedule;
use App\Models\DailySlot;
use App\Models\UserBalance;
use App\Models\UserCurriculumSubject;

class TeacherAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $teachers = User::where('role_id', 3)->get();

  
       $curriculum = Curriculum::create([
            'name' => 'Default Curriculum',
            'description' => 'This is a default curriculum for teachers.',
            'status' => 1,
        ]);

      

        // Assign the curriculum to each teacher

   foreach($teachers as $teacher){
          $user_subject = UserCurriculumSubject::create([
            'user_id' => $teacher->id,
            'curriculum_id' => $curriculum->id,
            'subject_id' => collect([1, 2, 3])->random(1)->first(), // Assuming subjects are 1, 2, and 3
        ]);          

        
   }










        foreach ($teachers as $teacher) {
            // Availability from now to 2 months ahead
            $availability = TeacherAvailability::create([
                'teacher_id' => $teacher->id,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonths(2)->toDateString(),
                'is_active' => 1,
                
            ]);

            // Let's assign 3 random days per teacher
            $days = collect(['monday', 'tuesday', 'wednesday', 'thursday', 'sunday'])->random(3);

            foreach ($days as $day) {
                $schedule = WeeklySchedule::create([
                    'teacher_id' => $teacher->id,
                    'teacher_availability_id' => $availability->id,
                    'day_of_week' => $day,
                    'is_active' => 1,
                ]);

                $subject_id= collect([1, 2, 3])->random(1)->first(); // Assuming subjects are 1, 2, and 3
                // For each selected day, generate 2 sample time slots
                for ($i = 1; $i <= 2; $i++) {
                    DailySlot::create([
                        'teacher_id' => $teacher->id,
                        'teacher_availability_id' => $availability->id,
                        'weekly_schedule_id' => $schedule->id,
                        'subject_id' => $subject_id, // Assuming subjects are stored in the database 
                        'start_time' => Carbon::createFromTime(9 + ($i * 2), 0),
                        'end_time' => Carbon::createFromTime(10 + ($i * 2), 0),
                        'is_booked' => 0,
                        'is_paid' => 0,
                    ]);
                }
            }
        }
    }






  }

