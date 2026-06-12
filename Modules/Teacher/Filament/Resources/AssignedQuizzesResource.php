<?php

namespace Modules\Teacher\Filament\Resources;

use Modules\Teacher\Filament\Resources\AssignedQuizzesResource\Pages;
use Modules\Teacher\Filament\Resources\AssignedQuizzesResource\RelationManagers;
use App\Models\AssignedQuizzes;
use App\Models\Quiz;
use App\Models\UserCurriculumSubject;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class AssignedQuizzesResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Quiz::query()->where('teacher_id', Auth::id())
                    ->has('assigned_students')
                    ->with([
                        'assigned_students',
                        'assigned_classes'
                    ])
            )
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
                TextColumn::make('assigned_to')
                    ->label(__('ms_lang.assigned_to'))
                    ->alignment(Alignment::Center)
                    ->default(fn() => __('ms_lang.Unknown'))
                    ->state(function ($record) {
                        return match ($record->assigned_students->first()->pivot->type) {
                            'student' => $record->assigned_students->first()?->name,
                            default => $record->assigned_classes->first()?->title,
                        };
                    }),
                TextColumn::make('assign_time')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.assign_time'))
                    ->state(fn($record) => parseDate($record->assigned_students->first()->pivot->created_at)->translatedFormat('d M, Y'))
            ])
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
                    ->relationship('gradeLevel', 'name'), //
            ])
            ->actions([
                // ActionGroup::make([
                ActionGroup::make([
                    Tables\Actions\Action::make('assign')
                        ->icon('heroicon-o-pencil-square')
                        ->visible(fn($record) => $record->status == Quiz::STATUS_ACTIVE && !$record->archived_at)
                        ->label(__('ms_lang.edit_assign'))
                        ->url(fn($record) => QuizResource::getUrl('assign', ['record' => $record])),
                ])
                //         ->dropdown(false),
                // ])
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
            'index' => Pages\ListAssignedQuizzes::route('/'),
            'create' => Pages\CreateAssignedQuizzes::route('/create'),
            'edit' => Pages\EditAssignedQuizzes::route('/{record}/edit'),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.assigned_quizzes_management');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.assigned_quizzes_management');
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
        return __('ms_lang.assigned_quizzes_management');
    }
}
