<?php

namespace Modules\Student\Filament\Resources\QuizAssignmentResource\Pages;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAssignment;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Infolist;
use Modules\Student\Filament\Resources\QuizAssignmentResource;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\Auth;

class QuizPreview extends Page implements HasInfolists
{
    use InteractsWithInfolists;

    protected static string $resource = QuizAssignmentResource::class;

    protected static string $view = 'modules.student.filament.resources.quiz-assignment-resource.pages.quiz-review';

    public QuizAssignment $assignment;
    public Quiz $quiz;
    public ?QuizAttempt $attempt = null;
    public $quizQuestions;
    public array $answers = [];

    public function mount(QuizAssignment $record): void
    {
        $this->assignment = $record;
        $this->quiz = Quiz::findOrFail($record->quiz_id);
        $this->attempt = QuizAttempt::where('quiz_id', $this->quiz->id)
            ->where('student_id', Auth::id())
            ->latest()
            ->first();

        if (!(Auth::user()->role_id == User::TEACHER || Auth::user()->role_id == User::ADMIN)) {
            if ($this->assignment->student_id != Auth::id()) {
                abort(403);
            }
            // if (!$this->assignment->quiz->review_allowed) {
            //     abort(403);
            // }
        }

        if ($this->attempt) {
            $answers = QuizAnswer::with('question', 'question.options')
                ->where('quiz_attempt_id', $this->attempt->id)
                ->get();
            foreach ($answers as $answer) {
                $this->answers[$answer->question->id] = $answer;
            }
        }

        $quizQuestions = QuizQuestion::with(['question', 'question.options'])
            ->where('quiz_id', $this->quiz->id)
            ->when(
                $this->quiz->is_shuffled,
                fn($q) => $q->inRandomOrder(),
                fn($q) => $q->orderBy('order')
            )
            ->orderBy('order')
            ->get();

        $this->quizQuestions = $quizQuestions->map(function ($qq) {
            $q = $qq->question;

            $rawCorrect = [];
            if (method_exists($q, 'correctAnswers')) {
                $rawCorrect = $q->correctAnswers() ?? [];
            }

            $correctIds = [];
            if (is_array($rawCorrect)) {
                $correctIds = array_map('intval', $rawCorrect);
            } elseif ($rawCorrect instanceof \Illuminate\Support\Collection) {
                $correctIds = $rawCorrect->map(function ($v) {
                    return is_object($v) && isset($v->id) ? (int) $v->id : (int) $v;
                })->toArray();
            } else {
                $correctIds = [(int) $rawCorrect];
            }

            return [
                'quiz_question_id' => $qq->id,
                'question_id' => $q->id,
                'difficulty' => $q->difficulty,
                'question_text' => $q->question_text,
                'type' => $q->type,
                'marks' => $qq->marks ?? 0,
                'options' => $q->options,
                'explaination' => $q->explaination,
                'correct_answers' => array_filter($correctIds),
            ];
        })->sortBy('order')->toArray();
// dd($this->quizQuestions);
        if($this->quiz->is_shuffled){
            shuffle($this->quizQuestions);
        }

        // dd($this->quiz);    
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label(__('ms_lang.print_export'))
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->action(fn($livewire) => $livewire->dispatch('print-quiz')),
        ];
    }



    private function calculateEarnedMarks($questionId, $studentAnswer): float
    {
        if (!isset($this->correctAnswers[$questionId])) {
            return 0;
        }

        $expected = $this->correctAnswers[$questionId]['answers'];
        $marks = $this->correctAnswers[$questionId]['marks'];

        $studentCorrectAnswers = count(array_intersect($expected, (array)$studentAnswer));
        $totalCorrectAnswers = count($expected);

        return $studentCorrectAnswers > 0
            ? round($studentCorrectAnswers / $totalCorrectAnswers * $marks, 2)
            : 0;
    }

    public function getTitle(): string
    {
        return __('ms_lang.quiz_review') . ": " . $this->assignment->quiz->title;
    }

    public function getBreadcrumb(): string
    {
        return __('ms_lang.quiz_review');
    }
}
