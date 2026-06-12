<?php

namespace Modules\Student\Filament\Resources;

use App\Models\Quiz;
use Modules\Student\Filament\Resources\QuizAssignmentResource\Pages;
use Modules\Student\Filament\Resources\QuizAssignmentResource\RelationManagers;
use App\Models\QuizAssignment;
use App\Models\QuizAttempt;
use App\Models\TeacherGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class QuizAssignmentResource extends Resource
{
    protected static ?string $model = QuizAssignment::class;

    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-my_classesstack';
    protected static ?string $slug = 'quizzes';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(function() {

                // TeacherGroup::with(['lessonPlan'])
                //     ->whereHas('enrollments', fn($q) => $q->where('student_id', Auth::id()))
                //                 ->;

                return Quiz::query()->whereHas('assignments', fn($q) => $q->where('student_id', Auth::id()))
                                ->with([
                                    'attempts' => fn($q) => $q->latest()->where('student_id', Auth::id()),
                                    'auth_current_assignment',
                                    'assignments'
                                ])
                                
                                ->withCount('questions');
            })
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.quiz_name'))
                    ->searchable()
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold)
                    ->sortable(),
                TextColumn::make('ratio')
                    ->label(__('ms_lang.ratio'))
                    ->sortable()
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold)
                    ->state(function($record) {
                        if(!$record->attempts->first()) {
                            return __('ms_lang.not_taken_yet');
                        }
                        if(!$record->total_mark){
                            return ($record->attempts->first()->score / $record->questions->count()) * 100;
                        }
                        $ratio = ($record->attempts->first()->score / $record->total_marks) * 100;
                        return "$ratio%";
                    }),
                TextColumn::make('questions_count')
                    ->label(__('ms_lang.questions_count'))
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold),
                TextColumn::make('duration')
                    ->label(__('ms_lang.duration'))
                    ->formatStateUsing(fn($state) => "$state " . __('ms_lang.minute'))
                    ->alignment(Alignment::Center)
                    ->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('attempt_status')
                    ->label(__('ms_lang.status'))
                    ->state(fn($record) => match ($record->attempts->first()?->status) {
                        QuizAttempt::STATUS_SUCCEEDED => __('ms_lang.passed'),
                        QuizAttempt::STATUS_FAILED => __('ms_lang.failed'),
                        QuizAttempt::STATUS_SUBMITTED => __('ms_lang.submitted'),
                        QuizAttempt::STATUS_IN_PROGRESS => __('ms_lang.in_progress'),
                        default => __('ms_lang.not_taken_yet'),
                    })
                    ->color(fn($record) => match ($record->attempts->first()?->status) {
                        QuizAttempt::STATUS_SUBMITTED => 'gray',
                        QuizAttempt::STATUS_SUCCEEDED => 'success',
                        QuizAttempt::STATUS_FAILED => 'danger',
                        QuizAttempt::STATUS_IN_PROGRESS => 'primary',
                        default => 'warning',
                    })
                    ->badge()
                    // ->sortable()
                    ->alignment(Alignment::Center)
                    ->grow(false),
            ])
            ->filters([
                
            ])
            ->actions([
                Tables\Actions\Action::make('take_exam')
                    ->tooltip(__('ms_lang.take_exam'))
                    ->hiddenLabel()
                    ->size('4xl')
                    ->color('primary')
                    ->action(function ($record) {
                        return redirect(self::getUrl('take-exam', ['record' => $record->auth_current_assignment->first()->id]));
                    })
                    ->icon('heroicon-o-pencil-square')
                    ->visible(
                        function ($record) {

                            $condition = 1;
                            $assignment = $record->assignments->where('student_id', Auth::id())->first();
                            if($assignment->attempts) {
                                $condition &= $assignment->attempts_taken < $assignment->attempts;
                            }
                            if($assignment->start_time) {
                                $condition &= now()->greaterThanOrEqualTo(parseDate($assignment->start_time));
                            }
                            if($assignment->end_time) {
                                $condition &= now()->lessThanOrEqualTo(parseDate($assignment->end_time));
                            }
                            return $condition;
                        }
                    ),


                Tables\Actions\Action::make('review_exam')
                    ->hiddenLabel()
                    ->color('black')
                    ->size('4xl')
                    ->tooltip(__('ms_lang.review_exam'))
                    ->icon('heroicon-o-eye')
                    ->action(function ($record) {
                        return redirect(self::getUrl('review-exam', ['record' => $record->auth_current_assignment->first()->id]));
                    })
                    ->visible(fn($record) => $record->attempts_taken < $record->attempts && !$record->review_allowed),

                // Tables\Actions\Action::make('taken')
                //     ->label(__('ms_lang.no_more_attempts'))
                //     ->disabled()
                //     ->visible(fn($record) => $record->attempts_taken >= $record->attempts)
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListQuizAssignments::route('/'),
            'take-exam' => Pages\QuizTake::route('/take-exam/{record}'),
            'review-exam' => Pages\QuizPreview::route('/review-exam/{record}'),
            // 'view' => Pages\ViewQuizAssignment::route('/{record}'),
            // 'edit' => Pages\EditQuizAssignment::route('/{record}/edit'),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.question_bank');
    }
}
