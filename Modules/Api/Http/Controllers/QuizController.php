<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\HomeworksCollection;
use App\Http\Resources\QuestionResource;
use App\Http\Resources\QuizCollection;
use App\Http\Resources\QuizResource;
use App\Models\ClassUnit;
use App\Models\LessonPlan;
use App\Models\Question;
use App\Models\QuestionAnswer;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAssignment;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\TeacherGroup;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class QuizController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $query = Quiz::query()
            ->whereHas('assignments', fn($q) => $q->where('student_id', $auth->id))
            ->with([
                'attempts' => fn($q) => $q->latest()->where('student_id', $auth->id),
                'auth_current_assignment',
                'assignments' => fn($q) => $q->where('student_id', $auth->id)
            ])
            ->withCount('questions');

        $results = $query->paginate(10);

        if ($results->isEmpty()) {
            $this->success((object) [], __('ms_lang.no_results_found'));
        }

        return $this->success(new QuizCollection($results));
    }

    public function homeworksIndex(Request $request)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = TeacherGroup::query();

        $enrollments = Auth::guard('api')->user()->enrollments()->pluck('group_id')->toArray();

        $results = TeacherGroup::whereIn('id', $enrollments)
            ->with([
                'units' => fn($q) => $q->whereHas('lesson_plans', fn($q) => $q->whereNotNull('homework_id')),
                'units.lesson_plans' => fn($q) => $q->with(['homework', 'homework.attempts'])->whereNotNull('homework_id'),
                'lessonPlan' => fn($q) => $q->with(['homework', 'homework.attempts'])->whereNotNull('homework_id'),
                'lessonPlan.homework',
            ])
            ->where(
                fn($q) => $q->whereHas('lessonPlan', fn($q) => $q->whereNotNull('homework_id'))
                    ->orWhereHas('units.lesson_plans', fn($q) => $q->whereNotNull('homework_id'))
            )
            ->paginate(10);

        $flattened = $results->getCollection()->map(function ($class) use ($results) {

            if ($class->type == 'package') {
                $units = $class->units->flatMap(function ($unit) use ($class) {
                    return $unit->lesson_plans->map(function ($plan) use ($class, $unit) {
                        return [
                            'unit'         => $unit->title,
                            'lesson'       => $plan->title,
                            'quiz'         => new QuizResource($plan->homework)
                        ];
                    });
                });
            } else if ($class->type == 'class') {
                $plan = $class->lessonPlan;
                $units[] = [
                    'unit'         => null,
                    'lesson'       => $plan->title,
                    'quiz'         => new QuizResource($plan->homework)
                ];
            }

            return [
                'class' => $class->title,
                'units' => $units,
            ];
        });

        // return $this->success($flattened);

        $results->setCollection($flattened);

        if ($results->isEmpty()) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new HomeworksCollection($results));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('api::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    public function show(Request $request, $attemptId)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $attempt = QuizAttempt::where('student_id', $auth->id)
            ->with(['quiz'])
            ->where('id', $attemptId)
            ->first();

        $answers = QuizAnswer::where('quiz_attempt_id', $attempt->id)->get();

        $results['attempt'] = $attempt;

        $questions = Question::with(['options'])
            ->whereIn('id', $answers->pluck('question_id'))
            ->get();

        foreach ($questions as $question) {
            $correctOptions = $question
                ->options
                ->where('is_correct', true)
                ->values()
                ->toArray();

            $userAnswers = $question
                ->options
                ->whereIn(
                    'id',
                    $answers->where('question_id', $question->id)
                        ->pluck('option_id')
                )
                ->values()
                ->toArray();

            $results['questions'][] = [
                'question' => new QuestionResource($question),
                'correct_options' => (array) $correctOptions,
                'answers' => (array) $userAnswers,
            ];
        }

        return $this->success($results);
    }

    /**
     * Show the specified resource.
     */
    public function start(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $quiz = Quiz::find($id);

        $query = $quiz->questions()
            ->with([
                'options' => fn($q) => $q->when($quiz->is_shuffled, fn($query) => $query->inRandomOrder())
            ])
            ->when(
                $quiz->is_shuffled,
                fn($q) => $q->inRandomOrder(),
                fn($q) => $q->orderBy('pivot_order')
            );

        $assignment = QuizAssignment::where('quiz_id', $quiz->id)
            ->where('student_id', $auth->id)
            ->first();

        if (!$assignment) {
            return $this->error(__('ms_lang.student_not_assigend'));
        }

        if ($assignment->attempts_taken >= $assignment->attempts) {
            return $this->error(__('ms_lang.no_more_attempts'));
        }

        $assignment->update([
            'attempts_taken' => $assignment->attempts_taken + 1
        ]);

        $attempt = QuizAttempt::firstOrCreate([
            'quiz_id' => $quiz->id,
            'student_id' => $auth->id,
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
        ]);

        $results = $query->paginate(10);

        if ($results->isEmpty()) {
            $this->success((object) [], __('ms_lang.no_results_found'));
        }

        $results = [
            'attempt' => $attempt,
            'questions' => QuestionResource::collection($results),
        ];

        return $this->success($results);
    }

    /**
     * Update the specified resource in storage.
     */
    public function end(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $validator = Validator::make($request->all(), [
            'attempt_id' => 'required|exists:quiz_attempts,id',
            'total_marks' => 'required|numeric',
            'answers' => 'required|array',
        ]);

        if ($validator->fails()) {
            return $this->success((object) [], $validator->errors()->first());
        }

        $data = $validator->getData();

        $attempt = QuizAttempt::find($data['attempt_id']);

        if ($attempt->submitted_at) {
            return $this->success((object) [], __('ms_lang.quiz_submitted_already'));
        }

        $quiz = $attempt->quiz;

        // $questions = $quiz->questions()->with('options')->get();

        $rows = [];

        foreach ($data['answers'] as $questionId => $answers) {
            foreach ($answers['options'] ?? [] as $answerId) {
                $rows[] = [
                    'quiz_attempt_id' => $attempt->id,
                    'question_id'     => $questionId,
                    'option_id'       => $answerId,
                    'marks_obtained'  => $answers['marks'] ?? 0,
                ];
            }
        }

        QuizAnswer::insert($rows);

        $totalMarks = $data['total_marks'];

        $attempt->status = QuizAttempt::STATUS_SUBMITTED;
        $attempt->submitted_at = now();
        $attempt->score = $totalMarks;

        if ($totalMarks >= $quiz->passing_mark) {
            $attempt->status = QuizAttempt::STATUS_SUCCEEDED;
            $results['status'] = QuizAttempt::STATUS_SUCCEEDED;
        } else {
            $attempt->status = QuizAttempt::STATUS_FAILED;
            $results['status'] = QuizAttempt::STATUS_FAILED;
        }

        $attempt->save();

        $results['time'] = parseDate($attempt->created_at)->diffInSeconds($attempt->submitted_at);
        $results['accurecy'] = floor(100 * ($totalMarks / $quiz->questions->count()));
        $results['total_marks'] = $totalMarks;
        $results['questions_count'] = $quiz->questions->count();
        $results['points'] = $totalMarks * 15;
        $results['attempt_id'] = $attempt->id;

        return $this->success($results);
    }

    public function submitAnswer(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $validator = Validator::make($request->all(), [
            'attempt_id' => 'required|exists:quiz_attempts,id',
            // 'question_id' => 'requried|exists:questions,id',
            'options' => 'required|array',
        ]);

        if ($validator->fails()) {
            return $this->success((object) [], $validator->errors()->first());
        }

        $data = $validator->getData();

        $attempt = QuizAttempt::find($data['attempt_id']);

        if ($attempt->submitted_at) {
            return $this->success((object) [], __('ms_lang.quiz_submitted_already'));
        }

        $question = Question::find($id);

        $options = $question->options()->whereIn('id', (array) $data['options'])->get();

        if (!$options) {
            return $this->success((object) [], __('ms_lang.option_not_found'));
        }

        $totalMarks = 0;
        $correctAnswers = [];
        $wrongAnswers = [];

        foreach ($options as $option) {
            if ($option->is_correct) {
                $totalMarks++;
                $correctAnswers[] = $option->question_id;
                $marks = 1;
            } else {
                $wrongAnswers[] = $option->question_id;
                $marks = 0;
            }
            QuizAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $data['question_id'],
                'option_id' => $option->id,
                'marks_obtained' => $marks,
            ]);
        }

        return $this->success((object) [], __('ms_lang.answer_submitted_successfully'));
    }

    public function reportQuestion(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'check' => 'bail|array',
            'explaination' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first());
        }

        $data = $validator->getData();

        $question = Question::find($id);

        $question->reports()->create([
            'reports' => json_encode($data['check']),
            'explaination' => $data['explaination'],
            'question_id' => $id,
            'reporter_id' => Auth::guard('api')->user()->id,
        ]);

        return $this->success((object) [], __('ms_lang.question_reported_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
