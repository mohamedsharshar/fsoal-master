<?php

namespace Modules\Teacher\Filament\Resources\QuestionResource\Pages;

use App\Models\Option;
use Modules\Teacher\Filament\Resources\QuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Support\Enums\Alignment;
use Modules\Teacher\Filament\Resources\QuestionResource\Pages;
use Modules\Teacher\Filament\Resources\QuestionResource\RelationManagers;
use App\Models\Question;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserSubject;
use Filament\Forms\Components\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Monolog\Level;
use Illuminate\Support\Arr;


class CreateQuestion extends CreateRecord
{
    protected static string $resource = QuestionResource::class;

    public array $options = [
        [
            'id' => null,
            'option_text' => '',
            'is_correct' => 0,
            'img' => null,
        ],
    ];

    protected function preserveFormDataWhenCreatingAnother(array $data): array
    {
        return Arr::only($data, ['subject_id', 'grade_level_id', 'topic_id']);
    }

    public function afterCreate()
    {
        $record = $this->record;
        foreach ($this->options as $option) {
            if ($option['is_correct'] == 'on') {
                $option['is_correct'] = 1;
            };
            Option::updateOrCreate([
                'id' => $option['id'],
                'question_id' => $this->record->id,
            ], $option);
        }

        $this->options = [
            [
                'id' => null,
                'option_text' => '',
                'is_correct' => 0
            ],
        ];

        $this->dispatch('record-saved-successfully');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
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
                            ->required()
                            ->options([
                                'easy' => __('ms_lang.level_easy'),
                                'medium' => __('ms_lang.level_medium'),
                                'hard' => __('ms_lang.level_hard'),
                            ]),
                    ]),
                Forms\Components\FileUpload::make('img')
                    ->label(__('ms_lang.image'))
                    ->image()
                    ->maxSize(2048)
                    ->columnSpanFull(),
                Forms\Components\Radio::make('type')
                    ->label(__('ms_lang.type'))
                    ->live()
                    ->inline()
                    ->required()
                    ->options([
                        'mcq' => __('ms_lang.mcq'),
                        'multi_choices' => __('ms_lang.multi_choices')
                    ])
                    ->afterStateUpdated(function () {
                        foreach ($this->options as $option) {
                            $option['is_correct'] = 0;
                        }
                    })
                    ->columnSpanFull(),
                Forms\Components\Grid::make(1)
                    ->schema([
                        ViewField::make('')
                            // ->visible(fn(Get $get) => $get('type'))
                            ->label(__('ms_lang.choose_correct_answer'))
                            // ->view('teacher::filament.forms.options-input')
                            ->view('teacher::filament.forms.options-form')
                            ->viewData(fn(Get $get) => [
                                'options' => $this->options,
                                'get' => $get
                            ])
                            ->rules(function () {
                                $this->validate([
                                    'options' => ['required', 'array'],
                                    'options.*.option_text' => ['required', 'string', 'max:255'],
                                ]);

                                if (!collect($this->options)->contains('is_correct', 1)) {
                                    $this->addError('options', __('ms_lang.must_contain_at_least_one_correct_answer'));
                                    return;
                                }
                            })
                    ])
                    ->columnSpan(2),
                Forms\Components\RichEditor::make('explaination')
                    ->label(__('ms_lang.explaination'))
                    ->columnSpanFull(),
            ]);
    }

    public function optionsForm(Form $form): Form
    {
        $inputs = [];
        // dd($this->data);

        foreach ($this->options as $index => $option) {
            $inputs[] =
                Grid::make(12)
                ->extraAttributes([
                    'class' => 'items-center'
                ])
                ->schema([
                    TextInput::make("options.$index.option_text")
                        ->hiddenLabel()
                        ->maxLength(255)
                        ->minLength(10)
                        ->live()
                        ->extraAttributes([
                            'class' => 'my-auto'
                        ])
                        ->columnSpan(8),
                    FileUpload::make("options.$index.img")
                        ->hiddenLabel()
                        ->image()
                        ->live()
                        ->columnSpan(3),
                    ViewField::make('')
                            ->view('teacher::filament.forms.options-input')
                            ->viewData(fn(Get $get) => [
                                'get' => $get,
                                'index' => $index,
                                'countOptions' => count($this->options),
                            ])
                ]);
        }
        return $form
            ->schema($inputs);
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->form(static::getResource()::form(
                $this->makeForm()
                    ->operation('create')
                    ->model($this->getModel())
                    ->statePath($this->getFormStatePath())
                    ->columns($this->hasInlineLabels() ? 1 : 2)
                    ->inlineLabel($this->hasInlineLabels()),
            )),
            'optionsForm',
        ];
    }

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
}
