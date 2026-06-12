<?php

namespace Modules\Teacher\Filament\Resources;

use App\Forms\Components\QuestionsTable;
use App\Models\Question;
use Modules\Teacher\Filament\Resources\QuizResource\Pages;
use Modules\Teacher\Filament\Resources\QuizResource\RelationManagers;
use App\Models\Enrollment;
use App\Models\Stage;
use App\Models\Quiz;
use App\Models\QuizAssignment;
use App\Models\QuizQuestion;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use Filament\Actions\CreateAction;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\View;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Actions\Table\RelationManagerAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Modules\Teacher\Filament\Resources\QuestionResource\Pages\CreateQuestion;
use Modules\Teacher\Filament\Resources\QuizResource\RelationManagers\MaxScoreAttemptRelationManager;
use Modules\Teacher\Filament\Resources\QuizResource\RelationManagers\StudentsAttemptedRelationManager;

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->modifyQueryUsing(fn($query) => $query->with('attempts', 'studentsAttempted', 'subject')
                ->where('teacher_id', Auth::id())
                ->withCount('questions'))
            ->columns([
                IconColumn::make('is_shuffled')
                    ->label('')
                    ->action(function ($record) {
                        $record->is_shuffled = !$record->is_shuffled;
                        $record->save();
                    })
                    ->tooltip(fn($record) => $record->is_shuffled ? __('ms_lang.shuffled_questions') : __('ms_lang.sorted_questions'))
                    ->alignment(Alignment::Center)
                    ->icon(fn($record) => 'heroicon-o-' . ($record->is_shuffled ? 'arrows-right-left' : 'bars-arrow-down')),
                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->weight(FontWeight::Bold)
                    ->alignment(Alignment::Center)
                    ->searchable(),
                Tables\Columns\TextColumn::make('topic_id')
                    ->label(__('ms_lang.topic'))
                    ->weight(FontWeight::Bold)
                    ->searchable()
                    ->alignment(Alignment::Center),
                Tables\Columns\TextColumn::make('questions_count')
                    ->label(__('ms_lang.qustions_count'))
                    ->weight(FontWeight::Bold)
                    ->alignment(Alignment::Center)
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold)
                    ->label(__('ms_lang.status'))
                    ->formatStateUsing(fn($state) => match ($state) {
                        Quiz::STATUS_ACTIVE => __('ms_lang.active'),
                        Quiz::STATUS_DRAFT => __('ms_lang.draft'),
                        Quiz::STATUS_SCHEDULED => __('ms_lang.scheduled')
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold)
                    ->label(__('ms_lang.duration_minutes'))
                    ->formatStateUsing(fn($state) => "$state " . __('ms_lang.minute'))
                    // ->numeric()
                    ->default('N/A')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold)
                    ->label(__('ms_lang.duration_minutes'))
                    ->formatStateUsing(fn($state) => "$state " . __('ms_lang.minute'))
                    // ->numeric()
                    ->default('N/A')
                    ->sortable(),
            ])
            ->filtersFormColumns(3)
            ->filters([
                Tables\Filters\SelectFilter::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->relationship('subject', 'name', function ($query) {
                        $teacherSubjects = UserCurriculumSubject::where('user_id', auth()->id())->pluck('subject_id')->toArray();
                        return $query->whereIn('id', $teacherSubjects);
                    })
                    ->searchable()
                    ->preload(),

                SelectFilter::make('topic_id')
                    ->label(__('ms_lang.topic'))
                    ->searchable()
                    ->preload()
                    ->options(function () {
                        return Quiz::query()
                            ->select('topic_id')
                            ->distinct()
                            ->orderBy('topic_id')
                            ->whereNotNull('topic_id')
                            ->pluck('topic_id', 'topic_id')
                            ->toArray();
                    }),

                SelectFilter::make('grade_level_id')
                    ->label(__('ms_lang.level'))
                    ->searchable()
                    ->preload()
                    ->relationship('gradeLevel', 'name'),

            ], layout: FiltersLayout::AboveContent)
            ->hiddenFilterIndicators()
            ->actions([
                ActionGroup::make([

                    ActionGroup::make([
                        Tables\Actions\ViewAction::make()
                            ->form(self::getViewFormSchema()),
                    ])
                        ->dropdown(false),
                    ActionGroup::make([
                        Tables\Actions\Action::make('restore')
                            ->visible(fn($record) => $record->archived_at)
                            ->label(__('ms_lang.restore'))
                            ->color('success')
                            ->action(function ($record) {
                                $record->update([
                                    'archived_at' => null,
                                ]);

                                Notification::make()
                                    ->title(__('ms_lang.restored_successfully'))
                                    ->success()
                                    ->send();
                            })
                            ->icon('heroicon-o-archive-box-x-mark'),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([

                        Tables\Actions\Action::make('duplicate')
                            ->label(__('ms_lang.duplicate'))
                            ->icon('heroicon-o-document-duplicate')
                            ->color('gray')
                            ->action(function (Quiz $record) {
                                $newQuiz = $record->replicate();
                                $newQuiz->title = $record->title . ' (' . __('ms_lang.copy') . ')';
                                $newQuiz->status = 'draft';
                                $newQuiz->archived_at = null;
                                $newQuiz->archived_by = null;
                                $newQuiz->archive_reason = null;
                                $newQuiz->save();

                                $newQuiz->questions()->sync($record->questions->pluck('id')->toArray());

                                Notification::make()
                                    ->title(__('ms_lang.duplicate_success'))
                                    ->success()
                                    ->send();

                                return redirect(static::getUrl('edit', ['record' => $newQuiz]));
                            }),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([

                        Tables\Actions\Action::make('cant_delete')
                            ->icon('heroicon-o-trash')
                            ->label(__('ms_lang.delete'))
                            ->color('danger')
                            ->requiresConfirmation()
                            ->modalHeading(__('ms_lang.cant_delete'))
                            ->disabled()
                            ->visible(fn($record) => !($record->doesntHave('attempts') && $record->doesntHave('assigned_students'))),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([
                        Tables\Actions\Action::make('assign')
                            ->icon('heroicon-o-pencil-square')
                            ->visible(fn($record) => $record->status == Quiz::STATUS_ACTIVE && !$record->archived_at)
                            ->label(__('ms_lang.assign_to_students'))
                            ->url(fn($record) => self::getUrl('assign', ['record' => $record])),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([
                        RelationManagerAction::make('studentsAttempted')
                            ->label(__('ms_lang.attempts'))
                            ->relationManager(StudentsAttemptedRelationManager::class),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([
                        Tables\Actions\EditAction::make()
                            ->visible(fn($record) => $record->status == Quiz::STATUS_DRAFT && !$record->archived_at),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([
                        Tables\Actions\Action::make('archive')
                            ->visible(fn($record) => $record->archived_at == null)
                            ->label(__('ms_lang.archive'))
                            ->color('danger')
                            ->requiresConfirmation()
                            ->action(function ($record) {
                                $record->update([
                                    'archived_at' => now(),
                                ]);
                                Notification::make()
                                    ->title(__('ms_lang.archived_successfully'))
                                    ->success()
                                    ->send();
                            })
                            ->icon('heroicon-o-archive-box-arrow-down'),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([
                        Tables\Actions\Action::make('delete')
                            ->icon('heroicon-o-trash')
                            ->label(__('ms_lang.delete'))
                            ->color('danger')
                            ->requiresConfirmation()
                            ->action(function ($record) {
                                QuizQuestion::where('quiz_id', $record->id)->forceDelete();
                                $record->forceDelete();
                            })
                            ->visible(fn($record) => $record->doesntHave('attempts') && $record->doesntHave('assigned_students')),
                    ])
                        ->dropdown(false),





                ])
                    ->size(ActionSize::ExtraLarge)
                    ->color('gray'),

            ])
            ->actionsColumnLabel(__('ms_lang.actions'))
            ->actionsAlignment('center')
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                //     // Tables\Actions\ForceDeleteBulkAction::make(),
                //     // Tables\Actions\RestoreBulkAction::make(),
                // ]),
            ]);
    }

    
    public static function getViewFormSchema(): array
    {
        return [
            Section::make(__('ms_lang.quiz_details'))
                ->schema([
                    Grid::make(2)
                        ->schema([
                            Placeholder::make('title')
                                ->label(__('ms_lang.title'))
                                ->content(fn($record) => $record->title),

                            Placeholder::make('topic_id')
                                ->label(__('ms_lang.topic'))
                                ->content(fn($record) => $record->topic_id),

                            Placeholder::make('subject')
                                ->label(__('ms_lang.subject'))
                                ->content(fn($record) => $record->subject?->name),

                            Placeholder::make('grade_level')
                                ->label(__('ms_lang.level'))
                                ->content(fn($record) => $record->gradeLevel?->name),

                            Placeholder::make('duration')
                                ->label(__('ms_lang.duration'))
                                ->content(fn($record) => $record->duration . ' ' . __('ms_lang.minutes')),

                            Placeholder::make('max_attempts')
                                ->label(__('ms_lang.max_attempts'))
                                ->content(fn($record) => $record->max_attempts ?? __('ms_lang.unlimited')),

                            Placeholder::make('')
                                ->label(__('ms_lang.questions_count'))
                                ->content(fn($record) => $record->questions_count),

                            Placeholder::make('status')
                                ->label(__('ms_lang.status'))
                                ->content(fn($record) => match ($record->status) {
                                    Quiz::STATUS_ACTIVE => __('ms_lang.active'),
                                    Quiz::STATUS_DRAFT => __('ms_lang.draft'),
                                    Quiz::STATUS_SCHEDULED => __('ms_lang.scheduled'),
                                    default => $record->status
                                }),

                            Placeholder::make('is_shuffled')
                                ->label(__('ms_lang.shuffle_questions'))
                                ->content(fn($record) => $record->is_shuffled ? __('ms_lang.yes') : __('ms_lang.no')),

                            Placeholder::make('created_at')
                                ->label(__('ms_lang.created_at'))
                                ->content(fn($record) => $record->created_at?->format('Y-m-d H:i:s')),

                            Placeholder::make('updated_at')
                                ->label(__('ms_lang.updated_at'))
                                ->content(fn($record) => $record->updated_at?->format('Y-m-d H:i:s')),
                        ]),
                ]),

            Section::make(__('ms_lang.quiz_statistics'))
                ->schema([
                    Grid::make(3)
                        ->schema([
                            Placeholder::make('total_attempts')
                                ->label(__('ms_lang.total_attempts'))
                                ->content(fn($record) => $record->attempts_count ?? 0),

                            Placeholder::make('assigned_students')
                                ->label(__('ms_lang.assigned_students'))
                                ->content(fn($record) => $record->assigned_students_count ?? 0),

                            Placeholder::make('completed_attempts')
                                ->label(__('ms_lang.completed_attempts'))
                                ->content(fn($record) => $record->attempts->where('status', 'completed')->count()),
                        ]),
                ]),

            Section::make(__('ms_lang.questions'))
                ->schema([
                    ViewField::make('questions_table')
                        ->view('components.questions-table')
                        ->viewData([
                            'questions' => fn($record) => $record->questions,
                        ]),
                ])
                ->visible(fn($record) => $record->questions_count > 0),
        ];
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
            'index' => Pages\ListQuizzes::route('/'),
            'create' => Pages\CreateQuiz::route('/create'),
            'view' => Pages\ViewQuiz::route('/{record}'),
            'edit' => Pages\EditQuiz::route('/{record}/edit'),
            'assign' => Pages\AssignQuiz::route('/{record}/assign')
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getTitle(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.quiz');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.quizzes');
    }
}
