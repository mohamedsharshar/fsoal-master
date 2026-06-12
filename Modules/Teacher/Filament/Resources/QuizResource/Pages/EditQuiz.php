<?php

namespace Modules\Teacher\Filament\Resources\QuizResource\Pages;

use App\Models\Quiz;
use App\Models\Stage;
use App\Models\Option;
use Modules\Teacher\Filament\Resources\QuizResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Question;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms;
use Filament\Forms\Components\Actions as ComponentsActions;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Get;
use Illuminate\Support\HtmlString;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Database\Eloquent\Builder;
use Modules\Teacher\Filament\Resources\QuestionResource;

class EditQuiz extends EditRecord implements HasTable
{
    use InteractsWithTable;
    protected static string $resource = QuizResource::class;

    public array $selectedQuestions = [];
    public array $options = [
        [
            'id' => null,
            'option_text' => '',
            'is_correct' => 0
        ],
    ];


    public function addOption()
    {
        $this->options[] = [
            'id' => null,
            'option_text' => '',
            'is_correct' => false,
        ];
    }

    public function removeOption($id = null, $index)
    {
        if ($id) {
            Option::find($id)->delete();
        }

        unset($this->options[$index]);
    }

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);

        if ($this->record->status == Quiz::STATUS_ACTIVE) {
            redirect(QuizResource::getUrl('view', ['record' => $record]));
        }

        $this->authorizeAccess();

        $this->fillForm();

        $this->previousUrl = url()->previous();

        $this->selectedQuestions = $this->record->questions->pluck('id')->toArray();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema($this->quizFormSchema());
    }
    public function table(Table $table): Table
    {
        return $table
            ->header(null)
            ->headerActions([
                Action::make('create_new_question')
                    ->modal()
                    ->label(__('ms_lang.add_new_question'))
                    ->modalHeading(__('ms_lang.add_new_question'))
                    ->modalSubmitActionLabel(__('ms_lang.submit'))
                    ->form([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('subject_id')
                                    ->label(__('ms_lang.subject'))
                                    // ->relationship('subject')
                                    ->options(fn() => UserCurriculumSubject::where('user_id', auth()->id())
                                        ->with('subject')
                                        ->get()
                                        ->filter(fn($item) => $item->subject && $item->subject->name)
                                        ->pluck('subject.name', 'subject.id')
                                        ->unique())
                                    ->required()
                                    ->searchable(),
                                Forms\Components\Select::make('grade_level_id')
                                    ->label(__('ms_lang.grade_level'))
                                    ->options(fn() => Stage::all()->pluck('name', 'id')->toArray())
                                    ->default(null),
                                Forms\Components\TextInput::make('topic_id')
                                    ->label(__('ms_lang.topic'))
                                    ->default(null),
                            ]),
                        Grid::make(5)
                            ->schema([
                                Forms\Components\TextInput::make('question_text')
                                    ->label(__('ms_lang.question_text'))
                                    ->maxLength(255)
                                    ->minLength(10)
                                    ->required()
                                    ->columnSpan(4),
                                Forms\Components\Select::make('difficulty')
                                    ->label(__('ms_lang.difficulty'))
                                    ->columnSpan(1)
                                    ->options([
                                        'easy' => __('ms_lang.level_easy'),
                                        'medium' => __('ms_lang.level_medium'),
                                        'hard' => __('ms_lang.level_hard'),
                                    ]),
                            ]),
                        Forms\Components\Radio::make('type')
                            ->label(__('ms_lang.type'))
                            ->live()
                            ->inline()
                            ->required()
                            ->options([
                                'mcq' => __('ms_lang.mcq'),
                                'multi_choices' => __('ms_lang.multi_choices')
                            ])
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(1)
                            ->schema([
                                ViewField::make('')
                                    ->label(__('ms_lang.choose_correct_answer'))
                                    ->view('teacher::filament.forms.options-input')
                                    ->viewData(fn(Get $get) => [
                                        'options' => $this->options,
                                        'get' => $get
                                    ])
                            ])
                            ->columnSpan(2),
                        Forms\Components\RichEditor::make('explaination')
                            ->label(__('ms_lang.explaination'))
                            ->columnSpanFull(),
                    ])
                    ->action(function ($data) {

                        $question = Question::create([
                            'subject_id'     => $data['subject_id'] ?? null,
                            'grade_level_id' => $data['grade_level_id'] ?? null,
                            'topic_id'       => $data['topic_id'] ?? null,
                            'question_text'  => $data['question_text'],
                            'difficulty'     => $data['difficulty'] ?? 'medium',
                            'type'           => $data['type'],
                            'explaination'   => $data['explaination'] ?? null,
                        ]);

                        if ($data['type'] === 't_f') {
                            $isCorrect = ($data['answer'] ?? '') === 'true';
                            $question->options()->createMany([
                                ['option_text' => __('ms_lang.true'),  'is_correct' => $isCorrect],
                                ['option_text' => __('ms_lang.false'), 'is_correct' => !$isCorrect],
                            ]);
                        }

                        if (!empty($data['options']) && in_array($data['type'], ['mcq', 'multi_choices'])) {
                            foreach ($data['options'] as $optionData) {
                                $question->options()->create([
                                    'option_text' => $optionData['option_text'],
                                    'is_correct'  => $optionData['is_correct'] ?? false,
                                ]);
                            }
                        }

                        Notification::make()
                            ->title(__('ms_lang.question_created'))
                            ->body(__('ms_lang.question_added_successfully'))
                            ->success()
                            ->send();
                    })
            ])
            ->query(Question::query()->where('added_by', Auth::id())->latest())
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                ViewColumn::make('selectedQuestions')
                    ->label('')
                    ->alignment(Alignment::Center)
                    // ->alignment(Alignment::Center)
                    ->view('modules.teacher.filament.tables.checkbox-column'),
                TextColumn::make('question_text')
                    ->alignment(Alignment::Start)
                    ->label(__('ms_lang.question_text'))
                    ->searchable()
                    ->weight(FontWeight::Bold),
                TextColumn::make('type')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.question_type'))
                    ->default(__('ms_lang.Unknown'))
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'mcq' => __('ms_lang.mcq'),
                        't_f' => __('ms_lang.true_false'),
                        'multi_choices' => __('ms_lang.multi_choices')
                    }),
                TextColumn::make('topic')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.topic'))
                    ->default(__('ms_lang.Unknown'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->alignment(Alignment::Center)
                    ->dateTime()
                    ->sortable(),
            ])
            ->filtersFormColumns(4)
            ->actions([
                Action::make('review')
                    ->label(__('ms_lang.review'))
                    ->hiddenLabel()
                    ->icon('heroicon-o-eye')
                    ->color('#000')
                    ->size('3xl')
                    ->modal()
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->closeModalByClickingAway()
                    ->modalContent(fn($record) => view('teacher::filament.modals.preview-question', ['question' => $record]))
                    ->action(fn($record) => $this->selectedQuestions[] = $record->id),
            ])
            ->filters([
                // Tables\Filters\TrashedFilter::make(),

                Tables\Filters\SelectFilter::make('subject_id')
                    ->label(__('ms_lang.subject'))
                    // ->relationship('subject', 'name')
                    ->options(UserCurriculumSubject::where('user_id', auth()->id())
                        ->with('subject')
                        ->get()
                        ->filter(fn($item) => $item->subject && $item->subject->name)
                        ->pluck('subject.name', 'subject.id')
                        ->unique()),

                Tables\Filters\SelectFilter::make('category_id')
                    ->label(__('ms_lang.category'))
                    ->options(
                        function () {
                            $topics = Question::select('category_id')
                                ->where('added_by', Auth::id())
                                ->distinct()
                                ->whereNotNull('category_id')
                                ->orderBy('category_id')
                                ->pluck('category_id', 'category_id')
                                ->toArray();
                            return $topics;
                        }
                    )
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('topic_id')
                    ->label(__('ms_lang.topic'))
                    ->options(
                        function () {
                            $topics = Question::select('topic_id')
                                ->where('added_by', Auth::id())
                                ->distinct()
                                ->whereNotNull('topic_id')
                                ->orderBy('topic_id')
                                ->pluck('topic_id', 'topic_id')
                                ->toArray();
                            return $topics;
                        }
                    )
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('type')
                    ->label(__('ms_lang.type'))
                    ->options([
                        'mcq' => __('ms_lang.mcq'),
                        // 't_f' => __('ms_lang.true_false'),
                        'multi_choices' => __('ms_lang.multi_choices')
                    ]),

                Tables\Filters\SelectFilter::make('difficulty')
                    ->label(__('ms_lang.difficulty')),

                Tables\Filters\SelectFilter::make('teacher.name')
                    ->label(__('ms_lang.created_by'))
                    ->relationship('teacher', 'name')
                    ->searchable()
                    ->preload()
                    ->options(
                        fn() => User::where('role_id', User::TEACHER)
                            ->where('status', 'active')
                            ->where('id', Auth::id())
                            ->pluck('name', 'id')
                    ),

                // Tables\Filters\SelectFilter::make('status')
                //     ->options([
                //         'draft' => __('ms_lang.draft'),
                //         'published' => __('ms_lang.published'),
                //         'archived' => __('ms_lang.archived'),
                //     ])
                //     ->label(__('ms_lang.created_at')),

            ], FiltersLayout::AboveContent);
    }

    public function saveRecord($record = null, $data)
    {
        $questions = Question::whereIn('id', $this->selectedQuestions)->get();

        $questions = collect($questions)->mapWithKeys(
            fn($question) =>
            [
                $question->id => [
                    'order' => $question->order
                ]
            ]
        )->toArray();

        $data['teacher_id'] = Auth::id();

        unset($data['preview']);

        if ($record) {
            $record->update($data);
        } else {

            $record = self::getModel()::create($data);
        }

        $record->questions()->sync($questions);

        Notification::make()
            ->success()
            ->title(__('ms_lang.draft_created_success'))
            ->send();

        return redirect(QuizResource::getUrl('view', ['record' => $record->id]));
    }

    public function quizFormSchema(): array
    {
        return [
            Forms\Components\Wizard::make()
                // ->skippable()
                ->extraAlpineAttributes([
                    '@questions-step.window' => "step='add_questions'",
                    '@review-step.window' => "step='review_save'",
                ])
                ->steps([
                    Forms\Components\Wizard\Step::make(__('ms_lang.basic_info'))
                        ->id('basic_info')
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
                                        ">' . __('ms_lang.quiz_create.step1.title') . '</h3>
                                    <p style="
                                            color: rgba(71, 84, 103, 1);
                                            font-weight: 500;
                                            font-style: Medium;
                                            font-size: 16px;
                                            leading-trim: NONE;
                                            line-height: 24px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                            ">' . __('ms_lang.quiz_create.step1.description') . '</p>
                                ')),

                            Section::make()
                                ->hiddenLabel()
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label(__('ms_lang.title'))
                                        ->required()
                                        ->placeholder(__('ms_lang.insert_title'))
                                        ->live()
                                        ->maxLength(255),

                                    Grid::make(2)
                                        ->schema([
                                            Forms\Components\Select::make('subject_id')
                                                ->label(__('ms_lang.subject'))
                                                ->searchable()
                                                ->preload()
                                                ->live()
                                                ->options(fn() => UserCurriculumSubject::where('user_id', auth()->id())
                                                    ->with('subject')
                                                    ->get()
                                                    ->filter(fn($item) => $item->subject && $item->subject->name)
                                                    ->pluck('subject.name', 'subject.id')
                                                    ->unique())
                                                ->required(),

                                            Select::make('grade_level_id')
                                                ->label(__('ms_lang.grade_level'))
                                                ->relationship('gradeLevel', 'name')
                                                ->default(null),

                                            Forms\Components\Select::make('type')
                                                ->label(__('ms_lang.type'))
                                                ->options([
                                                    'practice' => __('ms_lang.practice'),
                                                    'graded' => __('ms_lang.graded'),
                                                    'timed' => __('ms_lang.timed'),
                                                    'competition' => __('ms_lang.competition'),
                                                ])
                                                ->live()
                                                ->required()
                                                ->default(null),

                                            Forms\Components\TextInput::make('topic_id')
                                                ->label(__('ms_lang.topic'))
                                                ->live()
                                                ->default(null),

                                            Forms\Components\TextInput::make('duration')
                                                ->label(__('ms_lang.duration_minutes'))
                                                ->numeric()
                                                ->live()
                                                ->columnSpanFull()
                                                ->visible(fn(Get $get) => $get('type') == 'timed')
                                                ->default(0)
                                                ->minValue(0)
                                                ->required(),

                                            Forms\Components\Toggle::make('review_allowed')
                                                ->label(__('ms_lang.review_allowed'))
                                                ->live()
                                                ->hint(__('ms_lang.Allow students to review submission')),

                                            Forms\Components\Toggle::make('is_shuffled')
                                                ->label(__('ms_lang.shuffled_questions'))
                                                ->live()
                                                ->hint(__('ms_lang.Suffle quiz questions')),

                                            Forms\Components\TextInput::make('passing_mark')
                                                ->label(__('ms_lang.passing_mark'))
                                                ->required()
                                                ->live()
                                                ->numeric()
                                                ->default(0)
                                                ->required(),

                                            Forms\Components\TextInput::make('max_attempts')
                                                ->label(__('ms_lang.max_attempts'))
                                                ->default(1)
                                                ->numeric()
                                                ->live()
                                                ->minValue(1),

                                        ]),

                                    Forms\Components\RichEditor::make('description')
                                        ->label(__('ms_lang.description'))
                                        ->live(),
                                ])
                                ->extraAttributes([
                                    'class' => 'w-75'
                                ]),


                            Forms\Components\Actions::make([
                                Forms\Components\Actions\Action::make('next')
                                    ->label(__('ms_lang.next_step'))
                                    ->action(function ($livewire, Forms\Set $set, $record) {
                                        $livewire->validate();
                                        $livewire->dispatch('questions-step');
                                    }),
                                Forms\Components\Actions\Action::make('save_as_draft')
                                    ->label(__('ms_lang.save_as_draft'))
                                    ->color('primary')
                                    ->outlined()
                                    // ->color('secondary')
                                    ->action(function ($livewire, Forms\Set $set, $record) {
                                        $set('status', Quiz::STATUS_DRAFT);
                                        self::saveRecord($record, $livewire->data);
                                    }),
                            ])
                                ->alignCenter()
                                ->fullWidth(),

                        ]),
                    Forms\Components\Wizard\Step::make(__('ms_lang.Add Questions'))
                        ->id('add_questions')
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
                                        ">' . __('ms_lang.quiz_create.step2.title') . '</h3>
                                    <p style="
                                            color: rgba(71, 84, 103, 1);
                                            font-weight: 500;
                                            font-style: Medium;
                                            font-size: 16px;
                                            leading-trim: NONE;
                                            line-height: 24px;
                                            letter-spacing: 0%;
                                            text-align: right;
                                            ">' . __('ms_lang.quiz_create.step2.description') . '</p>
                                ')),

                            Section::make()
                                ->schema([

                                    ViewField::make('')
                                        ->hiddenLabel()
                                        ->view('teacher::filament.tables.questions-table'),

                                ]),

                            Forms\Components\Actions::make([
                                Forms\Components\Actions\Action::make('next_to_review')
                                    ->label(__('ms_lang.next_step'))
                                    ->action(function ($livewire, Forms\Set $set, $record) {
                                        // dd($this->selectedQuestions);
                                        if (!count($this->selectedQuestions)) {
                                            $livewire->dispatch('need_at_least_one_question_selected');
                                            return;
                                        }
                                        $livewire->dispatch('review-step');
                                    }),
                                Forms\Components\Actions\Action::make('save_as_draft')
                                    ->label(__('ms_lang.save_as_draft'))
                                    ->color('primary')
                                    ->outlined()
                                    // ->color('secondary')
                                    ->action(function ($livewire, Forms\Set $set, $record) {
                                        $set('status', Quiz::STATUS_DRAFT);
                                        self::saveRecord($record, $livewire->data);
                                    }),
                            ])
                                ->alignCenter()
                                ->fullWidth(),

                        ]),
                    Forms\Components\Wizard\Step::make(__('ms_lang.Review & Save'))
                        ->id('review_save')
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
                                    ">' . __('ms_lang.quiz_create.step3.title') . '</h3>
                                <p style="
                                        color: rgba(71, 84, 103, 1);
                                        font-weight: 500;
                                        font-style: Medium;
                                        font-size: 16px;
                                        leading-trim: NONE;
                                        line-height: 24px;
                                        letter-spacing: 0%;
                                        text-align: right;
                                        ">' . __('ms_lang.quiz_create.step3.description') . '</p>
                            ')),

                            Section::make()
                                ->schema([

                                    Forms\Components\ViewField::make('')
                                        ->view('teacher::filament.modals.preview-quiz')
                                        ->label(false)
                                        ->viewData(fn(Get $get, $livewire) => [
                                            'quizQuestions' => $this->selectedQuestions,
                                            'sortRandom' => $get('is_shuffled'),
                                            'get' => $get,
                                        ])
                                        ->columnSpanFull(),
                                ]),

                            Forms\Components\Actions::make([
                                Forms\Components\Actions\Action::make('save')
                                    ->label(__('ms_lang.save'))
                                    ->action(function ($livewire, Forms\Set $set, $record) {
                                        if (!count($this->selectedQuestions)) {
                                            $livewire->dispatch('need_at_least_one_question_selected');
                                            return;
                                        }
                                        $livewire->validate();
                                        $set('status', Quiz::STATUS_ACTIVE);
                                        self::saveRecord($record, $livewire->data);
                                    }),
                                Forms\Components\Actions\Action::make('save_as_draft')
                                    ->label(__('ms_lang.save_as_draft'))
                                    ->color('primary')
                                    ->outlined()
                                    // ->color('secondary')
                                    ->action(function ($livewire, Forms\Set $set, $record) {
                                        $set('status', Quiz::STATUS_DRAFT);
                                        self::saveRecord($record, $livewire->data);
                                    }),
                            ])
                                ->alignCenter()
                                ->fullWidth(),
                        ]),
                ])
                ->nextAction(fn(Forms\Components\Actions\Action $action) => $action->extraAttributes(['x-show' => 'false']))
                ->previousAction(fn(Forms\Components\Actions\Action $action) => $action->extraAttributes(['x-show' => 'false']))
                ->columnSpanFull(),
        ];
    }

    public function removeQuestion($id)
    {
        $key = array_search($id, $this->selectedQuestions);

        if ($key && is_integer($key)) {
            unset($this->selectedQuestions[$key]);
        }
    }
}
