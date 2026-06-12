<?php

namespace Modules\Teacher\Filament\Resources\QuestionResource\Pages;

use App\Models\Question;
use Modules\Teacher\Filament\Resources\QuestionResource;
use Filament\Actions;
use Filament\Actions\ReplicateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Guava\FilamentModalRelationManagers\Actions\Action\RelationManagerAction;
use Modules\Teacher\Filament\Resources\QuestionResource\RelationManagers\QuizzesRelationManager;
use Filament\Resources\Pages\EditRecord;
use App\Models\Option;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Support\Enums\Alignment;
use Modules\Teacher\Filament\Resources\QuestionResource\Pages;
use Modules\Teacher\Filament\Resources\QuestionResource\RelationManagers;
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
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Monolog\Level;

class ViewQuestion extends ViewRecord
{
    protected static string $resource = QuestionResource::class;

    public $options = [];

    protected function getHeaderActions(): array
    {
        $record = $this->getRecord();

        return [
            Actions\EditAction::make()
                ->visible($record->quizzes->whereNull('archived_at')->count() === 0),
            RelationManagerAction::make('quizzes')
                ->label(__('ms_lang.usage_history'))
                ->record($this->getRecord())
                ->color('primary')
                ->relationManager(QuizzesRelationManager::class),

            Actions\Action::make('duplicate')
                ->label(__('ms_lang.duplicate'))
                ->icon('heroicon-o-document-duplicate')
                ->color('gray')
                ->action(function (Question $record) {
                    $newRecord = $record->replicate();
                    $newRecord->question_text = $record->question_text . ' (' . __('ms_lang.copy') . ')';
                    // $newRecord->status = 'draft';
                    $newRecord->save();

                    foreach ($record->options as $option) {
                        $newOption = $option->replicate();
                        $newOption = $option->question_id = $newRecord->id;
                        $option->save();
                    }

                    Notification::make()
                        ->title(__('ms_lang.duplicate_success'))
                        ->success()
                        ->send();

                    return redirect(static::getResource()::getUrl('edit', ['record' => $newRecord]));
                }),
        ];
    }

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);

        $this->authorizeAccess();

        if (! $this->hasInfolist()) {
            $this->options = Option::where('question_id', $this->record->id)
                ->select(['id', 'option_text', 'is_correct'])
                ->get()
                ->toArray();

            foreach ($this->options as $key => $value) {
                $this->options[$key]['is_correct'] = (bool) $value['is_correct'];
            }

            $this->fillForm();
        }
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
                Forms\Components\Radio::make('answer')
                    ->label(__('ms_lang.answer'))
                    ->options([
                        'true' => __('ms_lang.true'),
                        'false' => __('ms_lang.false'),
                    ])
                    ->required()
                    ->inline()
                    ->inlineLabel()
                    ->visible(fn(Forms\Get $get) => $get('type') == 't_f'),
                Forms\Components\Grid::make(1)
                    ->schema([
                        ViewField::make('')
                            ->label(__('ms_lang.choose_correct_answer'))
                            ->view('teacher::filament.forms.options-input')
                            ->viewData(fn(Get $get) => [
                                'options' => $this->options,
                                'get' => $get,
                                'isViewPage' => true,
                            ])
                    ])
                    ->columnSpan(2),
                Forms\Components\RichEditor::make('explaination')
                    ->label(__('ms_lang.explaination'))
                    ->columnSpanFull(),
            ]);
    }
}
