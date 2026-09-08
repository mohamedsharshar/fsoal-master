<?php

namespace Tests\Feature\Filament\StudentPanel;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class StudentPanelAccessTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_student_panel_dashboard_renders_for_student(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->get('/userprofile');

        $response->assertStatus(200);
        $response->assertSeeLivewire('filament.userprofile.pages.dashboard');
    }

    public function test_student_panel_redirects_unauthenticated(): void
    {
        $response = $this->get('/userprofile');

        $response->assertRedirect(route('filament.userprofile.auth.login'));
    }
}
