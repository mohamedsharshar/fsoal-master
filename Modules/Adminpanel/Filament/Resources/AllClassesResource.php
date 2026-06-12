<?php

namespace Modules\Adminpanel\Filament\Resources;

use App\Models\UserBalance;

use Modules\Adminpanel\Filament\Resources\AllClassesResource\Pages;
use Modules\Adminpanel\Filament\Resources\AllClassesResource\RelationManagers;
use App\Models\AllClasses;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Adminpanel\Exports\ClassesExport;
use Modules\Auth\Emails\ClassCancellationMail;

class AllClassesResource extends Resource
{
    protected static ?string $model = TeacherGroup::class;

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
            ->columns([
                Tables\Columns\ImageColumn::make('banner_path')
                    ->label(__('ms_lang.class_banner'))
                    ->circular()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->searchable()
                    ->sortable()
                    ->description(fn(TeacherGroup $record) => $record->subject->name ?? '')
                    ->wrap(),

                Tables\Columns\TextColumn::make('teacher.name')
                    ->label(__('ms_lang.teacher'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label(__('ms_lang.subject'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('gradeLevel.name')
                    ->label(__('ms_lang.grade_level'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('class_start_time')
                    ->label(__('ms_lang.date_time'))
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                        'primary' => 'upcoming',
                        'danger' => 'cancelled',
                        'gray' => 'completed',
                    ])
                    ->formatStateUsing(fn($state) => __("ms_lang.{$state}")),

                Tables\Columns\TextColumn::make('enrollments_count')
                    ->counts('enrollments')
                    ->label(__('ms_lang.enrolled'))
                    ->alignCenter()
                    ->formatStateUsing(function (TeacherGroup $record) {
                        return ($record->enrollments_count ?: '0') . '/' . $record->max_students;
                    }),

                Tables\Columns\IconColumn::make('is_public')
                    ->label(__('ms_lang.visibility'))
                    ->boolean()
                    ->trueIcon('heroicon-o-globe-alt')
                    ->falseIcon('heroicon-o-lock-closed')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->tooltip(
                        fn(TeacherGroup $record): string =>
                        $record->is_public ? __('ms_lang.public_class') : __('ms_lang.private_class')
                    ),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created'))
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->searchable()
                    ->preload()
                    ->options([
                        'draft' => __('ms_lang.draft'),
                        'pending' => __('ms_lang.pending_review'),
                        'published' => __('ms_lang.published'),
                        'upcoming' => __('ms_lang.upcoming'),
                        'completed' => __('ms_lang.completed'),
                        'cancelled' => __('ms_lang.cancelled'),
                    ]),

                Tables\Filters\SelectFilter::make('teacher')
                    ->label(__('ms_lang.teacher'))
                    ->relationship('teacher', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->relationship('subject', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('grade_level')
                    ->label(__('ms_lang.grade_level'))
                    ->relationship('gradeLevel', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_public')
                    ->label(__('ms_lang.visibility'))
                    ->placeholder(__('ms_lang.all_classes'))
                    ->trueLabel(__('ms_lang.public_classes'))
                    ->falseLabel(__('ms_lang.private_classes')),

                Tables\Filters\Filter::make('class_start_time')
                    ->label(__('ms_lang.date_range'))
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label(__('ms_lang.start_date')),
                        Forms\Components\DatePicker::make('end_date')
                            ->label(__('ms_lang.end_date')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['start_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('class_start_time', '>=', $date),
                            )
                            ->when(
                                $data['end_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('class_start_time', '<=', $date),
                            );
                    }),

                Tables\Filters\Filter::make('has_available_spots')
                    ->label(__('ms_lang.has_available_spots'))
                    ->toggle()
                    ->query(function (Builder $query) {
                        return $query->whereRaw('
                                teacher_groups.capacity > (
                                    SELECT COUNT(*)
                                    FROM enrollments
                                    WHERE enrollments.group_id = teacher_groups.id
                                    AND enrollments.status != "cancelled"
                                    AND enrollments.deleted_at IS NULL
                                )
                            ');
                    }),
            ])



            ->actions([
                Tables\Actions\ActionGroup::make([


                    Tables\Actions\ActionGroup::make([
                        Tables\Actions\ViewAction::make()
                            ->label(__('ms_lang.view_details')),
                    ])
                        ->dropdown(false),

                    Tables\Actions\ActionGroup::make([


                        Tables\Actions\Action::make('archive')
                            ->visible(fn($record) => $record->status == 'published')
                            ->label(__('ms_lang.archive'))
                            ->color('danger')
                            ->requiresConfirmation()
                            ->modalContent(fn($record) => view('modules.parent.filament.pages.archive', ['image' => $record->banner_path, 'name' => $record->title]))
                            ->modalHeading(fn($record) => __('ms_lang.archive_child', ['child' => "$record->title"]))
                            ->modalDescription(fn($record) => __('ms_lang.archive_child_desc'))
                            ->action(function ($record) {
                                $record->update([
                                    'status' => 'archived',
                                ]);
                                Notification::make()
                                    ->title(__('ms_lang.archived_successfully'))
                                    ->success()
                                    ->send();
                            })
                            ->icon('heroicon-o-archive-box-arrow-down'),
                    ])
                        ->dropdown(false),

                    Tables\Actions\ActionGroup::make([

                        Tables\Actions\Action::make('restore')
                            ->visible(fn($record) => $record->status == 'archived')
                            ->label(__('ms_lang.restore'))
                            ->color('success')
                            ->action(function ($record) {
                                $record->update([
                                    'status' => 'published',
                                ]);

                                Notification::make()
                                    ->title(__('ms_lang.restored_successfully'))
                                    ->success()
                                    ->send();
                            })
                            ->icon('heroicon-o-archive-box-x-mark'),

                    ])
                        ->dropdown(false),

                    Tables\Actions\ActionGroup::make([

                        Tables\Actions\Action::make('join')
                            ->label(__('ms_lang.join'))
                            ->icon('heroicon-o-arrow-right-circle')
                            ->url(fn(TeacherGroup $record) => '#')
                            ->openUrlInNewTab()
                            ->visible(
                                fn(TeacherGroup $record) =>
                                $record->status === 'published' || $record->status === 'upcoming'
                            ),

                    ])
                        ->dropdown(false),
                    Tables\Actions\ActionGroup::make([

                        Tables\Actions\Action::make('cancel')
                            ->label(__('ms_lang.cancel'))
                            ->icon('heroicon-o-x-circle')
                            ->color('danger')
                            ->requiresConfirmation()
                            ->modalHeading(__('ms_lang.cancel_class'))
                            ->modalSubheading(__('ms_lang.are_you_sure_cancel_class'))
                            ->form([
                                Forms\Components\Textarea::make('cancellation_reason')
                                    ->label(__('ms_lang.cancellation_reason'))
                                    ->placeholder(__('ms_lang.optional_cancellation_reason'))
                                    ->maxLength(500)
                                    ->rows(3),
                            ])
                            ->action(function (TeacherGroup $record, array $data) {
                                if ($record->class_start_time <= now()) {
                                    throw ValidationException::withMessages([
                                        'class_start_time' => __('ms_lang.cannot_cancel_started_class'),
                                    ]);
                                }

                                try {
                                    DB::transaction(function () use ($record, $data) {
                                        $record->update([
                                            'status' => 'cancelled',
                                            'cancellation_reason' => $data['cancellation_reason'] ?? null,
                                            'cancelled_at' => now(),
                                            'cancelled_by' => auth()->id(),
                                        ]);

                                        $enrollments = $record->enrollments()->get();

                                        if ($enrollments->count() > 0) {
                                            foreach ($enrollments as $enrollment) {
                                                static::refundToStudent($enrollment);
                                                static::sendCancellationNotification($enrollment->student, $record);
                                            }

                                            Notification::make()
                                                ->title(__('ms_lang.class_cancelled'))
                                                ->body(__('ms_lang.class_cancelled_with_refunds', ['count' => $enrollments->count()]))
                                                ->success()
                                                ->send();
                                        } else {
                                            Notification::make()
                                                ->title(__('ms_lang.class_cancelled'))
                                                ->body(__('ms_lang.class_cancelled_no_students'))
                                                ->success()
                                                ->send();
                                        }
                                    });
                                } catch (\Exception $e) {
                                    Notification::make()
                                        ->title(__('ms_lang.error_cancelling_class'))
                                        ->body($e->getMessage())
                                        ->danger()
                                        ->send();
                                }
                            })
                            ->visible(
                                fn(TeacherGroup $record) => ($record->status === 'published' || $record->status === 'upcoming') &&
                                    $record->class_start_time > now()
                            ),

                    ])
                        ->dropdown(false),
                    Tables\Actions\ActionGroup::make([

                        Tables\Actions\Action::make('change_status')
                            ->label(__('ms_lang.change_status'))
                            ->icon('heroicon-o-arrow-path')
                            ->form([
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('price_per_student')
                                            ->numeric()
                                            ->label(__('ms_lang.price'))
                                            ->required()
                                            ->minValue(0),
                                        Forms\Components\Select::make('status')
                                            ->label(__('ms_lang.new_status'))
                                            ->options([
                                                'draft' => __('ms_lang.draft'),
                                                'pending' => __("ms_lang.pending_review"),
                                                'published' => __('ms_lang.published'),
                                                'cancelled' => __('ms_lang.cancelled'),
                                            ])
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                    ]),
                                Forms\Components\Textarea::make('reason')
                                    ->label(__('ms_lang.reason_status_change'))
                                    ->maxLength(500)
                                    ->rows(3),
                                // Forms\Components\Tehbkxtarea::make('reason')
                                //     ->label(__('ms_lang.reason_status_change'))
                                //     ->maxLength(500)
                                //     ->rows(3),
                            ])
                            ->action(function (TeacherGroup $record, array $data) {
                                $oldStatus = $record->status;
                                $record->update([
                                    'status' => $data['status'],
                                    'price_per_student' => $data['price_per_student'],
                                ]);

                                Notification::make()
                                    ->title(__('ms_lang.status_updated'))
                                    ->body(__('ms_lang.status_changed_from_to', [
                                        'old' => __("ms_lang.{$oldStatus}"),
                                        'new' => __("ms_lang.{$data['status']}")
                                    ]))
                                    ->success()
                                    ->send();
                            })
                            ->visible(fn(TeacherGroup $record) => $record->status !== 'completed'),
                        // Tables\Actions\Action::make('view_feedback')
                        //     ->label(__('ms_lang.view_feedback'))
                        //     ->icon('heroicon-o-chat-bubble-left-ellipsis')
                        //     ->url(fn(TeacherGroup $record) => route('admin.classes.feedback', $record))
                        //     ->openUrlInNewTab(),
                    ])
                        ->dropdown(false),
                ])
                    ->label('More actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->size(\Filament\Support\Enums\ActionSize::Small)
                    ->color('primary')
                    ->button(),
            ])

            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label(__('ms_lang.export'))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function ($livewire) {
                        // dd($livewire);
                        $filters = $livewire->tableFilters;
                        $search = $livewire->tableSearch;
                        $query = TeacherGroup::query();
                        $records = $query->with(['teacher', 'subject', 'enrollments'])->get();

                        return Excel::download(
                            new ClassesExport($filters, $search, $records),
                            'classes-export-' . now()->format('Y-m-d') . '.xlsx'
                        );
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('exportSelected')
                        ->label(__('ms_lang.export_selected'))
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            return Excel::download(
                                new ClassesExport(null, null, $records),
                                'classes-selected-export-' . now()->format('Y-m-d') . '.xlsx'
                            );
                        }),
                    Tables\Actions\BulkAction::make('changeStatusBulk')
                        ->label(__('ms_lang.change_status'))
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label(__('ms_lang.new_status'))
                                ->options([
                                    'draft' => __('ms_lang.draft'),
                                    'published' => __('ms_lang.published'),
                                    'cancelled' => __('ms_lang.cancelled'),
                                ])
                                ->required(),
                            Forms\Components\Textarea::make('reason')
                                ->label(__('ms_lang.reason_status_change'))
                                ->maxLength(500)
                                ->rows(3),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record->status !== 'completed') {
                                    $record->update(['status' => $data['status']]);
                                    $count++;
                                }
                            }

                            Notification::make()
                                ->title(__('ms_lang.status_updated'))
                                ->body(__('ms_lang.classes_status_changed', [
                                    'count' => $count,
                                    'status' => __("ms_lang.{$data['status']}")
                                ]))
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn(TeacherGroup $record) => match ($record->status) {
                'cancelled', 'completed' => 'opacity-60 bg-gray-50',
                default => '',
            });
    }

    private static function refundToStudent($enrollment)
    {
        $userBalance = UserBalance::where('user_id', $enrollment->student_id)->first();
        if ($userBalance) {
            $userBalance->balance_minutes += $enrollment->teacherGroup->duration_minutes;
            $userBalance->save();
        } else {
            UserBalance::create([
                'user_id' => $enrollment->student_id,
                'balance_minutes' => $enrollment->teacherGroup->duration_minutes,
            ]);
        }

        Transaction::create([
            'user_id' => $enrollment->student_id,
            'amount' => $enrollment?->teacherGroup?->price_per_student,
            'type' => 4,
            'lesson_id' => $enrollment?->group_id,
            'description' => __('ms_lang.refund_cancelled_class') . ': ' . $enrollment?->teacherGroup?->title,
            'status' => 1,
        ]);

        $enrollment->update(['status' => 'cancelled']);
    }

    private static function sendCancellationNotification($student, $class)
    {
        Mail::to($student->email)->send(new ClassCancellationMail($class, $student));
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
            'index' => Pages\ListAllClasses::route('/'),
            'view' => Pages\ViewAllClasses::route('/{record}'),
            // 'create' => Pages\CreateAllClasses::route('/create'),
            // 'edit' => Pages\EditAllClasses::route('/{record}/edit'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['subject', 'gradeLevel', 'teacher'])
            ->withCount('enrollments');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Subjects Management');
    }

    public static function getBreadCrumb(): string
    {
        return __('ms_lang.classes_Management');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.classes');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.classes');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.classes');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.classes');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.classes_Management');
    }
}
