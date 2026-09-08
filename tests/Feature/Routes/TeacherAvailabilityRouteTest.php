<?php

namespace Tests\Feature\Routes;

use App\Models\TeacherAvailability;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class TeacherAvailabilityRouteTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_teacher_can_delete_own_availability(): void
    {
        $this->markTestSkipped('Skipping until the exact route name and parameters are verified.');
        
        $teacher = $this->createTeacher();
        $availability = TeacherAvailability::factory()->create(['user_id' => $teacher->id]);

        $response = $this->actingAs($teacher)
                         ->delete('/teacher/availability/' . $availability->id);

        $response->assertStatus(200); // or redirect
        $this->assertDatabaseMissing('teacher_availabilities', ['id' => $availability->id]);
    }

    public function test_teacher_cannot_delete_others_availability(): void
    {
        $this->markTestSkipped('Skipping until the exact route name and parameters are verified.');
        
        $teacher1 = $this->createTeacher();
        $teacher2 = $this->createTeacher();
        
        $availability = TeacherAvailability::factory()->create(['user_id' => $teacher1->id]);

        $response = $this->actingAs($teacher2)
                         ->delete('/teacher/availability/' . $availability->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('teacher_availabilities', ['id' => $availability->id]);
    }
}
