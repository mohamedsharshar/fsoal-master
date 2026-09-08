<?php

namespace Tests\Feature\Authorization;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_guest_cannot_access_admin_panel(): void
    {
        $response = $this->get('/admin');
        
        // Should redirect to admin login
        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_super_admin_can_access_admin_panel(): void
    {
        $admin = $this->createSuperAdmin();
        
        $response = $this->actingAs($admin)->get('/admin');
        
        $response->assertStatus(200);
    }

    public function test_teacher_cannot_access_admin_panel(): void
    {
        $teacher = $this->createTeacher();
        
        $response = $this->actingAs($teacher)->get('/admin');
        
        $response->assertStatus(403);
    }

    public function test_student_cannot_access_admin_panel(): void
    {
        $student = $this->createStudent();
        
        $response = $this->actingAs($student)->get('/admin');
        
        $response->assertStatus(403);
    }

    public function test_teacher_can_access_teacher_panel(): void
    {
        $teacher = $this->createTeacher();
        
        $response = $this->actingAs($teacher)->get('/teacher');
        
        $response->assertStatus(200);
    }

    public function test_student_cannot_access_teacher_panel(): void
    {
        $student = $this->createStudent();
        
        $response = $this->actingAs($student)->get('/teacher');
        
        $response->assertStatus(403);
    }

    public function test_student_can_access_student_panel(): void
    {
        $student = $this->createStudent();
        
        $response = $this->actingAs($student)->get('/student');
        
        $response->assertStatus(200);
    }
}
