<?php

namespace Tests\Unit\Models;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    public function test_quiz_belongs_to_teacher(): void
    {
        $teacher = User::factory()->teacher()->create();
        $quiz = Quiz::factory()->create([
            'teacher_id' => $teacher->id,
        ]);

        $this->assertNotNull($quiz->teacher);
        $this->assertEquals($teacher->id, $quiz->teacher->id);
    }

    public function test_quiz_has_many_questions(): void
    {
        $quiz = Quiz::factory()->create();
        $question1 = QuizQuestion::factory()->create(['quiz_id' => $quiz->id]);
        $question2 = QuizQuestion::factory()->create(['quiz_id' => $quiz->id]);

        $this->assertCount(2, $quiz->questions);
        $this->assertTrue($quiz->questions->contains($question1));
        $this->assertTrue($quiz->questions->contains($question2));
    }

    public function test_quiz_soft_deletes(): void
    {
        $quiz = Quiz::factory()->create();
        
        $quizId = $quiz->id;
        $quiz->delete();

        $this->assertSoftDeleted('quizzes', ['id' => $quizId]);
    }
}
