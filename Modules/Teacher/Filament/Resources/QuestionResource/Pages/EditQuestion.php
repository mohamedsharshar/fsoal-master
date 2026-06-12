<?php

namespace Modules\Teacher\Filament\Resources\QuestionResource\Pages;

use Modules\Teacher\Filament\Resources\QuestionResource;
use Filament\Actions;
use Filament\Actions\ReplicateAction;
use Filament\Resources\Pages\EditRecord;
use App\Models\Option;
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
use Filament\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\Grid;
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

class EditQuestion extends EditRecord
{
    protected static string $resource = QuestionResource::class;
    public array $options = [
        [
            'id' => null,
            'option_text' => '',
            'is_correct' => 0
        ],
    ];

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            ReplicateAction::make()
                ->button()
                ->color('primary')
                ->record(fn($record) => $record),
            // Actions\DeleteAction::make(),
            // Actions\ForceDeleteAction::make(),
            // Actions\RestoreAction::make(),
        ];
    }

    public function mutateFormDataBeforeSave($data): array
    {
        $this->validate([
            'options.*.option_text' => 'bail|required|string'
        ]);

        return $data;
    }

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);

        $this->authorizeAccess();

        $this->options = Option::where('question_id', $this->record->id)
            ->select(['id', 'option_text', 'is_correct'])
            ->get()
            ->toArray();

        foreach ($this->options as $key => $value) {
            $this->options[$key]['is_correct'] = (bool) $value['is_correct'];
        }
        $this->fillForm();

        $this->previousUrl = url()->previous();
    }

    public function afterSave()
    {
        $record = $this->record;

        foreach ($this->options as $option) {
            Option::updateOrCreate([
                'id' => $option['id'],
                'question_id' => $this->record->id,
            ], $option);
        }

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
                            ->visible(fn(Get $get) => $get('type'))
                            ->label(__('ms_lang.choose_correct_answer'))
                            ->view('teacher::filament.forms.options-input')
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

    public function addOption()
    {
        $this->options[] = [
            'id' => null,
            'option_text' => '',
            'is_correct' => 0,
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
