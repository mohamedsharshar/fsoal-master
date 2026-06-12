<?php

namespace Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    protected static ?string $recordTitleAttribute = 'student.name';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('ms_lang.enrollments');
    }

    public static function getPluralTitle(Model $ownerRecord, string $pageClass): string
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

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('student_id')
                    ->label(__('ms_lang.student'))
                    ->relationship('student', 'name', fn($query) => $query->where('type', 'student'))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->getSearchResultsUsing(
                        fn(string $search) =>
                        \App\Models\User::where('name', 'like', "%{$search}%")
                            ->where('type', 'student')
                            ->limit(50)
                            ->pluck('name', 'id')
                    )
                    ->getOptionLabelUsing(fn($value) => \App\Models\User::find($value)?->name),


                // Forms\Components\Select::make('status')
                //     ->label(__('ms_lang.status'))
                //     ->options([
                //         'pending' => __('ms_lang.pending'),
                //         'confirmed' => __('ms_lang.confirmed'),
                //         'cancelled' => __('ms_lang.cancelled'),
                //         // 'waitlisted' => __('ms_lang.waitlisted'),
                //     ])
                //     ->required()
                //     ->default('pending'),

                Forms\Components\DateTimePicker::make('joined_at')
                    ->label(__('ms_lang.joined_at')),

                // Forms\Components\DateTimePicker::make('confirmed_at')
                //     ->label(__('ms_lang.confirmed_at')),

                Forms\Components\Textarea::make('notes')
                    ->label(__('ms_lang.notes'))
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.name')
                    ->label(__('ms_lang.student'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.email')
                    ->label(__('ms_lang.email'))
                    ->searchable(),

                // Tables\Columns\BadgeColumn::make('status')
                //     ->label(__('ms_lang.status'))
                //     ->colors([
                //         'warning' => 'pending',
                //         'success' => 'confirmed',
                //         'danger' => 'cancelled',
                //         'secondary' => 'waitlisted',
                //     ]),

                Tables\Columns\TextColumn::make('joined_at')
                    ->label(__('ms_lang.joined_at'))
                    ->dateTime()
                    ->sortable(),


                Tables\Columns\TextColumn::make('joined_at')
                    ->label(__('ms_lang.joined_at'))
                    ->dateTime()
                    ->sortable(),

                // Tables\Columns\TextColumn::make('confirmed_at')
                //     ->label(__('ms_lang.confirmed_at'))
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.enrolled_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                // Tables\Filters\SelectFilter::make('status')
                //     ->options([
                //         'pending' => __('ms_lang.pending'),
                //         'confirmed' => __('ms_lang.confirmed'),
                //         'cancelled' => __('ms_lang.cancelled'),
                //         'waitlisted' => __('ms_lang.waitlisted'),
                //     ]),

                // Tables\Filters\Filter::make('confirmed_enrollments')
                //     ->label(__('ms_lang.confirmed_enrollments'))
                //     ->query(fn(Builder $query) => $query->where('status', 'confirmed')),

                // Tables\Filters\Filter::make('waitlisted_enrollments')
                //     ->label(__('ms_lang.waitlisted_enrollments'))
                //     ->query(fn(Builder $query) => $query->where('status', 'waitlisted')),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label(__('ms_lang.add_student'))
                    ->modalHeading(__('ms_lang.enroll_student'))
                // ->visible(fn() => $this->getOwnerRecord()->canAddManualEnrollment()),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn($record) => $record->status !== 'cancelled'),

                // Tables\Actions\Action::make('confirm')
                //     ->label(__('ms_lang.confirm'))
                //     ->icon('heroicon-o-check-circle')
                //     ->action(function ($record) {
                //         $record->update([
                //             'status' => 'confirmed',
                //             'confirmed_at' => now(),
                //         ]);
                //     })
                //     ->visible(fn($record) => $record->status === 'pending' || $record->status === 'waitlisted'),

                // Tables\Actions\Action::make('cancel')
                //     ->label(__('ms_lang.cancel'))
                //     ->icon('heroicon-o-x-circle')
                //     ->color('danger')
                //     ->action(function ($record) {
                //         $record->update(['status' => 'cancelled']);
                //     })
                //     ->visible(fn($record) => $record->status !== 'cancelled'),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\BulkAction::make('confirmSelected')
                    //     ->label(__('ms_lang.confirm_selected'))
                    //     ->icon('heroicon-o-check-circle')
                    //     ->action(function ($records) {
                    //         $records->each(function ($record) {
                    //             $record->update([
                    //                 'status' => 'confirmed',
                    //                 'confirmed_at' => now(),
                    //             ]);
                    //         });
                    //     }),

                    // Tables\Actions\BulkAction::make('cancelSelected')
                    //     ->label(__('ms_lang.cancel_selected'))
                    //     ->icon('heroicon-o-x-circle')
                    //     ->color('danger')
                    //     ->action(function ($records) {
                    //         $records->each(function ($record) {
                    //             $record->update(['status' => 'cancelled']);
                    //         });
                    //     }),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading(__('ms_lang.no_enrollments_yet'))
            ->emptyStateDescription(__('ms_lang.students_will_appear_here_when_they_enroll'));
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $ownerRecord->teacher_id === auth()->id();
    }
}
