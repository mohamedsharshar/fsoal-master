<?php

namespace Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WaitlistsRelationManager extends RelationManager
{
    protected static string $relationship = 'waitlists';

    protected static ?string $recordTitleAttribute = 'student.name';
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('ms_lang.waitlists');
    }

    public static function getPluralTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('ms_lang.waitlists');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.waitlist');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.waitlists');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('student_id')
                    ->label(__('ms_lang.student'))
                    ->relationship('student', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->getSearchResultsUsing(fn (string $search) =>
                        \App\Models\User::where('name', 'like', "%{$search}%")
                            ->where('role', 'student')
                            ->limit(50)
                            ->pluck('name', 'id')
                    )
                    ->getOptionLabelUsing(fn ($value) => \App\Models\User::find($value)?->name),

                Forms\Components\DateTimePicker::make('joined_at')
                    ->label(__('ms_lang.joined_at'))
                    ->default(now()),

                Forms\Components\DateTimePicker::make('expires_at')
                    ->label(__('ms_lang.expires_at'))
                    ->helperText(__('ms_lang.waitlist_expiry_helper')),
            ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('position')
                    ->label(__('ms_lang.position'))
                    ->getStateUsing(function ($record, $rowLoop) {
                        return $rowLoop->iteration;
                    }),

                Tables\Columns\TextColumn::make('student.name')
                    ->label(__('ms_lang.student'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.email')
                    ->label(__('ms_lang.email'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('joined_at')
                    ->label(__('ms_lang.joined_at'))
                    ->dateTime()
                    ->sortable(),


                Tables\Columns\TextColumn::make('expires_at')
                    ->label(__('ms_lang.expires_at'))
                    ->dateTime()
                    ->sortable()
                    ->color(fn($record) => $record->expires_at && $record->expires_at->isPast() ? 'danger' : 'success'),

                Tables\Columns\IconColumn::make('is_expired')
                    ->label(__('ms_lang.expired'))
                    ->boolean()
                    ->getStateUsing(fn($record) => $record->expires_at && $record->expires_at->isPast()),
            ])
            ->filters([

                Tables\Filters\Filter::make('expired')
                    ->label(__('ms_lang.expired'))
                    ->query(fn(Builder $query) => $query->where('expires_at', '<', now())),

                Tables\Filters\Filter::make('active')
                    ->label(__('ms_lang.active'))
                    ->query(fn(Builder $query) => $query->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>=', now());
                    })),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label(__('ms_lang.add_to_waitlist'))
                    ->modalHeading(__('ms_lang.add_student_to_waitlist'))
                    ->visible(fn() => $this->getOwnerRecord()->waitlist_enabled),
            ])
            ->actions([
                Tables\Actions\Action::make('promote')
                    ->label(__('ms_lang.promote_to_enrollment'))
                    ->icon('heroicon-o-arrow-up')
                    ->action(function ($record) {
                        $enrollment = $this->getOwnerRecord()->enrollments()->create([
                            'student_id' => $record->student_id,
                            'status' => 'confirmed',
                            'joined_at' => now(),
                            'confirmed_at' => now(),
                        ]);

                        $record->delete();
                    })
                    ->visible(fn() => $this->getOwnerRecord()->hasAvailableSpots()),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([

                    Tables\Actions\BulkAction::make('promoteSelected')
                        ->label(__('ms_lang.promote_selected'))
                        ->icon('heroicon-o-arrow-up')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $this->getOwnerRecord()->enrollments()->create([
                                    'student_id' => $record->student_id,
                                    'status' => 'confirmed',
                                    'joined_at' => now(),
                                    'confirmed_at' => now(),
                                ]);
                                $record->delete();
                            });
                        })
                        ->visible(fn() => $this->getOwnerRecord()->hasAvailableSpots()),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading(__('ms_lang.waitlist_empty'))
            ->emptyStateDescription(__('ms_lang.students_will_be_added_here_when_class_is_full'));
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $ownerRecord->teacher_id === auth()->id();
    }
}
