<?php

namespace Modules\Communication\Filament\Resources;

use Modules\Communication\Filament\Resources\FeedbackResource\Pages;
use Modules\Admin\Filament\Resources\FeedbackResource\RelationManagers;
use App\Models\Feedback;
use App\Models\Lesson;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FeedbackResource extends Resource
{
    protected static ?string $model = Feedback::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getLabel(): string
    {
        return __('ms_lang.Feedbacks');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Feedbacks');
    }
    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.Feedbacks');
    }



    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()

            ->with('user', 'teacher')
            ->where('lesson_id', request('record'));
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('teacher_id')
                    ->numeric()
                    ->default(null),
                Forms\Components\TextInput::make('lesson_id')
                    ->required()
                    ->numeric(),
                Forms\Components\Textarea::make('comment')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('rating')
                    ->numeric()
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label(__('ms_lang.User Name'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('teacher.name')->label(__('ms_lang.Teacher Name'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rating')->label(__('ms_lang.Rating'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label(__('ms_lang.Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')->label(__('ms_lang.Updated At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListFeedback::route('/'),
            'create' => Pages\CreateFeedback::route('/create'),
            'edit' => Pages\EditFeedback::route('/{record}/edit'),
        ];
    }
}
