<?php

namespace Modules\Teacher\Filament\Resources\ClassPackageResource\Pages;

use Modules\Teacher\Filament\Resources\ClassPackageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\ClassPackageUnit;
use Filament\Actions\Action;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\UserBalance;
use Filament\Forms\Components\Wizard;
use Illuminate\Support\Str;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Teacher\Filament\Resources\ClassPackageResource\Pages;
use Modules\Teacher\Filament\Resources\ClassPackageResource\RelationManagers;
use App\Models\ClassPackage;
use App\Models\ClassUnit;
use App\Models\LessonPlan;
use App\Models\Quiz;
use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserCurriculumSubject;
use Carbon\CarbonInterval;
use DateTime;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\View;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EditClassPackage extends EditRecord
{
    protected static string $resource = ClassPackageResource::class;

    public $units = [];

    public array $sections = [];

    public $lessonPlanSearch = '';
    public $quizSearch = '';

    // public ?Form $sectionForm;

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);

        $this->authorizeAccess();

        $this->sections = ClassUnit::select(['id', 'title', 'description'])
            ->where('class_id', $this->record->id)
            ->orderBy('order')
            ->get()
            ->toArray();

        foreach ($this->sections as $index => $section) {
            $plans = LessonPlan::select(['id'])
                ->where('class_unit_id', $section['id'])
                ->pluck('id')
                ->toArray();

            $this->sections[$index]['lesson_plans'] = $plans;
        }

        $recordData = $this->record->toArray();
        $recordData['schedule_days'] = $this->record->schedule_days;
        $recordData['schedule_time'] = $this->record->schedule_time;

        $days = json_decode($this->record->schedule_days);
        // dd($days);
        $time = $this->record->schedule_time;

        $daysLabel = $days ? implode(' / ', array_map(fn($v) => __("ms_lang.$v"), $days)) : __('ms_lang.select_days');
        $timeLabel = $time ?: __('ms_lang.select_time');


        $recordData['schedule'] = $days ? "$daysLabel - $timeLabel" : __('ms_lang.select_schedule');

        $this->form->fill($recordData);

        // dd($this->sections);

        $this->previousUrl = url()->previous();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->visible(fn($record) => $record->status == 'draft'),
        ];
    }

    public function getFormActions(): array
    {
        return [];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make()
                    ->extraAlpineAttributes([
                        '@first-step.window' => "step='core'",
                        '@second-step.window' => "step='classes'",
                        '@third-step.window' => "step='lesson_plan'",
                        '@fourth-step.window' => "step='preview'",
                    ])
                    ->steps([
                        Wizard\Step::make('core')
                            ->id('core')
                            ->label(__('ms_lang.package_info'))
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

                                Section::make()
                                    ->schema([

                                        Forms\Components\TextInput::make('title')
                                            ->label(__('ms_lang.title'))
                                            ->maxLength(255)
                                            ->live()
                                            ->required()
                                            ->afterStateHydrated(function ($component, $state) {
                                                app()->setLocale('ar');
                                            })

                                            ->placeholder(__('ms_lang.insert_title'))
                                            ->maxLength(120),

                                        Forms\Components\Hidden::make('teacher_id')
                                            ->default(auth()->id())
                                            ->required(),

                                        Forms\Components\Select::make('subject_id')
                                            ->label(__('ms_lang.subject'))
                                            ->options(function () {
                                                return UserCurriculumSubject::where('user_id', auth()->id())
                                                    ->with('subject')
                                                    ->get()
                                                    ->filter(fn($item) => $item->subject && $item->subject->name)
                                                    ->pluck('subject.name', 'subject.id')
                                                    ->unique();
                                            })
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->placeholder(__('ms_lang.example_maths'))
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
                                            ->required()
                                            ->placeholder(__('ms_lang.example_curriculum')),

                                        Forms\Components\Select::make('grade_level_id')
                                            ->label(__('ms_lang.grade_level'))
                                            ->options(function () {
                                                return UserCurriculumSubject::where('user_id', auth()->id())
                                                    ->with('stage')
                                                    ->get()
                                                    ->filter(fn($item) => $item->stage && $item->stage->name)
                                                    ->pluck('stage.name', 'stage.id')
                                                    ->unique();
                                            })
                                            ->searchable()
                                            ->placeholder(__('ms_lang.example_thrd_sec'))
                                            ->preload()
                                            ->live()
                                            ->required(),

                                        Forms\Components\Select::make('language')
                                            ->label(__('ms_lang.language'))
                                            ->required()
                                            ->searchable()
                                            ->placeholder(__('ms_lang.example_arabic'))
                                            ->options([
                                                'ar' => __("ms_lang.arabic"),
                                                'en' => __("ms_lang.english")
                                            ]),

                                        Forms\Components\RichEditor::make('short_description')
                                            ->label(__('ms_lang.description'))
                                            ->required()
                                            ->maxLength(1000)
                                            ->columnSpanFull(),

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
                                                    $livewire->validateOnly($component->getStatePath());
                                                } catch (ValidationException $e) {
                                                    $set('banner_path', null);
                                                    throw $e;
                                                }
                                            })
                                        // Forms\Components\FileUpload::make('units')
                                        //     ->label(__('ms_lang.units'))
                                        //     ->acceptedFileTypes([
                                        //         'application/pdf',
                                        //         'application/msword',
                                        //         'application/vnd.openxmlformats-officedocument.wordprocessingml.document' // .docx
                                        //     ])
                                        //     ->default(null),
                                    ]),
                                Grid::make(1)
                                    ->schema([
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
                                                            'nullable',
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

                                                    $savedRecord = static::savedAsDraft($data, $this->sections, $record);

                                                    if ($savedRecord) {
                                                        $livewire->dispatch('savedAsDraft');
                                                        $livewire->redirect(ClassPackageResource::getUrl('edit', ['record' => $savedRecord->id]));
                                                    }
                                                }),
                                        ])
                                            ->alignCenter()
                                            ->fullWidth(),
                                    ]),
                            ])
                            ->columns(1),
                        Wizard\Step::make('classes')
                            ->id('classes')
                            ->label(__('ms_lang.add_classes'))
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

                                Section::make()
                                    ->schema([

                                        Grid::make(3)
                                            ->schema([
                                                Select::make('classes_per_week')
                                                    ->label(__('ms_lang.classes_per_week'))
                                                    ->options(function () {
                                                        $options = [];
                                                        for ($i = 1; $i <= 7; $i++) {
                                                            $options[$i] = $i;
                                                        };
                                                        return $options;
                                                    })
                                                    ->required()
                                                    ->default(1),
                                                Select::make('duration_minutes')
                                                    ->label(__('ms_lang.duration_minutes'))
                                                    ->options(function () {
                                                        $options = [];
                                                        for ($i = 30; $i <= 90; $i += 15) {
                                                            $options[$i] = $i;
                                                        };
                                                        return $options;
                                                    })
                                                    ->required()
                                                    ->default(30),
                                                Select::make('weeks')
                                                    ->label(__('ms_lang.number_of_weeks'))
                                                    ->options(function () {
                                                        $options = [];
                                                        for ($i = 1; $i <= 20; $i++) {
                                                            $options[$i] = $i;
                                                        };
                                                        return $options;
                                                    })
                                                    ->required()
                                                    ->default(1),
                                            ]),

                                        Hidden::make('schedule_days'),
                                        Hidden::make('schedule_time'),
                                        TextInput::make('schedule')
                                            ->required()
                                            ->readOnly()
                                            // ->live()
                                            ->label(__('ms_lang.schedule'))
                                            ->default(function (Get $get) {
                                                $days = (array) $get('schedule_days');
                                                $time = $get('schedule_time');

                                                $daysLabel = $days ? implode(' / ', array_map(fn($v) => __("ms_lang.$v"), $days)) : __('ms_lang.select_days');
                                                $timeLabel = $time ?: __('ms_lang.select_time');

                                                return $days ? "$daysLabel - $timeLabel" : __('ms_lang.select_schedule');
                                            })
                                            ->hintAction(
                                                Forms\Components\Actions\Action::make('selectSchedule')
                                                    ->label('')
                                                    ->button()
                                                    ->icon(null)
                                                    ->color('primary')
                                                    ->modalHeading(__('ms_lang.select_schedule'))
                                                    ->modalWidth(MaxWidth::ThreeExtraLarge)
                                                    ->modalDescription(__('ms_lang.choose_multi_days_one_time'))
                                                    ->form([
                                                        Grid::make(2)
                                                            ->schema([
                                                                ToggleButtons::make('schedule_days')
                                                                    ->label(__('ms_lang.select_days'))
                                                                    ->options([
                                                                        'sat' => __('ms_lang.Saturday'),
                                                                        'sun' => __('ms_lang.Sunday'),
                                                                        'mon' => __('ms_lang.Monday'),
                                                                        'tue' => __('ms_lang.Tuesday'),
                                                                        'wed' => __('ms_lang.Wednesday'),
                                                                        'thu' => __('ms_lang.Thursday'),
                                                                        'fri' => __('ms_lang.Friday'),
                                                                    ])
                                                                    ->disableOptionWhen(function ($livewire, $value, Get $get) {
                                                                        $maxSelected = $livewire->data['classes_per_week'];
                                                                        $selectedDays = (array) $get('schedule_days');

                                                                        return $maxSelected <= count($selectedDays) && !in_array($value, $selectedDays);
                                                                    })
                                                                    ->extraAttributes([
                                                                        'class' => 'button-grid',
                                                                    ])
                                                                    ->columns(3)
                                                                    ->multiple()
                                                                    ->gridDirection('row'),

                                                                ToggleButtons::make('schedule_time')
                                                                    ->label(__('ms_lang.select_time'))
                                                                    ->live()
                                                                    ->disableOptionWhen(function (string $value, Get $get, $livewire) {
                                                                        $selectedDays = (array) $get('schedule_days');
                                                                        $selectedDaysNumbers = array_map(fn($v) => match ($v) {
                                                                            'sun' => 1,
                                                                            'mon' => 2,
                                                                            'tue' => 3,
                                                                            'wed' => 4,
                                                                            'thu' => 5,
                                                                            'fri' => 6,
                                                                            'sat' => 7,
                                                                        }, $selectedDays);

                                                                        $duration = $livewire->data['duration_minutes'] ?? 30;

                                                                        $startDate = $livewire->data['start_date'];
                                                                        $endDate = $livewire->data['end_date'];
                                                                        $valueDatetime = new DateTime($value);
                                                                        $endValue = parseDate($valueDatetime->modify("+{$duration} minutes"))?->format('H:i');

                                                                        if (empty($selectedDays)) {
                                                                            return false;
                                                                        }

                                                                        $teacherId = Auth::id();
                                                                        $now = now();
                                                                        $weeks = $get('weeks') ?? 0;

                                                                        TeacherGroup::where('teacher_id', $teacherId)
                                                                            ->where(function ($query) use ($selectedDaysNumbers, $value, $endValue, $selectedDays) {
                                                                                $query
                                                                                    ->where(function ($query) use ($selectedDaysNumbers, $value, $endValue) {
                                                                                        $query->whereNot('type', 'package')
                                                                                            ->whereRaw('DAYOFWEEK(class_start_time) IN (' . implode(', ', $selectedDaysNumbers) . ')')
                                                                                            ->whereRaw("TIME(class_start_time) >= ?", [$value])
                                                                                            ->whereRaw("TIME(class_start_time) < ?", [$endValue]);
                                                                                    })
                                                                                    ->orWhere(function ($query) use ($selectedDays) {
                                                                                        $query->where('type', 'package')
                                                                                            ->where(function ($query) use ($selectedDays) {
                                                                                                foreach ($selectedDays as $day) {
                                                                                                    $query->orWhereJsonContains('schedule_days', $day);
                                                                                                }
                                                                                            });
                                                                                    });
                                                                            })
                                                                            ->exists();
                                                                    })
                                                                    ->extraAttributes([
                                                                        'class' => 'button-grid',
                                                                    ])
                                                                    ->options(function (Get $get, $livewire) {

                                                                        $selectedDays = (array) $get('schedule_days');
                                                                        $duration = $livewire->data['duration_minutes'] ?? 30;

                                                                        if (empty($selectedDays)) {
                                                                            return [];
                                                                        }

                                                                        $times = [];

                                                                        $start = new DateTime('12:00');
                                                                        $end = new DateTime('23:00');

                                                                        while ($start <= $end) {
                                                                            $times[$start->format('H:i')] = parseDate($start)?->translatedFormat('h:i A');
                                                                            $start->modify("+{$duration} minutes");
                                                                        }

                                                                        return $times;
                                                                    })
                                                                    ->columns(3)
                                                                    ->gridDirection('row')
                                                            ])
                                                    ])
                                                    ->extraModalWindowAttributes([
                                                        'class' => 'modal-submit-full-width',
                                                    ])
                                                    ->modalCancelAction(false)
                                                    ->action(function (array $data, Set $set) {
                                                        $set('schedule_days', $data['schedule_days']);
                                                        $set('schedule_time', $data['schedule_time']);
                                                        $set('schedule', function () use ($data) {
                                                            $days = (array) $data['schedule_days'];
                                                            $time = $data['schedule_time'];
                                                            // dd($days, $time);
                                                            $daysLabel = $days ? implode(' / ', array_map(fn($v) => __("ms_lang.$v"), $days)) : __('ms_lang.select_days');
                                                            $timeLabel = $time ?: __('ms_lang.select_time');

                                                            return $days ? "$daysLabel - $timeLabel" : __('ms_lang.select_schedule');
                                                        });
                                                    })
                                                    ->extraAttributes([
                                                        'class' => 'block w-full text-left border rounded-lg py-2 px-3 text-gray-700
                    hover:border-gray-400 cursor-pointer focus:ring-0 appearance-none',
                                                    ])
                                                    ->label(__('ms_lang.select_schedule'))
                                            ),

                                        DatePicker::make('start_date')
                                            ->label(__('ms_lang.start_date'))
                                            ->required()
                                            ->beforeOrEqual('end_date'),
                                        DatePicker::make('end_date')
                                            ->label(__('ms_lang.end_date'))
                                            ->required()
                                            ->afterOrEqual('start_date'),
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('min_students')
                                                    ->label(__('ms_lang.min_students'))
                                                    ->numeric()
                                                    ->required()
                                                    ->default(3)
                                                    ->minValue(3)
                                                    ->maxValue(25),
                                                TextInput::make('max_students')
                                                    ->label(__('ms_lang.max_students'))
                                                    ->numeric()
                                                    ->required()
                                                    ->default(3)
                                                    ->minValue(3)
                                                    ->maxValue(25),
                                            ]),
                                        // TextInput::make('price_per_student')
                                        //     ->label(__('ms_lang.price_per_student'))
                                        //     ->numeric()
                                        //     ->required()
                                        //     ->minValue(0),
                                    ]),
                                Grid::make(1)
                                    ->schema([
                                        Forms\Components\Actions::make([
                                            Forms\Components\Actions\Action::make('third_step')
                                                ->label(__('ms_lang.next_step'))
                                                ->action(function ($livewire, Forms\Set $set, $component) {
                                                    $livewire->validate([
                                                        'data.classes_per_week' => [
                                                            'required',
                                                            'integer',
                                                            'between:1,7',
                                                        ],
                                                        'data.duration_minutes' => [
                                                            'required',
                                                            'integer',
                                                            'in:30,45,60,75,90',
                                                        ],
                                                        'data.weeks' => [
                                                            'required',
                                                            'integer',
                                                            'between:1,20',
                                                        ],

                                                        'data.schedule_days' => [
                                                            'required',
                                                            'json',
                                                        ],

                                                        'data.schedule_time' => [
                                                            'required',
                                                            'date_format:H:i',
                                                        ],

                                                        'data.schedule' => [
                                                            'required',
                                                            'string',
                                                        ],

                                                        'data.start_date' => [
                                                            'required',
                                                            'date',
                                                            'after_or_equal:today',
                                                            'before_or_equal:data.end_date',
                                                        ],

                                                        'data.end_date' => [
                                                            'required',
                                                            'date',
                                                            'after_or_equal:data.start_date',
                                                        ],

                                                        'data.min_students' => [
                                                            'required',
                                                            'integer',
                                                            'min:1',
                                                            'max:30',
                                                        ],

                                                        'data.max_students' => [
                                                            'required',
                                                            'integer',
                                                            'min:1',
                                                            'max:30',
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

                                                    $savedRecord = static::savedAsDraft($data, $this->sections, $record);

                                                    if ($savedRecord) {
                                                        $livewire->dispatch('savedAsDraft');
                                                        $livewire->redirect(ClassPackageResource::getUrl('edit', ['record' => $savedRecord->id]));
                                                    }
                                                }),
                                        ])
                                            ->alignCenter()
                                            ->fullWidth(),
                                    ]),
                            ])
                            ->columns(1),
                        Wizard\Step::make('lesson_plan')
                            ->id('lesson_plan')
                            ->label(__('ms_lang.attach_lesson_plan'))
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

                                Section::make()
                                    ->schema([

                                        Forms\Components\RichEditor::make('objectives')
                                            ->label(__('ms_lang.what_will_you_learn'))
                                            ->required()
                                            ->maxLength(1000)
                                            ->columnSpanFull(),

                                    ]),

                                ViewField::make('')
                                    ->view('teacher::filament.forms.add-units')
                                    ->viewData([
                                        'sections' => $this->sections,
                                    ]),

                                Grid::make(1)
                                    ->schema([
                                        Forms\Components\Actions::make([
                                            Forms\Components\Actions\Action::make('fourth_step')
                                                ->label(__('ms_lang.next_step'))
                                                ->action(function ($livewire, Forms\Set $set, $component) {
                                                    $livewire->validate([
                                                        'data.objectives' => [
                                                            'required',
                                                            'max:1000',
                                                        ],
                                                        'sections' => [
                                                            'array',
                                                            'required',
                                                        ],
                                                        'sections.*.title' => [
                                                            'required',
                                                            'string',
                                                            'max:255',
                                                        ],
                                                        'sections.*.description' => [
                                                            'required',
                                                            'string',
                                                            'max:1000',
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

                                                    $savedRecord = static::savedAsDraft($data, $this->sections, $record);

                                                    if ($savedRecord) {
                                                        $livewire->dispatch('savedAsDraft');
                                                        $livewire->redirect(ClassPackageResource::getUrl('edit', ['record' => $savedRecord->id]));
                                                    }
                                                }),
                                        ])
                                            ->alignCenter()
                                            ->fullWidth(),
                                    ]),

                            ])
                            ->columns(1),
                        Wizard\Step::make('preview')
                            ->label(__('ms_lang.preview'))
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
                                                'type' => 'package',
                                                'sections' => $this->sections,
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
                                                    ->viewData(fn(Get $get) => [
                                                        'get' => $get,
                                                        'type' => 'package',
                                                    ]),
                                                Forms\Components\Actions::make([
                                                    Forms\Components\Actions\Action::make('publish')
                                                        ->label(__('ms_lang.save_to_review'))
                                                        ->color('primary')
                                                        ->button()
                                                        ->action(function ($livewire) {
                                                            $livewire->form->validate();

                                                            $data = $livewire->data;

                                                            $record = $livewire->record ?? null;

                                                            $savedRecord = static::published($data, $this->sections, $record);

                                                            if ($savedRecord) {
                                                                $livewire->dispatch('published');
                                                                $livewire->redirect(ClassPackageResource::geturl('edit', ['record' => $savedRecord->id]));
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

                                                            $savedRecord = static::savedAsDraft($data, $this->sections, $record);

                                                            if ($savedRecord) {
                                                                $livewire->dispatch('savedAsDraft');
                                                                $livewire->redirect(ClassPackageResource::geturl('edit', ['record' => $savedRecord->id]));
                                                            }
                                                        }),
                                                ])
                                                    ->columns(1)
                                                    ->fullWidth()
                                            ])
                                    ])
                            ])
                            ->columns(1),
                    ])
                    ->columns(2)
                    ->nextAction(fn(Forms\Components\Actions\Action $action) => $action->extraAttributes(['x-show' => 'false']))
                    ->previousAction(fn(Forms\Components\Actions\Action $action) => $action->extraAttributes(['x-show' => 'false']))
                    // ->skippable( )
                    ->columnSpanFull()
            ]);
    }

    public function sectionForm(Form $form): Form
    {
        return $form
            ->schema($this->getSectionFormSchema());
    }

    public function getSectionFormSchema(): array
    {

        $schema = [];
        $i = 1;

        // dd($this->sections);

        foreach ($this->sections as $index => $vlaue) {
            $schema[] = Section::make(__('ms_lang.add_unit_info') . ' ' . __("ms_lang.the_$i"))
                ->collapsible()
                ->schema([
                    Grid::make(12)
                        ->schema([
                            TextInput::make("sections.$index.title")
                                ->label(__('ms_lang.unit_title'))
                                ->placeholder(__('ms_lang.unit_title'))
                                ->required()
                                ->columnSpan(11)
                                ->live()
                                ->extraInputAttributes([
                                    'class' => 'py-2.5 h-12'
                                ]),
                            Forms\Components\Actions::make([
                                Forms\Components\Actions\Action::make("removeSection_$index")
                                    ->icon('heroicon-o-trash')
                                    ->color('gray')
                                    ->outlined()
                                    ->hiddenLabel()
                                    ->size('lg')
                                    ->extraAttributes([
                                        'class' => 'h-12',
                                    ])
                                    ->action(fn() => $this->removeSection($index))
                            ])
                                ->extraAttributes([
                                    'class' => 'justify-end',
                                ]),
                        ]),
                    RichEditor::make("sections.$index.description")
                        ->label(__('ms_lang.unit_description'))
                        ->placeholder(__('ms_lang.unit_description'))
                        ->live()
                        ->columnSpanFull(),
                    ViewField::make('')
                        ->view('teacher::filament.forms.multi-lesson-plans-chosen-list')
                        ->visible(fn() => count($this->sections[$index]['lesson_plans']) > 0)
                        ->viewData([
                            'plans' => $this->sections[$index]['lesson_plans'],
                            'index' => $index,
                        ]),
                    Forms\Components\Actions::make([
                        Forms\Components\Actions\Action::make("add_lesson_plan_$index")
                            ->modal()
                            ->label(__('ms_lang.add_plans'))
                            ->color('primary')
                            ->outlined()
                            ->modalDescription(__('ms_lang.add_course_details'))
                            ->button()
                            ->extraModalWindowAttributes([
                                'style' => 'background: rgba(242, 238, 251, 1);',
                                'class' => 'heading-32px description-16px modal-submit-full-width',
                            ])
                            ->form([
                                Section::make()
                                    ->columns(5)
                                    ->schema([
                                        ViewField::make("sections.$index.lesson_plans")
                                            ->hiddenLabel()
                                            ->view('teacher::filament.forms.multi-lesson-plans-list')
                                            ->viewData(fn() => [
                                                'index' => $index,
                                                'plans' => LessonPlan::where('teacher_id', Auth::id())
                                                    ->when(
                                                        $this->lessonPlanSearch,
                                                        fn($q) =>
                                                        $q->where('title', 'like', "%$this->lessonPlanSearch%")
                                                    )
                                                    ->get()
                                            ])
                                            ->columnSpan(4),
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
                                                                ->default(fn($livewire) => $livewire->data['subject_id'])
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
                                                                ->live()
                                                                ->default(fn($livewire) => $livewire->data['grade_level_id'])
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
                                                                ->default(fn($livewire) => $livewire->data['curriculum_id'])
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
                            ])
                            ->modalCancelAction(false)
                    ])
                        ->fullWidth(),
                ]);

            $i++;
        }

        return $schema;
    }

    protected function getForms(): array
    {
        return [
            'sectionForm',
            'form' => $this->form(static::getResource()::form(
                $this->makeForm()
                    ->operation('create')
                    ->model($this->getModel())
                    ->statePath($this->getFormStatePath())
                    ->columns($this->hasInlineLabels() ? 1 : 2)
                    ->inlineLabel($this->hasInlineLabels()),
            )),
        ];
    }

    public function validateCurrentStep(): void
    {
        $currentStep = $this->form->getCurrentStep();

        $fields = collect($currentStep->getChildComponents())
            ->map(fn($component) => $component->getName())
            ->filter()
            ->toArray();

        $this->validateOnly($fields);
    }

    public static function savedAsDraft($data, $sections, $record = null)
    {
        // dd($data);
        // dd($data, $sections);
        // try {

        // if (isset($data['banner_path']) && $data['banner_path']) {
        //     $data['banner_path'] = collect($data['banner_path'])
        //         ->map(fn($file) => $file->store('', 'public'))
        //         ->first();
        // }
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

        // dd($data);
        $data['type'] = 'package';
        $data['status'] = 'draft';
        //    $data['min_students'] = $data['min_students'] ?? 1;
        //    $data['language'] = 'ar';
        //    $data['max_students'] = $data['max_students'] ?? 10;
        unset($data['schedule']);


        $units = $sections;
        // $plans = $units['lesson_plans'];

        // unset($data['units']);
        if (isset($data['banner_path']) && empty($data['banner_path'])) {
            unset($data['banner_path']);
        }
        if ($record) {
            $record->update($data);

            Notification::make()
                ->title(__('ms_lang.group_saved_as_draft'))
                ->success()
                ->send();
        } else {

            unset($data['classes']);
            // dd($data);
            // dd($data);
            $record = TeacherGroup::create($data);
            // dd($record);

            Notification::make()
                ->title(__('ms_lang.group_created_as_draft'))
                ->success()
                ->send();
        }

        $unitI = 1;
        foreach ($units as $unit) {
            $unitRecord = ClassUnit::updateOrCreate([
                'id' => $unit['id'],
            ], [
                'class_id' => $record->id,
                'title' => $unit['title'],
                'description' => $unit['description'],
                'order' => $unitI,
            ]);

            $unitI++;
            $plans = LessonPlan::whereIn('id', $unit['lesson_plans'])->get();

            foreach ($plans as $plan) {
                $plan->class_unit_id = $unitRecord->id;
                $plan->save();
            }
        }

        return $record;
        // } catch (\Exception $e) {
        //     dd($e->getMessage());
        //     Notification::make()
        //         ->title(__('ms_lang.error_saving_draft'))
        //         ->body($e->getMessage())
        //         ->danger()
        //         ->send();

        //     throw $e;
        // }
    }

    public static function published($data, $sections, $record = null)
    {
        // dd($data, $sections);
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



            $data['type'] = 'package';
            $data['status'] = 'pending';
            // $data['published_at'] = now()->format('Y-m-d H:i:s');
            unset($data['schedule']);
            unset($data['classes']);
            // dd($data);

            // $data['schedule_days'] = $data['schedule_days'];

            $units = $sections;
            // $plans = $units['lesson_plans'];

            // unset($data['units']);

            $requiredFields = [
                'subject_id',
                // 'curriculum_id',
                'grade_level_id',
                // 'price_per_student',
                'min_students',
                'max_students',
                'duration_minutes'
            ];

            foreach ($requiredFields as $field) {
                if (empty(data_get($data, $field))) {
                    // dd($field);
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
                $record = TeacherGroup::create($data);

                Notification::make()
                    ->title(__('ms_lang.group_created_and_sent'))
                    ->success()
                    ->send();
            }

            // dd($data);

            if ($record) {
                $record->update($data);

                Notification::make()
                    ->title(__('ms_lang.group_saved_as_draft'))
                    ->success()
                    ->send();
            } else {
                $record = TeacherGroup::create($data);
                // dd($record);

                Notification::make()
                    ->title(__('ms_lang.group_created_as_draft'))
                    ->success()
                    ->send();
            }

            $unitI = 1;
            foreach ($units as $unit) {
                $unitRecord = ClassUnit::updateOrCreate([
                    'id' => $unit['id'],
                ], [
                    'class_id' => $record->id,
                    'title' => $unit['title'],
                    'description' => $unit['description'],
                ]);

                $unitI++;
                $plans = LessonPlan::whereIn('id', $unit['lesson_plans'])->get();

                foreach ($plans as $plan) {
                    $plan->class_unit_id = $unitRecord->id;
                    $plan->save();
                }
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

    //******************************************************************************************** */
    //******************************************************************************************** */

    public function addSection()
    {
        $this->sections[] = [
            'id' => null,
            'title' => '',
            'description' => '',
            'lesson_plans' => [],
            'quiz' => [],
        ];
    }

    public function removeSection($index)
    {
        unset($this->sections[$index]);
    }

    public function deleteLesson($id, $index)
    {
        $key = array_search($id, $this->sections[$index]['lesson_plans']);

        if (is_integer($key)) {
            unset($this->sections[$index]['lesson_plans'][$key]);
        }
    }
}
