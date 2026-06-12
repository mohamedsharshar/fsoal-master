<?php

namespace Modules\Teacher\Filament\Resources\TeacherGroupsResource\Pages;

use App\Models\LessonPlan;
use Filament\Forms\Components\Wizard\Step;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource;
use Filament\Actions;
use App\Models\Quiz;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\TeacherGroup;
use App\Models\UserCurriculumSubject;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\Concerns\HasWizard;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms;
use Filament\Forms\Components\Actions as ComponentsActions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use App\Models\Feedback;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Enums\FiltersLayout;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\Pages;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers;
use App\Models\TeacherGroups;
use App\Models\Transaction;
use App\Models\UserBalance;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextColumn\TextColumnSize;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers\EnrollmentsRelationManager;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers\WaitlistsRelationManager;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Navigation\NavigationItem;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Validation\ValidationException;

class CreateTeacherGroups extends CreateRecord
{

    protected static string $resource = TeacherGroupsResource::class;

    public $lessonPlanSearch = '';
    public $quizSearch = '';
    public $selectedPlan;
    public function getRedirectUrl(): string
    {
        return self::getResource()::getUrl('index');
    }
    public function getFormActions(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Generate unique meeting ID
        $data['meeting_id'] = 'bbb-' . time() . '-' . \Illuminate\Support\Str::random(10);

        // Generate teacher (moderator) and student links
        $data['moderator_link'] = env('APP_URL') . "/communication/bbb-links/{$data['meeting_id']}";
        $data['student_link'] = env('APP_URL') . "/communication/bbb-links/{$data['meeting_id']}";

        // Optionally set the recording link to null or generate it if needed
        $data['recording_link'] = env('APP_URL') . "/communication/bbb-links/recordings/{$data['meeting_id']}";

        return $data;
    }

    protected function afterCreate(): void
    {
        $action = $this->data['action'] ?? 'draft';

        if ($action === 'publish') {
            Notification::make()
                ->title(__('ms_lang.group_published'))
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title(__('ms_lang.group_saved_as_draft'))
                ->success()
                ->send();
        }
    }

    public function getHeading(): string
    {
        return '';
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make()
                    // ->skippable()
                    ->extraAlpineAttributes([
                        '@first-step.window' => "step='class_info'",
                        '@second-step.window' => "step='schedule_capacity'",
                        '@third-step.window' => "step='attach_lesson_plan'",
                        '@fourth-step.window' => "step='review_publish'",
                    ])
                    ->steps([
                        Forms\Components\Wizard\Step::make(__('ms_lang.group_info'))
                            ->id('class_info')
                            ->schema([

                                Placeholder::make('')
                                    ->hiddenLabel()
                                    ->content(new HtmlString('
                                    <h3 style="
                                            font-weight: 600;
                                            font-style: SemiBold;
                                            font-size: 28px;
                                            leading-trim: NONE;
                                            line-height: 38px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                        ">' . __('ms_lang.package_create.step1.title') . '</h3>
                                    <p style="
                                            color: rgba(71, 84, 103, 1);
                                            font-weight: 500;
                                            font-style: Medium;
                                            font-size: 16px;
                                            leading-trim: NONE;
                                            line-height: 24px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                            ">' . __('ms_lang.package_create.step1.description') . '</p>
                                ')),

                                Section::make('')
                                    ->schema([

                                        Forms\Components\Hidden::make('teacher_id')
                                            ->default(auth()->id())
                                            ->required(),

                                        Forms\Components\TextInput::make('title')
                                            ->label(__('ms_lang.title'))
                                            ->required()
                                            ->live()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, $set) {
                                                $set('slug', Str::slug($state));
                                            }),

                                        Forms\Components\Select::make('subject_id')
                                            ->label(__('ms_lang.subject'))
                                            ->live()

                                            ->options(function () {
                                                return UserCurriculumSubject::where('user_id', auth()->id())
                                                    ->with('subject')
                                                    ->get()
                                                    ->filter(fn($item) => $item->subject && $item->subject->name)
                                                    ->pluck('subject.name', 'subject.id')
                                                    ->unique();
                                            })
                                            ->default(fn($livewire) => $livewire->data['subject_id'] ?? null)
                                            ->searchable()
                                            ->required(),

                                        Forms\Components\Select::make('curriculum_id')
                                            ->label(__('ms_lang.curriculum'))
                                            ->live()
                                            ->options(function () {
                                                return UserCurriculumSubject::where('user_id', auth()->id())
                                                    ->with('curriculum')
                                                    ->get()
                                                    ->filter(fn($item) => $item->curriculum && $item->curriculum->name)
                                                    ->pluck('curriculum.name', 'curriculum.id')
                                                    ->unique();
                                            })
                                            ->searchable()
                                            ->required(),

                                        Forms\Components\Select::make('grade_level_id')
                                            ->label(__('ms_lang.grade_level'))
                                            ->live()
                                            ->options(function () {
                                                return UserCurriculumSubject::where('user_id', auth()->id())
                                                    ->with('stage')
                                                    ->get()
                                                    ->filter(fn($item) => $item->stage && $item->stage->name)
                                                    ->pluck('stage.name', 'stage.id')
                                                    ->unique();
                                            })
                                            ->searchable()
                                            ->required(),

                                        Forms\Components\Select::make('language')
                                            ->label(__('ms_lang.language'))
                                            ->live()
                                            ->options([
                                                'en' => __('ms_lang.english'),
                                                'ar' => __('ms_lang.arabic'),
                                            ])
                                            ->required()
                                            ->default('en'),

                                        RichEditor::make('short_description')
                                            ->live()
                                            ->required()
                                            ->maxLength(1000)
                                            ->label(__('ms_lang.description')),

                                        Forms\Components\FileUpload::make('banner_path')
                                            ->label(__('ms_lang.banner'))
                                            ->required()
                                            ->image()
                                            ->columnSpanFull()
                                            ->maxSize(5120)
                                            ->directory('uploads')
                                            ->rules(['dimensions:min_width=800,min_height=600'])
                                            ->hint(__('ms_lang.dimension_gte_lte'))
                                            ->afterStateUpdated(function ($livewire, FileUpload $component, Set $set) {
                                                try {
                                                    dd($livewire->validateOnly($component->getStatePath()));
                                                } catch (ValidationException $e) {
                                                    dd(4);
                                                    $set('banner_path', null);
                                                    throw $e;
                                                }
                                            })

                                    ]),

                                Forms\Components\Actions::make([
                                    Forms\Components\Actions\Action::make('second_step')
                                        ->label(__('ms_lang.next_step'))
                                        ->action(function ($livewire, Forms\Set $set, $component) {
                                            $livewire->validate([
                                                'data.title' => [
                                                    'required',
                                                    'string',
                                                    'max:120',
                                                ],
                                                'data.teacher_id' => [
                                                    'required',
                                                    'exists:users,id',
                                                ],
                                                'data.subject_id' => [
                                                    'required',
                                                    'exists:subjects,id',
                                                ],
                                                'data.curriculum_id' => [
                                                    'required',
                                                    'exists:curriculums,id',
                                                ],
                                                'data.grade_level_id' => [
                                                    'required',
                                                    'exists:stages,id',
                                                ],
                                                'data.language' => [
                                                    'required',
                                                    'in:ar,en',
                                                ],
                                                'data.short_description' => [
                                                    'required',
                                                    'string',
                                                    'max:1000',
                                                ],
                                                'data.banner_path' => [
                                                    'required',
                                                ],
                                            ]);
                                            $livewire->dispatch('second-step');
                                        }),
                                    Forms\Components\Actions\Action::make('savedAsDraft')
                                        ->label(__('ms_lang.save_draft'))
                                        ->color('primary')
                                        ->outlined()
                                        ->button()
                                        ->visible(function ($livewire) {
                                            $record = $livewire->record ?? null;
                                            return !($record && in_array($record->status, ['pending', 'published']));
                                        })
                                        ->action(function ($livewire) {
                                            // $livewire->validate();
                                            $data = $livewire->data;

                                            $record = $livewire->record ?? null;

                                            $savedRecord = static::savedAsDraft($data, $record);

                                            if ($savedRecord) {
                                                $livewire->dispatch('savedAsDraft');
                                                $livewire->redirect(TeacherGroupsResource::getUrl('edit', ['record' => $savedRecord->id]));
                                            }
                                        }),
                                ])
                                    ->alignCenter()
                                    ->fullWidth(),
                            ]),

                        Forms\Components\Wizard\Step::make(__('ms_lang.schedule_capacity'))
                            ->id('schedule_capacity')
                            ->schema([

                                Placeholder::make('')
                                    ->hiddenLabel()
                                    ->content(new HtmlString('
                                    <h3 style="
                                            font-weight: 600;
                                            font-style: SemiBold;
                                            font-size: 28px;
                                            leading-trim: NONE;
                                            line-height: 38px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                        ">' . __('ms_lang.package_create.step2.title') . '</h3>
                                    <p style="
                                            color: rgba(71, 84, 103, 1);
                                            font-weight: 500;
                                            font-style: Medium;
                                            font-size: 16px;
                                            leading-trim: NONE;
                                            line-height: 24px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                            ">' . __('ms_lang.package_create.step2.description') . '</p>
                                ')),

                                Section::make('')
                                    ->schema([

                                        Forms\Components\DateTimePicker::make('class_start_time')
                                            ->label(__('ms_lang.start_date_time'))
                                            ->required()
                                            ->minDate(now()),

                                        Forms\Components\TextInput::make('duration_minutes')
                                            ->label(__('ms_lang.duration_minutes'))
                                            ->numeric()
                                            ->minValue(15)
                                            ->maxValue(240)
                                            ->default(60)
                                            ->required(),

                                        Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('min_students')
                                                    ->label(__('ms_lang.min_students'))
                                                    ->numeric()
                                                    ->minValue(3)
                                                    ->maxValue(25)
                                                    ->default(3)
                                                    ->required(),

                                                Forms\Components\TextInput::make('max_students')
                                                    ->label(__('ms_lang.max_students'))
                                                    ->numeric()
                                                    ->minValue(3)
                                                    ->maxValue(25)
                                                    ->default(3)
                                                    ->required(),
                                            ]),

                                        // Forms\Components\TextInput::make('price_per_student')
                                        //     ->label(__('ms_lang.price'))
                                        //     ->placeholder(__('ms_lang.price_per_student'))
                                        //     ->numeric()
                                        //     ->minValue(0)
                                        //     ->maxValue(1000)
                                        //     ->suffix('SAR')
                                        //     ->required(),

                                    ]),

                                Forms\Components\Actions::make([

                                    Forms\Components\Actions\Action::make('third_step')
                                        ->label(__('ms_lang.next_step'))
                                        ->action(function ($livewire, Forms\Set $set, $record) {
                                            $livewire->validate([
                                                'data.class_start_time' => [
                                                    'required',
                                                    'after:now',
                                                ],

                                                'data.duration_minutes' => [
                                                    'required',
                                                    'integer',
                                                    'in:30,45,60,75,90',
                                                ],

                                                'data.min_students' => [
                                                    'required',
                                                    'integer',
                                                    'min:3',
                                                    'max:25',
                                                ],

                                                'data.max_students' => [
                                                    'required',
                                                    'integer',
                                                    'min:3',
                                                    'max:25',
                                                ],

                                                // 'data.price_per_student' => [
                                                //     'required',
                                                //     'numeric',
                                                //     'min:0',
                                                // ],
                                            ]);
                                            $livewire->dispatch('third-step');
                                        }),

                                    Forms\Components\Actions\Action::make('savedAsDraft')
                                        ->label(__('ms_lang.save_draft'))
                                        ->color('primary')
                                        ->outlined()
                                        ->button()
                                        ->visible(function ($livewire) {
                                            $record = $livewire->record ?? null;
                                            return !($record && in_array($record->status, ['pending', 'published']));
                                        })
                                        ->action(function ($livewire) {
                                            // $livewire->validate();
                                            $data = $livewire->data;

                                            $record = $livewire->record ?? null;

                                            $savedRecord = static::savedAsDraft($data, $record);

                                            if ($savedRecord) {
                                                $livewire->dispatch('savedAsDraft');
                                                $livewire->redirect(TeacherGroupsResource::geturl('edit', ['record' => $savedRecord->id]));
                                            }
                                        }),
                                ])
                                    ->alignCenter()
                                    ->fullWidth(),
                            ]),

                        Forms\Components\Wizard\Step::make(__('ms_lang.attach_lesson_plan'))
                            ->id('attach_lesson_plan')
                            ->schema([

                                Placeholder::make('')
                                    ->hiddenLabel()
                                    ->content(new HtmlString('
                                    <h3 style="
                                            font-weight: 600;
                                            font-style: SemiBold;
                                            font-size: 28px;
                                            leading-trim: NONE;
                                            line-height: 38px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                        ">' . __('ms_lang.package_create.step3.title') . '</h3>
                                    <p style="
                                            color: rgba(71, 84, 103, 1);
                                            font-weight: 500;
                                            font-style: Medium;
                                            font-size: 16px;
                                            leading-trim: NONE;
                                            line-height: 24px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                            ">' . __('ms_lang.package_create.step3.description') . '</p>
                                ')),

                                Section::make('')
                                    ->schema([

                                        ViewField::make('lesson_plan_id')
                                            ->view('teacher::filament.forms.lesson-plans-list')
                                            ->hiddenLabel()
                                            ->viewData(fn(Get $get) => [
                                                'plans' => LessonPlan::where('teacher_id', Auth::id())
                                                    ->when(
                                                        $this->lessonPlanSearch,
                                                        fn($q) =>
                                                        $q->where('title', 'like', "%$this->lessonPlanSearch%")
                                                    )
                                                    ->where('subject_id', $get('subject_id'))
                                                    ->get()
                                            ])
                                            ->columnSpan(5),

                                        Forms\Components\Actions::make([
                                            Forms\Components\Actions\Action::make('createLessonPlan')
                                                ->label(__('ms_lang.new_plan'))
                                                ->button()
                                                ->color('primary')
                                                ->outlined()
                                                ->modal()
                                                ->form([
                                                    Section::make('')
                                                        ->schema([
                                                            TextInput::make('title.ar')
                                                                ->label(__('ms_lang.lesson_title'))
                                                                ->required()
                                                                ->maxLength(255)
                                                                ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                ->placeholder(__('ms_lang.title_ar_placeholder')),

                                                            Select::make('subject_id')
                                                                ->label(__('ms_lang.subject'))
                                                                ->options(function () {
                                                                    return UserCurriculumSubject::where('user_id', auth()->id())
                                                                        ->with('subject')
                                                                        ->get()
                                                                        ->filter(fn($item) => $item->subject && $item->subject->name)
                                                                        ->pluck('subject.name', 'subject.id')
                                                                        ->unique();
                                                                })
                                                                ->live()
                                                                ->required()
                                                                ->searchable()
                                                                ->preload(),

                                                            Select::make('level_id')
                                                                ->label(__('ms_lang.stage'))
                                                                ->options(function () {
                                                                    return UserCurriculumSubject::where('user_id', auth()->id())
                                                                        ->with('stage')
                                                                        ->get()
                                                                        ->filter(fn($item) => $item->stage && $item->stage->name)
                                                                        ->pluck('stage.name', 'stage.id')
                                                                        ->unique();
                                                                })
                                                                ->searchable()
                                                                ->preload(),

                                                            Select::make('curriculum_id')
                                                                ->label(__('ms_lang.curriculum'))
                                                                ->live()
                                                                ->options(function () {
                                                                    return UserCurriculumSubject::where('user_id', auth()->id())
                                                                        ->with('curriculum')
                                                                        ->get()
                                                                        ->filter(fn($item) => $item->curriculum && $item->curriculum->name)
                                                                        ->pluck('curriculum.name', 'curriculum.id')
                                                                        ->unique();
                                                                })
                                                                ->searchable()
                                                                ->required(),

                                                            Select::make('lang')
                                                                ->label(__('ms_lang.language'))
                                                                ->live()
                                                                ->options([
                                                                    'en' => __('ms_lang.english'),
                                                                    'ar' => __('ms_lang.arabic'),
                                                                ])
                                                                ->required()
                                                                ->default('en'),

                                                            RichEditor::make('objectives.ar')
                                                                ->label(__('ms_lang.lesson_description'))
                                                                ->maxLength(1000)
                                                                ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                ->placeholder(__('ms_lang.objectives_placeholder')),

                                                            FileUpload::make('file_path')
                                                                ->label(__('ms_lang.source_file'))
                                                                ->required()
                                                                ->multiple(),

                                                            ViewField::make('homework_id')
                                                                ->label(__('ms_lang.homeworks'))
                                                                ->view('teacher::filament.forms.lesson-plans-quizzes-list')
                                                                ->columnSpanFull()
                                                                ->viewData(fn(Get $get) => [
                                                                    'get' => $get,
                                                                    'quizzes' => Quiz::where('teacher_id', Auth::id())
                                                                        ->where('subject_id', $get('subject_id'))
                                                                        ->when($this->quizSearch, fn($q) => $q->where('title', 'like', "%$this->quizSearch%"))
                                                                        ->doesntHave('assigned_students')
                                                                        ->doesntHave('assigned_classes')
                                                                        ->get(),
                                                                ]),

                                                        ])
                                                        ->columns(1)
                                                ])
                                                ->action(function (array $data, $livewire) {
                                                    $data['teacher_id'] = auth()->id();
                                                    // $data['subject_id'] = $livewire->data['subject_id'];
                                                    return LessonPlan::create($data)->id;
                                                })
                                        ])
                                            ->columnSpan(1)

                                    ])
                                    ->columns(6),
                                Forms\Components\Actions::make([
                                    Forms\Components\Actions\Action::make('fourth_step')
                                        ->label(__('ms_lang.next_step'))
                                        ->action(function ($livewire, Forms\Set $set, $record) {
                                            $livewire->validate([
                                                'data.lesson_plan_id' => [
                                                    'required',
                                                    'exists:lesson_plans,id',
                                                ]
                                            ]);
                                            $livewire->dispatch('fourth-step');
                                        }),
                                    Forms\Components\Actions\Action::make('savedAsDraft')
                                        ->label(__('ms_lang.save_draft'))
                                        ->color('primary')
                                        ->outlined()
                                        ->button()
                                        ->visible(function ($livewire) {
                                            $record = $livewire->record ?? null;
                                            return !($record && in_array($record->status, ['pending', 'published']));
                                        })
                                        ->action(function ($livewire) {
                                            // $livewire->validate();
                                            $data = $livewire->data;

                                            $record = $livewire->record ?? null;

                                            $savedRecord = static::savedAsDraft($data, $record);

                                            if ($savedRecord) {
                                                $livewire->dispatch('savedAsDraft');
                                                $livewire->redirect(TeacherGroupsResource::geturl('edit', ['record' => $savedRecord->id]));
                                            }
                                        }),
                                ])
                                    ->alignCenter()
                                    ->fullWidth(),
                            ]),

                        Forms\Components\Wizard\Step::make(__('ms_lang.review_publish'))
                            ->id('review_publish')
                            ->schema([

                                Placeholder::make('')
                                    ->hiddenLabel()
                                    ->content(new HtmlString('
                                    <h3 style="
                                            font-weight: 600;
                                            font-style: SemiBold;
                                            font-size: 28px;
                                            leading-trim: NONE;
                                            line-height: 38px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                        ">' . __('ms_lang.package_create.step4.title') . '</h3>
                                    <p style="
                                            color: rgba(71, 84, 103, 1);
                                            font-weight: 500;
                                            font-style: Medium;
                                            font-size: 16px;
                                            leading-trim: NONE;
                                            line-height: 24px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                            ">' . __('ms_lang.package_create.step4.description') . '</p>
                                ')),

                                Grid::make(3)
                                    ->schema([
                                        ViewField::make('')
                                            ->view('teacher::filament.modals.preview-teacher-group')
                                            ->viewData(fn(Get $get) => [
                                                'get' => $get,
                                            ])
                                            ->columnSpan(2),

                                        Section::make()
                                            ->hiddenLabel()
                                            ->columnSpan(1)
                                            ->columns(1)
                                            ->extraAttributes([
                                                'class' => 'ring-0 p-0'
                                            ])
                                            ->schema([
                                                ViewField::make('')
                                                    ->view('teacher::filament.modals.preview-classes-sidebar')
                                                    ->viewData(data: fn(Get $get) => [
                                                        'get' => $get,
                                                    ]),
                                                Forms\Components\Actions::make([
                                                    Forms\Components\Actions\Action::make('publish')
                                                        ->label(__('ms_lang.send_to_review'))
                                                        ->color('primary')
                                                        ->button()
                                                        ->action(action: function ($livewire) {
                                                            $livewire->validate();
                                                            $data = $livewire->data;

                                                            $record = $livewire->record ?? null;

                                                            $savedRecord = static::published($data, $record);

                                                            if ($savedRecord) {
                                                                $livewire->dispatch('published');
                                                                $livewire->redirect(TeacherGroupsResource::geturl('edit', ['record' => $savedRecord->id]));
                                                            }
                                                        }),
                                                ])
                                                    ->columns(1)
                                                    ->fullWidth(),
                                                Forms\Components\Actions::make([
                                                    Forms\Components\Actions\Action::make('savedAsDraft')
                                                        ->label(__('ms_lang.save_draft'))
                                                        ->color('primary')
                                                        ->outlined()
                                                        ->button()
                                                        ->visible(function ($livewire) {
                                                            $record = $livewire->record ?? null;
                                                            return !($record && in_array($record->status, ['pending', 'published']));
                                                        })
                                                        ->action(function ($livewire) {
                                                            // $livewire->validate();
                                                            $data = $livewire->data;

                                                            $record = $livewire->record ?? null;

                                                            $savedRecord = static::savedAsDraft($data, $record);

                                                            if ($savedRecord) {
                                                                $livewire->dispatch('savedAsDraft');
                                                                $livewire->redirect(TeacherGroupsResource::geturl('edit', ['record' => $savedRecord->id]));
                                                            }
                                                        }),
                                                ])
                                                    ->columns(1)
                                                    ->fullWidth()
                                            ])
                                    ])
                            ]),
                    ])
                    // ->persistStepInQueryString()
                    ->submitAction(null)
                    ->nextAction(fn(Forms\Components\Actions\Action $action) => $action->extraAttributes(['x-show' => 'false']))
                    ->previousAction(fn(Forms\Components\Actions\Action $action) => $action->extraAttributes(['x-show' => 'false']))
                    ->columnSpanFull()
                    // ->skippable()    
                    // ->persistStepInQueryString()
                    ->submitAction(new HtmlString(''))
            ]);
    }

    public static function savedAsDraft($data, $record = null): Model
    {
        // dd($data);
        try {
            $nonDbFields = [
                'lesson_plan_info',
                'review_status',
                'banner_preview',
                'review_title',
                'review_subject',
                'review_grade',
                'review_language',
                'review_price',
                'review_capacity',
                'review_description',
                'review_class_title',
                'review_start_time',
                'review_duration',
                'review_lesson_plan',
                'review_class_notes',
                'enrollments_count',
                'class_notes',
            ];

            foreach ($nonDbFields as $field) {
                unset($data[$field]);
            }

            if (isset($data['banner_path']) && $data['banner_path']) {
                $data['banner_path'] = collect($data['banner_path'])
                    ->map(fn($file) => $file->store('', 'public'))
                    ->first();
            }

            // dd($data);
            $data['type'] = 'class';
            $data['status'] = 'draft';
            $data['lesson_plan_id'] = $data['lesson_plan_id'] ?? null;
            // dd($data);

            if ($record) {
                $record->update($data);

                Notification::make()
                    ->title(__('ms_lang.group_saved_as_draft'))
                    ->success()
                    ->send();
            } else {
                //$record = static::getModel()::create($data);

                $record = TeacherGroupsResource::getModel()::create($data);

                Notification::make()
                    ->title(__('ms_lang.group_created_as_draft'))
                    ->success()
                    ->send();
            }

            return $record;
        } catch (\Exception $e) {
            dd($e->getMessage());
            Notification::make()
                ->title(__('ms_lang.error_saving_draft'))
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }

    public static function published($data, $record = null)
    {

        try {
            $nonDbFields = [
                'lesson_plan_info',
                'review_status',
                'banner_preview',
                'review_title',
                'review_subject',
                'review_grade',
                'review_language',
                'review_price',
                'review_capacity',
                'review_description',
                'review_class_title',
                'review_start_time',
                'review_duration',
                'review_lesson_plan',
                'review_class_notes',
                'enrollments_count'
            ];

            foreach ($nonDbFields as $field) {
                unset($data[$field]);
            }
            // dd($data);

            if (isset($data['banner_path']) && !empty($data['banner_path'])) {
                if (is_array($data['banner_path'])) {
                    $filePath = collect($data['banner_path'])->first();

                    if (is_string($filePath)) {
                        $data['banner_path'] = $filePath;
                    } else {
                        $data['banner_path'] = $filePath->store('', 'public');
                    }
                }
            }

            $data['type'] = 'class';
            $data['status'] = 'pending';
            // $data['published_at'] = now()->format('Y-m-d H:i:s');

            $requiredFields = [
                'subject_id',
                'grade_level_id',
                // 'price_per_student',
                'min_students',
                'max_students',
                //'title.en',
                'title',
                'class_start_time',
                'duration_minutes'
            ];
            // dd($data);

            foreach ($requiredFields as $field) {
                if (empty(data_get($data, $field))) {
                    //  dd($field);
                    Notification::make()
                        ->title(__('ms_lang.cannot_publish'))
                        ->body(__('ms_lang.required_fields_missing'))
                        ->danger()
                        ->send();

                    return null;
                }
            }

            if ($record) {
                $record->update($data);

                Notification::make()
                    ->title(__('ms_lang.group_published'))
                    ->success()
                    ->send();
            } else {
                // $record = static::getModel()::create($data);
                //dd($data);

                $record = TeacherGroupsResource::getModel()::create($data);


                Notification::make()
                    ->title(__('ms_lang.group_created_and_sent'))
                    ->success()
                    ->send();
            }

            return $record;
        } catch (\Exception $e) {
            Notification::make()
                ->title(__('ms_lang.error_publishing'))
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }
}
