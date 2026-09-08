<?php

namespace Tests\Unit\Models;

use App\Models\Enrollment;
use App\Models\TeacherGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrollment_belongs_to_teacher_group(): void
    {
        $group = TeacherGroup::factory()->create();
        $enrollment = Enrollment::factory()->create([
            'group_id' => $group->id,
        ]);

        $this->assertNotNull($enrollment->teacherGroup);
        $this->assertEquals($group->id, $enrollment->teacherGroup->id);
    }

    public function test_enrollment_belongs_to_student(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->create([
            'student_id' => $student->id,
        ]);

        $this->assertNotNull($enrollment->student);
        $this->assertEquals($student->id, $enrollment->student->id);
    }

    public function test_joined_at_is_cast_to_datetime(): void
    {
        $enrollment = Enrollment::factory()->create([
            'joined_at' => '2024-01-01 12:00:00',
        ]);

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $enrollment->joined_at);
        $this->assertEquals('2024-01-01 12:00:00', $enrollment->joined_at->format('Y-m-d H:i:s'));
    }

    public function test_enrollment_soft_deletes(): void
    {
        $enrollment = Enrollment::factory()->create();
        
        $enrollmentId = $enrollment->id;
        $enrollment->delete();

        $this->assertSoftDeleted('enrollments', ['id' => $enrollmentId]);
    }
}
