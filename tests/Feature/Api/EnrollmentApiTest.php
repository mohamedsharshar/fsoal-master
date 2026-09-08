<?php

namespace Tests\Feature\Api;

use App\Models\TeacherGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class EnrollmentApiTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_student_can_enroll_via_api(): void
    {
        $this->markTestSkipped('Verify exact route name for API enrollment.');
        
        $student = $this->createStudent();
        $group = TeacherGroup::factory()->create();

        $response = $this->actingAs($student, 'api')->postJson('/api/enroll', [
            'group_id' => $group->id,
        ]);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->id,
            'group_id' => $group->id,
        ]);
    }
}
