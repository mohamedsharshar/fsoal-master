<?php

namespace Tests\Feature\Filament\TeacherPanel;

use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Teacher\Filament\Resources\QuizResource\Pages\ListQuizzes;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class QuizResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListQuizzes::class)) {
            $this->markTestSkipped('QuizResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_quiz_resource_list(): void
    {
        $teacher = $this->createTeacher();
        $this->actingAs($teacher);

        Quiz::factory()->count(3)->create(['teacher_id' => $teacher->id]);

        Livewire::test(ListQuizzes::class)
            ->assertSuccessful();
    }
}
