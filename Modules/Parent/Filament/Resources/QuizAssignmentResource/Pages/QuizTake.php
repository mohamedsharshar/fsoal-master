<?php

namespace Modules\Parent\Filament\Resources\QuizAssignmentResource\Pages;

use App\Models\Option;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Modules\Student\Filament\Resources\QuizAssignmentResource;
use Filament\Resources\Pages\Page;
use App\Models\QuestionAnswer;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Question;
use App\Models\QuestionGroup;
use App\Models\QuizQuestion;
use App\Models\Quiz;
use App\Models\QuizAssignment;
// use Filament\Actions\Action;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Support\Enums\GridDirection;
use Illuminate\Support\Facades\Auth;

class QuizTake extends Page implements HasForms, HasActions
{

    use InteractsWithForms;
    use InteractsWithFormActions;

    protected static string $resource = QuizAssignmentResource::class;

    protected static string $view = 'modules.student.filament.resources.quiz-assignment-resource.pages.quiz-take';

    public Quiz $quiz;
    public QuizAssignment $assignment;

    public $answers = [];
    public array $correctAnswers = [];
    public $timeLimit = null;

    public $penalities = [];
    public $currentQuestionId;
    public $questionNumber = 1;
    public $totalQuestions;
    public $questionsIds = [];
    public $selectedAnswer;
    public $totalMarks = 0;
    public $wrongAnswers = [];
    public $isCorrect = 0;
    // public $hasSidebar = false;
    public $group;
    public $selectedGroups = [];
    public $report = [
        'explaination',
        'check' => [],
    ];

    public ?array $results;

    public QuizAttempt $attempt;
    public function mount(QuizAssignment $record): void
    {
        $this->assignment = $record;

        if ($this->assignment->attempts_taken >= $this->assignment->attempts) {

            Notification::make()
                ->danger()
                ->title(__('ms_lang.no_more_attempts'))
                ->send();

            $this->redirect(QuizAssignmentResource::getUrl('index'));
        }

        $this->quiz = $record->quiz;

        $this->totalQuestions = $this->quiz->questions->count();
        $this->timeLimit = $this->quiz->duration;
        $this->questionsIds = $this->quiz->is_shuffled
            ? $this->quiz->questions->pluck('id')->toArray()
            : $this->quiz->questions->sortBy('order')->pluck('id')->toArray();

        $this->currentQuestionId = $this->questionsIds[0];

        $this->attempt = QuizAttempt::create([
            'quiz_id' => $this->quiz->id,
            'student_id' => Auth::id(),
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
        ]);

        $this->assignment->attempts_taken += 1;
        $this->assignment->save();

        $this->selectedGroups = Question::find($this->currentQuestionId)->questionGroups->where('user_id', Auth::id())->pluck('id')->toArray();

        // dd(Question::find($this->currentQuestionId)->questionGroups, Auth::id());
        // foreach ($this->quiz->questions as $question) {
        //     $this->answers[$question->id] = null;
        //     $this->penalities[$question->id] = round(count($question->correctAnswers()) / $question->options->count(), 2);
        // }
    }

    // public function getFormActions(): array
    // {
    //     return [
    //         Action::make('submit')
    //             ->action('submit')
    //     ];
    // }

    public function submitQuiz()
    {
        $this->attempt->status = QuizAttempt::STATUS_SUBMITTED;
        $this->attempt->score = $this->totalMarks;
        $this->attempt->submitted_at = now();
        if ($this->totalMarks >= $this->quiz->passing_mark) {
            $this->attempt->status = QuizAttempt::STATUS_SUCCEEDED;
            $this->results['status'] = 'success';
        } else {
            $this->attempt->status = QuizAttempt::STATUS_FAILED;
            $this->results['status'] = 'fail';
        }
        $this->attempt->save();

        $this->results['time'] = parseDate($this->attempt->created_at)->diffInSeconds($this->attempt->submitted_at);
        $this->results['accurecy'] = floor(100 * ($this->totalMarks / count($this->questionsIds)));
        $this->results['points'] = $this->totalMarks * 15;
    }

    public function submitAnswer()
    {
        // dd($this->correctAnswers);
        if (!$this->isCorrect) {
            $options = Option::whereIn('id', (array) $this->answers)->get();

            foreach ($options as $option) {
                if ($option->is_correct) {
                    $this->totalMarks++;
                    $this->correctAnswers[] = $option->question_id;
                    $this->isCorrect = 1;
                    $marks = 1;
                } else {
                    $this->wrongAnswers[] = $option->question_id;
                    $this->isCorrect = 2;
                    $marks = 0;
                }
                QuizAnswer::create([
                    'quiz_attempt_id' => $this->attempt->id,
                    'question_id' => $this->currentQuestionId,
                    'option_id' => $option->id,
                    'marks_obtained' => $marks,
                ]);
            }
            // dd($this->correctAnswers, $this->wrongAnswers);
        }

        // dd($this->totalMarks, $this->correctAnswers);
    }

    public function submitQuestionGroup()
    {
        $data = $this->validate([
            'group.name' => 'bail|required|string',
            'group.description' => 'bail|required|string',
        ]);

        // dd($data);

        QuestionGroup::create([...$data['group'], 'user_id' => Auth::id()]);

        $this->group = [];
    }

    public function attachQuestions()
    {
        $question = Question::find($this->currentQuestionId);
        $groups = QuestionGroup::where('user_id', Auth::id())->whereIn('id', $this->selectedGroups)->pluck('id')->toArray();
        // dd($question, $groups, $this->selectedGroups);
        $question->questionGroups()->sync($groups);

        Notification::make()
            ->success()
            ->title(__('ms_lang.successfully_saved'))
            ->send();
    }

    public function reportQuestion()
    {
        $this->validate([
            'report.explaination' => 'bail|required|string',
            'report.check' => 'bail|array',
        ]);

        $question = Question::find($this->currentQuestionId);

        $question->reports()->create([
            'check' => $this->report['check'],
            'explaination' => $this->report['explaination'],
            'question_id' => $this->currentQuestionId,
            'reporter_id' => Auth::id(),
        ]);

        Notification::make()
            ->success()
            ->title(__('ms_lang.question_reported_successfully'))
            ->send();
    }

    public function nextQuestion()
    {
        if ($this->questionNumber >= count($this->questionsIds)) {
            $this->questionNumber = 'done';
            $this->submitQuiz();
        } else {
            $this->currentQuestionId = $this->questionsIds[++$this->questionNumber];
            $this->selectedGroups = Question::find($this->currentQuestionId)->questionGroups->where('user_id', Auth::id())->pluck('id')->toArray();
        }
    }

    public function getTitle(): string
    {
        return $this->quiz->title;
    }

    public function getBreadcrumb(): string
    {
        return $this->quiz->title;
    }
}
