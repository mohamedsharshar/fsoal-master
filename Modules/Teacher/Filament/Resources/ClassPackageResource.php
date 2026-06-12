<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\UserBalance;
use Filament\Forms\Components\Wizard;
use Illuminate\Support\Str;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Teacher\Filament\Resources\ClassPackageResource\Pages;
use Modules\Teacher\Filament\Resources\ClassPackageResource\RelationManagers;
use App\Models\ClassPackage;
use App\Models\ClassUnit;
use App\Models\LessonPlan;
use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserCurriculumSubject;
use Carbon\CarbonInterval;
use DateTime;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\View;
use Filament\Forms\Form;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClassPackageResource extends Resource
{
    protected static ?string $model = TeacherGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $slug = "/classes";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([

                    /********************************************* */

                    /************************************************ */
                    Wizard\Step::make('core')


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
                                        ->afterStateHydrated(function ($component, $state) {
                                            // اجعل اللغة الافتراضية "ar"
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
                                        // ->required()
                                        ->image()
                                        ->columnSpanFull()
                                        ->maxSize(5120)
                                        ->rules(['dimensions:min_width=800,min_height=600'])
                                        ->hint(__('ms_lang.dimension_gte_lte'))
                                        ->default(null),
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
                                    Actions::make([
                                        Action::make('saveAsDraft')
                                            ->label(__('ms_lang.save_draft'))
                                            ->color('primary')
                                            ->button()
                                            ->visible(function ($livewire) {
                                                $record = $livewire->record ?? null;
                                                return !($record && $record->status != 'draft');
                                            })
                                            ->action(function ($livewire) {
                                                // $livewire->validate();
                                                $data = $livewire->data;

                                                $record = $livewire->record ?? null;

                                                $savedRecord = static::savedAsDraft($data, $record);

                                                if ($savedRecord) {
                                                    $livewire->dispatch('savedAsDraft');
                                                    $livewire->redirect(static::getUrl('edit', ['record' => $savedRecord->id]));
                                                }
                                            })
                                            ->extraAttributes(['class' => 'w-full']),

                                    ]),
                                ]),
                        ])
                        ->columns(1),
                    Wizard\Step::make('classes')
                        ->label(__('ms_lang.add_classes'))
                        ->schema(components: [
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

                                            $daysLabel = $days ? implode(' / ', array_map('ucfirst', $days)) : __('ms_lang.select_days');
                                            $timeLabel = $time ?: __('ms_lang.select_time');

                                            return $days ? "$daysLabel - $timeLabel" : __('ms_lang.select_schedule');
                                        })
                                        ->hintAction(
                                            Action::make('selectSchedule')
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
                                                                ->columns(4)
                                                                ->multiple()
                                                                ->gridDirection('row'),

                                                            ToggleButtons::make('schedule_time')
                                                                ->label(__('ms_lang.select_time'))
                                                                ->disableOptionWhen(function (string $value, Get $get) {
                                                                    $selectedDays = (array) $get('schedule_days');

                                                                    if (empty($selectedDays)) {
                                                                        return false;
                                                                    }

                                                                    return TeacherGroup::query()
                                                                        ->where('teacher_id', Auth::id())
                                                                        ->where('schedule_time', $value)
                                                                        ->where(function ($query) use ($selectedDays) {
                                                                            foreach ($selectedDays as $day) {
                                                                                $query->orWhereJsonContains('schedule_days', $day);
                                                                            }
                                                                        })
                                                                        ->exists();
                                                                })
                                                                ->options(function () {
                                                                    $times = [];

                                                                    $start = new DateTime('08:00');
                                                                    $end = new DateTime('22:00');

                                                                    while ($start <= $end) {
                                                                        $times[$start->format('H:i')] = parseDate($start)?->translatedFormat('h:i A');
                                                                        $start->modify('+30 minutes');
                                                                    }

                                                                    return $times;
                                                                })
                                                                ->columns(4)
                                                                ->gridDirection('row')
                                                        ])
                                                ])
                                                ->action(function (array $data, Get $get, Set $set) {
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
                                        ->beforeOrEqual('end_date')
                                        ->afterOrEqual(now()),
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
                                                ->minValue(1)
                                                ->maxValue(30),
                                            TextInput::make('max_students')
                                                ->label(__('ms_lang.max_students'))
                                                ->numeric()
                                                ->required()
                                                ->minValue(1)
                                                ->maxValue(30),
                                        ]),
                                    TextInput::make('price_per_student')
                                        ->label(__('ms_lang.price_per_student'))
                                        ->numeric()
                                        ->required()
                                        ->minValue(0),
                                ]),
                            Grid::make(1)
                                ->schema([
                                    Actions::make([
                                        Action::make('saveAsDraft')
                                            ->label(__('ms_lang.save_draft'))
                                            ->color('primary')
                                            ->button()
                                            ->visible(function ($livewire) {
                                                $record = $livewire->record ?? null;
                                                return !($record && is_array($record->status, ['published', 'pending']));
                                            })
                                            ->action(function ($livewire) {
                                                // $livewire->validate();
                                                $data = $livewire->data;

                                                $record = $livewire->record ?? null;

                                                $savedRecord = static::savedAsDraft($data, $record);

                                                if ($savedRecord) {
                                                    $livewire->dispatch('savedAsDraft');
                                                    $livewire->redirect(static::getUrl('edit', ['record' => $savedRecord->id]));
                                                }
                                            })
                                            ->extraAttributes(['class' => 'w-full']),

                                    ]),
                                ]),
                        ])
                        ->columns(1),
                    Wizard\Step::make('lesson_plan')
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
                                        ->label(__('ms_lang.learning_objectives'))
                                        ->required()
                                        ->toolbarButtons([
                                            'bold',
                                            'italic',
                                            'underline',
                                            'strike',
                                            'blockquote',
                                            'codeBlock',
                                            'h2',
                                            'h3',
                                            'bulletList',
                                            'orderedList',
                                            'link',
                                        ])
                                        ->maxLength(1000)
                                        ->columnSpanFull(),




                                    Section::make(__('ms_lang.class_units'))
                                        ->description(__('ms_lang.collect_plans'))
                                        ->schema([
                                            Repeater::make('units')
                                                ->label(__('ms_lang.class_units'))
                                                ->relationship('units')
                                                ->minItems(0)
                                                ->itemLabel(function (array $state, $component): ?string {

                                                    return isset($state['title']) ? (__('ms_lang.unit') . ": " . $state['title']) : '';
                                                })
                                                ->collapsible()
                                                ->collapsed()
                                                ->defaultItems(0)
                                                ->schema([
                                                    TextInput::make('title')
                                                        ->label(__('ms_lang.unit_title'))
                                                        ->required()
                                                        ->maxLength(255),
                                                    RichEditor::make('description')
                                                        ->label(__('ms_lang.unit_description'))
                                                        ->required()
                                                        ->toolbarButtons([
                                                            'bold',
                                                            'italic',
                                                            'underline',
                                                            'strike',
                                                            'blockquote',
                                                            'codeBlock',
                                                            'h2',
                                                            'h3',
                                                            'bulletList',
                                                            'orderedList',
                                                            'link',
                                                        ])
                                                        ->maxLength(1000),


                                                    Repeater::make('lesson_plans')
                                                        ->label(__('ms_lang.lesson_plans'))
                                                        ->relationship('lesson_plans')
                                                        ->collapsible()
                                                        ->itemLabel(function (array $state, $component): ?string {
                                                            // dd($state);
                                                            return isset($state['title']) ? (__('ms_lang.plan') . ": " . $state['title']['ar']) : '';
                                                        })
                                                        ->collapsed()
                                                        ->minItems(0)
                                                        ->defaultItems(0)
                                                        ->schema([
                                                            Forms\Components\Select::make('lesson_plan_id')
                                                                ->label(__('ms_lang.choose_lesson_plan'))
                                                                ->options(function () {
                                                                    return LessonPlan::where('teacher_id', auth()->id())
                                                                        ->pluck('title', 'id');
                                                                })
                                                                ->searchable()
                                                                ->reactive()
                                                                ->createOptionForm([
                                                                    Forms\Components\TextInput::make('title.en')
                                                                        ->label(__('ms_lang.title_en'))
                                                                        ->required()
                                                                        ->extraInputAttributes(['style' => 'text-align: left; direction: ltr;'])
                                                                        ->maxLength(255),

                                                                    Forms\Components\TextInput::make('title.ar')
                                                                        ->label(__('ms_lang.title_ar'))
                                                                        ->required()
                                                                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                        ->maxLength(255),

                                                                    Forms\Components\RichEditor::make('objectives.en')
                                                                        ->label(__('ms_lang.learning_objectives_en'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: left; direction: ltr;'])
                                                                        ->columnSpanFull(),

                                                                    Forms\Components\RichEditor::make('objectives.ar')
                                                                        ->label(__('ms_lang.learning_objectives_ar'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                        ->columnSpanFull(),

                                                                    Forms\Components\RichEditor::make('materials.en')
                                                                        ->label(__('ms_lang.required_materials_en'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: left; direction: ltr;'])
                                                                        ->columnSpanFull(),

                                                                    Forms\Components\RichEditor::make('materials.ar')
                                                                        ->label(__('ms_lang.required_materials_ar'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                        ->columnSpanFull(),

                                                                    Forms\Components\RichEditor::make('activities.en')
                                                                        ->label(__('ms_lang.activities_procedure_en'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: left; direction: ltr;'])
                                                                        ->columnSpanFull(),

                                                                    Forms\Components\RichEditor::make('activities.ar')
                                                                        ->label(__('ms_lang.activities_procedure_ar'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                        ->columnSpanFull(),

                                                                    Forms\Components\RichEditor::make('assessment.en')
                                                                        ->label(__('ms_lang.assessment_methods_en'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: left; direction: ltr;'])
                                                                        ->columnSpanFull(),
                                                                    Forms\Components\RichEditor::make('assessment.ar')
                                                                        ->label(__('ms_lang.assessment_methods_ar'))
                                                                        ->required()
                                                                        ->toolbarButtons([
                                                                            'bold',
                                                                            'italic',
                                                                            'underline',
                                                                            'strike',
                                                                            'blockquote',
                                                                            'codeBlock',
                                                                            'h2',
                                                                            'h3',
                                                                            'bulletList',
                                                                            'orderedList',
                                                                            'link',
                                                                        ])
                                                                        ->maxLength(1000)
                                                                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                                                                        ->columnSpanFull(),
                                                                    Forms\Components\FileUpload::make('file_path')
                                                                        ->label(__('ms_lang.upload_lesson_plan'))
                                                                        ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                                                                        ->maxSize(10240)
                                                                        ->storeFiles()
                                                                        ->preserveFilenames()
                                                                        ->downloadable()
                                                                        ->openable()
                                                                        ->helperText(__('ms_lang.max_file_size_25mb')),
                                                                ])
                                                                ->createOptionUsing(function (array $data, $livewire) {
                                                                    $data['teacher_id'] = auth()->id();
                                                                    $data['subject_id'] = $livewire->data['subject_id'];
                                                                    return LessonPlan::create($data)->id;
                                                                }),
                                                        ])
                                                ]),
                                        ]),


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

                            Section::make()
                                ->schema([


                                    Forms\Components\View::make('forms.components.preview'),

                                    Forms\Components\Section::make()
                                        ->schema([
                                            Forms\Components\Actions::make([
                                                Forms\Components\Actions\Action::make('saveAsDraft')
                                                    ->label(__('ms_lang.save_draft'))
                                                    ->color('primary')
                                                    ->icon('heroicon-o-bookmark')
                                                    ->visible(function ($livewire) {
                                                        $record = $livewire->record ?? null;
                                                        return !($record && in_array($record->status, ['published', 'pending']));
                                                    })
                                                    ->action(function ($livewire) {
                                                        // $livewire->validate();
                                                        $data = $livewire->data;
                                                        $record = $livewire->record ?? null;
                                                        $savedRecord = static::savedAsDraft($data, $record);
                                                        if ($savedRecord) {
                                                            $livewire->dispatch('savedAsDraft');
                                                            $livewire->redirect(static::getUrl('edit', ['record' => $savedRecord->id]));
                                                        }
                                                    }),
                                                Forms\Components\Actions\Action::make('publish')
                                                    ->label(__('ms_lang.save_to_review'))
                                                    ->color('success')
                                                    ->visible(function ($livewire) {
                                                        $record = $livewire->record ?? null;
                                                        return !($record && in_array($record->status, ['published', 'pending']));
                                                    })
                                                    ->action(function ($livewire) {
                                                        $livewire->validate();
                                                        $data = $livewire->data;
                                                        $record = $livewire->record ?? null;
                                                        $savedRecord = static::published($data, $record);
                                                        if ($savedRecord) {
                                                            $livewire->dispatch('published');
                                                            $livewire->redirect(static::getUrl('view', ['record' => $savedRecord->id]));
                                                        }
                                                    }),
                                            ])
                                                ->alignCenter()
                                                ->fullWidth(),
                                        ])
                                ]),

                            Grid::make(1)
                                ->schema([
                                    Actions::make([
                                        Action::make('saveAsDraft')
                                            ->label(__('ms_lang.save_draft'))
                                            ->color('primary')
                                            ->button()
                                            ->visible(function ($livewire) {
                                                $record = $livewire->record ?? null;
                                                return !($record && in_array($record->status, ['published', 'pending']));
                                            })
                                            ->action(function ($livewire) {
                                                // $livewire->validate();
                                                $data = $livewire->data;

                                                $record = $livewire->record ?? null;

                                                $savedRecord = static::savedAsDraft($data, $record);

                                                if ($savedRecord) {
                                                    $livewire->dispatch('savedAsDraft');
                                                    $livewire->redirect(static::getUrl('edit', ['record' => $savedRecord->id]));
                                                }
                                            })
                                            ->extraAttributes(['class' => 'w-full']),

                                    ]),
                                ]),
                        ])
                        ->columns(1),
                ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->submitAction(new HtmlString())
            ]);
    }

    public static function savedAsDraft($data, $record = null)
    {
        // dd($data);
        try {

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

            $units = $data['units'];
            // $plans = $units['lesson_plans'];

            unset($data['units']);
            if (isset($data['banner_path']) && empty($data['banner_path'])) {
                unset($data['banner_path']);
            }
            if ($record) {
                if (isset($data['title']) && is_string($data['title'])) {
                    $data['title'] = json_encode($data['title']);
                }

                if (isset($data['short_description']) && is_string($data['short_description'])) {
                    $data['short_description'] = json_encode($data['short_description']);
                }
                $record->update($data);

                Notification::make()
                    ->title(__('ms_lang.group_saved_as_draft'))
                    ->success()
                    ->send();
            } else {
                if (isset($data['title']) && is_string($data['title'])) {
                    $data['title'] = json_encode($data['title']);
                }

                if (isset($data['short_description']) && is_string($data['short_description'])) {
                    $data['short_description'] = json_encode($data['short_description']);
                }
                $record = static::getModel()::create($data);
                // dd($record);

                Notification::make()
                    ->title(__('ms_lang.group_created_as_draft'))
                    ->success()
                    ->send();
            }

            foreach ($units as $unit) {
                $unitRecord = ClassUnit::updateOrCreate([
                    'class_id' => $record->id,
                    'title' => $unit['title'],
                    'description' => $unit['description'],
                ]);

                $plans = LessonPlan::whereIn('id', collect($unit['lesson_plans'])->pluck('id')->toArray())->get();

                foreach ($plans as $plan) {
                    $plan->class_unit_id = $unitRecord->id;
                    $plan->save();
                }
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
                'schedule_days',
                'schedule_time',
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
            $data['status'] = 'published';
            $data['published_at'] = now()->format('Y-m-d H:i:s');
            unset($data['schedule']);

            $data['schedule_days'] = json_encode($data['schedule_days']);

            $units = $data['units'];
            // $plans = $units['lesson_plans'];

            unset($data['units']);

            $requiredFields = [
                'subject_id',
                // 'curriculum_id',
                'grade_level_id',
                'price_per_student',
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
                if (isset($data['title']) && is_string($data['title'])) {
                    $data['title'] = json_encode($data['title']);
                }

                if (isset($data['short_description']) && is_string($data['short_description'])) {
                    $data['short_description'] = json_encode($data['short_description']);
                }
                $record->update($data);

                Notification::make()
                    ->title(__('ms_lang.group_published'))
                    ->success()
                    ->send();
            } else {
                if (isset($data['title']) && is_string($data['title'])) {
                    $data['title'] = json_encode($data['title']);
                }

                if (isset($data['short_description']) && is_string($data['short_description'])) {
                    $data['short_description'] = json_encode($data['short_description']);
                }
                $record = static::getModel()::create($data);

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
                $record = static::getModel()::create($data);
                // dd($record);

                Notification::make()
                    ->title(__('ms_lang.group_created_as_draft'))
                    ->success()
                    ->send();
            }

            foreach ($units as $unit) {
                $unitRecord = ClassUnit::updateOrCreate([
                    'class_id' => $record->id,
                    'title' => $unit['title'],
                    'description' => $unit['description'],
                ]);

                $plans = LessonPlan::whereIn('id', collect($unit['lesson_plans'])->pluck('id')->toArray())->get();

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

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                TeacherGroup::query()->whereNot('type', 'private')
                    ->where('teacher_id', Auth::id())
                    ->with(['subject'])
            )
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->sortable()
                    ->alignment(Alignment::Center)
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject.name')
                    ->label(__('ms_lang.subject'))
                    ->sortable()
                    ->alignment(Alignment::Center)
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->alignment(Alignment::Center)
                    ->formatStateUsing(fn($state) => match ($state) {
                        'draft' => __('ms_lang.draft'),
                        'pending' => __('ms_lang.pending_review'),
                        'published' => __('ms_lang.published'),
                        'canceled' => __('ms_lang.cancelled'),
                        'completed' => __('ms_lang.completed'),
                        'live' => __('ms_lang.live'),
                    })
                    ->color(fn($state) => match ($state) {
                        'draft' => 'gray',
                        'pending' => 'warning',
                        'published' => 'primary',
                        'canceled' => 'danger',
                        'completed' => 'success',
                        'live' => 'warning',
                    })
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->sortable(),
                TextColumn::make('gradeLevel.name')
                    ->label(__('ms_lang.grade_level'))
                    ->default(__('ms_lang.Unknown')),
                TextColumn::make('days')
                    ->label(__('ms_lang.schedule'))
                    ->state(function ($record) {
                        if (!$record->schedule_days) {
                            return __('ms_lang.Unknown');
                        }

                        // Ensure we're working with an array
                        $days = is_array($record->schedule_days)
                            ? $record->schedule_days
                            : json_decode($record->schedule_days, true);

                        $days = is_array($days) ? $days : [$record->schedule_days];

                        return implode(' / ', array_map(fn($v) => __("ms_lang.$v"), $days));
                    })
                    ->alignment(Alignment::Center)
                    ->default(__('ms_lang.Unknown')),
                TextColumn::make('time')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.schedule_time'))
                    ->state(function ($record) {
                        if (!$record->schedule_time) {
                            return __('ms_lang.Unknown');
                        }
                        $date = new DateTime($record->schedule_time);
                        return parseDate($date)?->translatedFormat('h:i A');
                    })
                    ->default(__('ms_lang.Unknown')),
                Tables\Columns\TextColumn::make('start_time')
                    ->label(__('ms_lang.start_time'))
                    ->alignment(Alignment::Center)
                    ->state(fn($record) => parseDate($record->class_start_time)?->format('H:i') ?: __('ms_lang.Unknown')),
                ViewColumn::make('max_user')
                    ->label(__('ms_lang.enrollments'))
                    ->alignment(Alignment::Center)
                    ->view('modules.teacher.filament.tables.progressbar-column')
                    ->viewData(fn($record) => [
                        'maxStudents' => $record->max_students,
                        'enrollments' => $record->enrollments->count()
                    ]),

                /***************************************************************************************** */


                // Tables\Columns\IconColumn::make('moderator_link')
                //     ->label(__('ms_lang.link'))
                //     ->url(fn($record) => $record->moderator_link . '/' . (Auth::id() ?? 'guest'))
                //     ->openUrlInNewTab()
                //     ->alignment(Alignment::Center)
                //     ->icon('heroicon-o-link'),
                // //////////////////////////////////////////////////////////////////////

                // Tables\Columns\TextColumn::make('moderator_link')
                //     ->label('Moderator Link')
                //     ->url(fn ($record) => $record->moderator_link . '/' . (Auth::id() ?? 'guest'))
                //     ->openUrlInNewTab()
                //     ->limit(30), // optional: truncate long URLs

                // use Illuminate\Support\Facades\Auth;
                // use Carbon\Carbon;

                \Filament\Tables\Columns\IconColumn::make('moderator_link')
                    ->label(__('ms_lang.moderator_link'))
                    ->url(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                        $now = now();

                        return ($now >= $startWindow && $now <= $endWindow)
                            ? $record->moderator_link . '/' . auth()->id()
                            : null;
                    })
                    ->openUrlInNewTab()
                    ->icon(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                        $now = now();

                        // Show link icon if current time is within the window, else clock icon
                        return ($now->between($startWindow, $endWindow))
                            ? 'heroicon-o-link'
                            : 'heroicon-o-clock';
                    })
                    ->color(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                        $now = now();

                        // Primary color if within window, gray otherwise
                        return ($now->between($startWindow, $endWindow))
                            ? 'primary'
                            : 'gray';
                    })

                    ->tooltip(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                        $now = now();

                        if ($now < $startWindow) {
                            return __('ms_lang.link_not_yet_available');
                        } elseif ($now > $endWindow) {
                            return __('ms_lang.meeting_ended');
                        }

                        return __('ms_lang.click_to_join');
                    })
                    ->action(
                        Tables\Actions\Action::make('open_moderator_link')
                            ->icon('heroicon-o-arrow-top-right-on-square')
                            ->visible(function ($record) {
                                $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                                $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                                $now = now();

                                return $now >= $startWindow && $now <= $endWindow;
                            })
                            ->url(fn($record) => $record->moderator_link . '/' . auth()->id())
                            ->openUrlInNewTab()
                    )
                    ->extraAttributes(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                        $now = now();

                        $isActive = $now >= $startWindow && $now <= $endWindow;

                        return [
                            'wire:click' => $isActive
                                ? '' // Link active, no warning
                                : "\$dispatch('notify', {type: 'warning', message: '" . __('meeting.link_expired') . "'})",
                            'style' => 'cursor: ' . ($isActive ? 'pointer' : 'default'),
                        ];
                    }),


                // /////////////////////////////////////////////////////////////////


                /******************************************************************************************* */


                Tables\Columns\IconColumn::make('View Recordings')
                    // ->extraAttributes([
                    //     'style' => 'background: #EAECF0; border-radius: 8px; margin-top:10px; margin-right: 1rem; margin-left: 1rem;',
                    //     'class' => 'mx-4 fi-btn .fi-color-primary relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action'
                    // ])
                    // ->color('#000')
                    ->label(__('ms_lang.view_recordings'))
                    ->state('heroicon-o-video-camera')
                    ->icon('heroicon-o-video-camera')
                    ->url(fn($record) => url('recordings/' . $record->meeting_id))
                    ->openUrlInNewTab()
                    ->alignment(Alignment::Center)
                    ->grow(false),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->alignment(Alignment::Center)
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->options([
                        'draft' => __('ms_lang.draft'),
                        'pending' => __('ms_lang.pending_review'),
                        'published' => __('ms_lang.published'),
                        'upcoming' => __('ms_lang.upcoming'),
                        'completed' => __('ms_lang.completed'),
                        'cancelled' => __('ms_lang.cancelled'),
                    ]),

                Tables\Filters\SelectFilter::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->relationship('subject', 'name'),

                Tables\Filters\SelectFilter::make('grade_level')
                    ->label(__(key: 'ms_lang.grade_level'))
                    ->relationship('gradeLevel', 'name'),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            // ->deferFilters()

            ->actionsColumnLabel(__('ms_lang.actions'))
            ->actionsAlignment('center')
            ->actions([
                ActionGroup::make([
                    ActionGroup::make([
                        // Tables\Actions\ViewAction::make(),
                        Tables\Actions\Action::make('show_details')
                            ->label(__('ms_lang.show_details'))
                            ->icon('heroicon-o-eye')
                            ->color('primary')
                            ->url(fn(TeacherGroup $record) => static::getUrl('details', ['record' => $record]))
                            ->openUrlInNewTab(false),
                    ])
                        ->extraAttributes(['class' => 'text-center'])
                        ->dropdown(false),
                    ActionGroup::make([
                        Tables\Actions\Action::make('edit')
                            ->label(__('ms_lang.edit'))
                            ->icon('heroicon-o-pencil-square')
                            ->visible(fn($record) => $record->status == 'draft')
                            ->url(
                                fn($record) => $record->type == 'package'
                                    ? self::getUrl('edit', ['record' => $record])
                                    : TeacherGroupsResource::getUrl('edit', ['record' => $record])
                            ),
                    ])
                        ->extraAttributes(['class' => 'text-center'])
                        ->dropdown(false),
                    ActionGroup::make([
                        Tables\Actions\Action::make('cancel')
                            ->label(__('ms_lang.cancel'))
                            ->icon('heroicon-o-x-circle')
                            ->color('danger')
                            ->requiresConfirmation()
                            ->modalHeading(__('ms_lang.cancel_class'))
                            ->modalSubheading(__('ms_lang.are_you_sure_cancel_class'))
                            ->form([
                                Forms\Components\Textarea::make('cancellation_reason')
                                    ->label(__('ms_lang.cancellation_reason'))
                                    ->placeholder(__('ms_lang.optional_cancellation_reason'))
                                    ->maxLength(500)
                                    ->rows(3),
                            ])
                            ->action(function (TeacherGroup $record, array $data) {
                                if ($record->teacher_id !== auth()->id()) {
                                    Notification::make()
                                        ->title(__('ms_lang.unauthorized_action'))
                                        ->body(__('ms_lang.only_assigned_teacher_can_cancel'))
                                        ->danger()
                                        ->send();
                                    return;
                                }
                                if ($record->class_start_time <= now()) {
                                    Notification::make()
                                        ->title(__('ms_lang.cannot_cancel_class'))
                                        ->body(__('ms_lang.class_already_started_cannot_cancel'))
                                        ->danger()
                                        ->send();
                                    return;
                                }
                                try {
                                    DB::transaction(function () use ($record, $data) {
                                        $record->update([
                                            'status' => 'cancelled',
                                            'cancellation_reason' => $data['cancellation_reason'] ?? null,
                                            'cancelled_at' => now(),
                                            'cancelled_by' => auth()->id(),
                                        ]);

                                        $enrollments = $record->enrollments()->get();

                                        if ($enrollments->count() > 0) {
                                            foreach ($enrollments as $enrollment) {
                                                static::refundToStudent($enrollment);

                                                static::sendCancellationNotification($enrollment->student, $record);
                                            }

                                            Notification::make()
                                                ->title(__('ms_lang.class_cancelled'))
                                                ->body(__('ms_lang.class_cancelled_with_refunds', ['count' => $enrollments->count()]))
                                                ->success()
                                                ->send();
                                        } else {
                                            Notification::make()
                                                ->title(__('ms_lang.class_cancelled'))
                                                ->body(__('ms_lang.class_cancelled_no_students'))
                                                ->success()
                                                ->send();
                                        }
                                    });
                                } catch (\Exception $e) {
                                    Notification::make()
                                        ->title(__('ms_lang.error_cancelling_class'))
                                        ->body($e->getMessage())
                                        ->danger()
                                        ->send();
                                }
                            })
                            ->visible(
                                fn(TeacherGroup $record) => ($record->status !== 'published') &&
                                    $record->canBeCancelled() &&
                                    $record->teacher_id === auth()->id()
                            ),
                    ])
                        ->extraAttributes(['class' => 'text-center'])
                        ->dropdown(false)
                ])
                    ->extraAttributes(['class' => 'text-center'])
                    ->size(ActionSize::ExtraLarge)
                    ->color('gray')
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassPackages::route('/'),
            'create' => Pages\CreateClassPackage::route('/courses/create'),
            'view' => Pages\ViewClassPackage::route('/courses/{record}'),
            'edit' => Pages\EditClassPackage::route('/courses/{record}/edit'),
            'details' => Pages\ClassPackageDetails::route('/courses/{record}/details'),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.lessons_management');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.lessons_management');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.class_package');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.lessons_management');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.classes_management');
    }



    private static function refundToStudent($enrollment)
    {
        $userBalance = UserBalance::where('user_id', $enrollment->student_id)->first();
        if ($userBalance) {
            $userBalance->balance_minutes += $enrollment->teacherGroup->duration_minutes;
            $userBalance->save();
        } else {
            UserBalance::create([
                'user_id' => $enrollment->student_id,
                'balance_minutes' => $enrollment->teacherGroup->duration_minutes,
            ]);
        }

        Transaction::create([
            'user_id' => $enrollment->student_id,
            'amount' => $enrollment?->teacherGroup?->price_per_student,
            'type' => 4,
            'lesson_id' => $enrollment?->group_id,
            'description' => 'استرجاع مبلغ حصة ملغاة: ' . $enrollment?->teacherGroup?->title,
            'status' => 1,
        ]);

        $enrollment->update(['status' => 'cancelled']);
    }

    private static function sendCancellationNotification($student, $class)
    {
        Mail::to($student->email)->send(new ClassCancellationMail($class, $student));
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', 'package');
    }
}
