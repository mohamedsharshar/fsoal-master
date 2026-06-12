<?php

namespace Modules\Teacher\Filament\Resources\QuizResource\Pages;

use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAssignment;
use App\Models\TeacherGroup;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Modules\Teacher\Filament\Resources\QuizResource;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssignQuiz extends Page implements HasForms
{
    use InteractsWithForms;
    protected static string $resource = QuizResource::class;

    protected static string $view = 'teacher::filament.pages.assign-quiz';

    public $record;

    public $type = 'student';
    public $search;
    public $data = [];

    public $notes = null;
    public $tab = 'choosing';
    public $selectedRecords = [];

    public function mount($record)
    {
        $this->record = Quiz::where('teacher_id', Auth::id())->where('id', $record)->firstOrFail();

        if ($this->record->assigned_students->count()) {
            $this->type = match ($this->record->assigned_students->first()->pivot->type) {
                'student' => 'student',
                'course' => 'package',
                'class' => 'class',
                default => ''
            };

            $this->record->assigned_students->first()->pivot->type == 'student'
                ? $this->selectedRecords = array_unique($this->record->assigned_students->pluck('id')->toArray())
                : $this->selectedRecords = array_unique($this->record->assigned_students->pluck('id')->toArray());
        }
    }

    public function getForms(): array
    {
        return [
            'searchForm',
            'scheduleForm'
        ];
    }

    public function searchForm(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->live()
                    ->schema([
                        Radio::make('type')
                            ->hiddenLabel()
                            ->options([
                                'student' => __('ms_lang.specific_students'),
                                'course' => __('ms_lang.course'),
                                'class' => __('ms_lang.teacher_group')
                            ])
                            ->afterStateUpdated(function () {
                                $this->selectedRecords = [];
                            })
                            ->default('student')
                            ->inline()
                    ]),
                TextInput::make('search')
                    ->label(fn() => __('ms_lang.search_for_' . $this->type))
                    ->live(),
            ]);
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    public function scheduleForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        DateTimePicker::make('data.start_time')
                            ->label(__('ms_lang.exam_start_time')),
                        DateTimePicker::make('data.end_time')
                            ->label(__('ms_lang.exam_end_time')),
                        RichEditor::make('notes')
                            ->label(__('ms_lang.notes_or_instractions'))
                            ->default(null),
                    ])
            ]);
    }

    public function getTitle(): string
    {
        return __('ms_lang.assign_quiz');
    }

    public function getSubheading(): string
    {
        return __('ms_lang.choose_student_or_class_to_assign');
    }

    public function changeTab($tab)
    {
        $this->tab = $tab;
    }

    public function getViewData(): array
    {
        if(!isset($this->type) || !$this->type) {
            $this->type = 'student';
        }
        $records = match ($this->type) {
            'student' => User::where('role_id', User::STUDENT)
                ->where(
                    fn($q) => $q
                        ->where('name', 'like', "%$this->search%")
                        ->orWhere('lname', 'like', "%$this->search%")
                )
                ->get(),
            'course' => TeacherGroup::where('teacher_id', Auth::id())
                ->where('type', 'package')
                ->get(),
            'class' => TeacherGroup::where('teacher_id', Auth::id())
                ->where('type', 'class')
                ->get(),
        };

        return [
            'records' => $records
        ];
    }

    public function confirmAssign()
    {
        $this->data['notes'] = $this->notes;

        if ($this->type == 'student') {
            $studentsIds = User::where('role_id', User::STUDENT)
                ->whereIn('id', $this->selectedRecords)
                ->whereDoesntHave('assigned_quizzes', fn($q) => $q->where('quiz_id', $this->record->id))
                ->pluck('id')
                ->toArray();

            $this->record->assigned_students()->syncWithPivotValues($studentsIds, [
                'notes' => $this->data['notes'] ?? null,
                'start_time' => $this->data['start_time'] ?? null,
                'end_time' => $this->data['end_time'] ?? null,
                'type' => 'student',
                'attempts' => $this->record->max_attempts,
                'created_at' => now(),
            ]);

            $this->dispatch('transaction_success_dynamic', [
                'title' => isset($this->data['start_time'])
                    ? __('ms_lang.quiz_assigned_successfully_to_students_time', ['time' => $this->data['start_time']])
                    :  __('ms_lang.quiz_assigned_successfully_to_students'),
                'text' => '',
                'image' => asset('uploads/images/thumb-out-doc.png'),
            ]);
        } elseif (in_array($this->type, ['course', 'class'])) {

            $classes = TeacherGroup::whereIn('id', $this->selectedRecords)->get();

            foreach ($classes as $class) {
                $studentsIds = Enrollment::where('group_id', $class->id)->pluck('student_id')->toArray();
                $this->record->assigned_students()->syncWithPivotValues($studentsIds, [
                    'notes' => $this->data['notes'] ?? null,
                    'start_time' => $this->data['start_time'] ?? null,
                    'end_time' => $this->data['end_time'] ?? null,
                    'group_id' => $class->id,
                    'type' => $class->type,
                    'attempts' => $this->record->max_attempts,
                    'created_at' => now(),
                ]);
            }

            $this->dispatch('transaction_success_dynamic', [
                'title' => isset($this->data['start_time'])
                    ? __('ms_lang.quiz_assigned_successfully_to_classes_time', ['time' => $this->data['start_time']])
                    :  __('ms_lang.quiz_assigned_successfully_to_classes'),
                'text' => '',
                'image' => asset('uploads/images/thumb-out-doc.png'),
            ]);
        }
    }
}
