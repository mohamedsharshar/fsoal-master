<?php

namespace Modules\Teacher\Filament\Resources;

use Modules\Teacher\Filament\Resources\EnrollmentResource\Pages;
use Modules\Teacher\Filament\Resources\EnrollmentResource\RelationManagers;
use App\Models\Enrollment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class EnrollmentResource extends Resource
{
    protected static ?string $model = Enrollment::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';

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
            ->query(Enrollment::query()->whereHas('teacherGroup', fn($q) => $q->where('teacher_id', Auth::id())))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('student.name')
                    ->label(__('ms_lang.student_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teacherGroup.price_per_student')
                    ->label(__('ms_lang.price_per_student'))
                    ->formatStateUsing(function ($record) {
                        if ($record->sub_type == 'pay') {
                            return $record->teacherGroup->price_per_student . ' (' . __('ms_lang.by_card') . ')';
                        } else {
                            return $record->teacherGroup->duration_minutes . ' (' . __('ms_lang.by_plan') . ')';
                        }
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teacherGroup.title')
                    ->label(__('ms_lang.Lesson Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('ms_lang.status'))
                    // ->searchable()
                    ->sortable()
                    ->getStateUsing(fn($record) => __("ms_lang.$record->status")),
                TextColumn::make('joined_at')
                    ->label(__('ms_lang.joined_at'))
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('teacher_id', Auth::id());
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
            'index' => Pages\ListEnrollments::route('/'),
            // 'create' => Pages\CreateEnrollment::route('/create'),
            // 'edit' => Pages\EditEnrollment::route('/{record}/edit'),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.enrollments');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.enrollments');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.enrollment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.enrollments');
    }
    public static function getNavigationLabel(): string
    {
        return __('ms_lang.enrollments');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.classes_management');
    }
}
