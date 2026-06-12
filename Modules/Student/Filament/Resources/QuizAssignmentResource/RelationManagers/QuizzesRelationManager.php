<?php

namespace Modules\Student\Filament\Resources\QuizAssignmentResource\RelationManagers;

use App\Models\QuizAttempt;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class QuizzesRelationManager extends RelationManager
{
    protected static string $relationship = 'quizzes';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->query(QuizAttempt::query()
                                        ->where('quiz_id', $this->getOwnerRecord()->quiz_id)
                                        ->where('student_id', Auth::id())
                                        ->with(['quiz']),
                                    )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.attempt_date'))
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('score')
                    ->label(__('ms_lang.score'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('success_questions')
                    ->label(__('ms_lang.correct_answers'))
                    ->state(function($record) {
                        $record->answers->where('marks_obtained', '>', 0)->count();
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('wrong_questions')
                    ->label(__('ms_lang.wrong_answers'))
                    ->state(function($record) {
                        $record->answers->where('marks_obtained', '<=', 0)->count();
                    })
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
