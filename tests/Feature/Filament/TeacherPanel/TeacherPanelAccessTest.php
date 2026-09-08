<?php

namespace Tests\Feature\Filament\TeacherPanel;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class TeacherPanelAccessTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_teacher_panel_dashboard_renders_for_teacher(): void
    {
        $teacher = $this->createTeacher();

        $response = $this->actingAs($teacher)->get('/teacher');

        $response->assertStatus(200);
        $response->assertSeeLivewire('filament.Teacher.pages.dashboard');
    }

    public function test_teacher_panel_redirects_unauthenticated(): void
    {
        $response = $this->get('/teacher');

        $response->assertRedirect(route('filament.Teacher.auth.login'));
    }
}
