<?php

namespace Modules\Parent\Filament\Resources;

use Filament\Tables\Columns\ImageColumn;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Parent\Filament\Resources\ChildrenPrivateClassResource\Pages;
use Modules\Parent\Filament\Resources\ChildrenPrivateClassResource\RelationManagers;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserBalance;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn\TextColumnSize;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ChildrenPrivateClassResource extends Resource
{
    protected static ?string $model = Enrollment::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        $childrenIds = User::where('parent_id', Auth::id())->pluck('id')->toArray();
        return $table
            ->query(Enrollment::query()
                ->whereIn('student_id', $childrenIds)
                ->whereHas(
                    'teacherGroup',
                    fn($q) => $q
                        ->where('type', 'private')
                )
                ->with([
                    'teacherGroup',
                    'teacherGroup.subject',
                    'teacherGroup.teacher',
                    'student',
                    'student.stages',
                ]))
            ->columns([
                Split::make([
                    Split::make([
                        Stack::make([
                            Split::make([
                                ImageColumn::make('student_image')
                                    ->circular()
                                    ->grow(false)
                                    ->state(fn($record) => img_chk_exist($record->student->img)),
                                Stack::make([
                                    TextColumn::make('student.name')
                                        ->extraAttributes([
                                            'style' => 'text-wrap-mode: nowrap;',
                                        ]),
                                    TextColumn::make('student_level')
                                        ->state(fn($record) => $record->student->stages->last()?->name ?: null)
                                ])
                            ]),
                            Split::make([

                                Tables\Columns\TextColumn::make('start_time')
                                    ->grow(false)
                                    ->label('')
                                    ->size('md')
                                    ->weight(FontWeight::Bold)
                                    ->state(fn($record) =>
                                    parseDate($record->teacherGroup->class_start_time)?->format('H:i') .
                                        ' - ' .
                                        parseDate($record->teacherGroup->class_start_time)?->addMinutes($record->teacherGroup->duration_minutes)->format('H:i')),

                                Tables\Columns\TextColumn::make('start_date')
                                    ->grow(false)
                                    ->label('')
                                    ->state(fn($record) => parseDate($record->teacherGroup->class_start_time)?->translatedFormat('d , F Y')),
                            ]),
                        ])
                            ->space(1)
                            ->grow(false)
                            ->extraAttributes(['class' => 'p-3']),
                        // ]),

                        // Split::make([
                        Tables\Columns\Layout\Stack::make([
                            Tables\Columns\TextColumn::make('teacherGroup.title')
                                ->label(__('ms_lang.title'))
                                ->searchable()
                                ->sortable()
                                ->weight(FontWeight::Bold)
                                ->wrap(),
                            Split::make([
                                Tables\Columns\TextColumn::make('teacherGroup.subject.name')
                                    ->label(__('ms_lang.subject'))
                                    ->badge()
                                    ->size('lg')
                                    ->color('primary'),
                                Tables\Columns\TextColumn::make('teacherGroup.status')
                                    ->grow(false)
                                    ->badge()
                                    ->label(__('ms_lang.status'))
                                    ->color(fn($state) => match ($state) {
                                        'draft' => 'gray',
                                        'cancelled' => 'dnager',
                                        'completed' => 'success',
                                        default => 'success'
                                    })
                                    ->formatStateUsing(fn($state) => __("ms_lang.{$state}")),
                            ])
                                ->grow(false),
                        ])
                            ->space(2)
                            ->extraAttributes(['class' => 'p-3']),
                    ]),


                    // Split::make([
                    Stack::make([
                        Split::make([
                            ImageColumn::make('teacher_image')
                                ->size(50)
                                // ->grow(false)
                                ->extraAttributes(['class' => 'rounded-md float-left block'])
                                ->state(fn($record) => img_chk_exist($record->teacherGroup->teacher->img)),

                            Stack::make([
                                TextColumn::make('teacherGroup.teacher.name')
                                    ->size('md')
                                    ->extraAttributes(['style' => 'white-space: nowrap;'])
                                    ->weight(FontWeight::SemiBold),

                                TextColumn::make('teacherGroup.teacher.country.name')
                                    ->extraAttributes(['style' => 'white-space: nowrap;'])
                                    ->size('md')
                                    ->weight(FontWeight::SemiBold),
                            ]),
                        ])
                            ->extraAttributes([
                                'class' => 'px-0'
                            ]),
                    ])

                    // ])
                    //     ->grow(false)
                    // //////////////////////////////////////////////////////////////////////

                    // Tables\Columns\TextColumn::make('moderator_link')
                    //     ->label('Moderator Link')
                    //     ->url(fn ($record) => $record->moderator_link . '/' . (Auth::id() ?? 'guest'))
                    //     ->openUrlInNewTab()
                    //     ->limit(30), // optional: truncate long URLs

                    // use Illuminate\Support\Facades\Auth;
                    // use Carbon\Carbon;


                    // /////////////////////////////////////////////////////////////////
                ]),
                // TextColumn::make('teacherGroup.title')
                //     ->label(__('ms_lang.Lesson Name'))
                //     ->searchable()
                //     ->sortable(),
                // TextColumn::make('teacherGroup.subject.name')
                //     ->label(__('ms_lang.Lesson Name'))
                //     ->searchable()
                //     ->sortable(),
                // TextColumn::make('teacherGroup.teacher.name')
                //     ->label(__('ms_lang.Teacher Name'))
                //     ->searchable()
                //     ->sortable(),
                // ImageColumn::make('teacherGroup.teacher.img')
                //     ->label(__('ms_lang.image'))
                //     ->searchable()
                //     ->sortable(),
                // TextColumn::make('teacherGroup.class_start_time')
                //     ->label(__('ms_lang.start_time'))
                //     ->dateTime(),
                // TextColumn::make('teacherGroup.duration_minutes')
                //     ->label(__('ms_lang.duration_minutes'))
                //     ->numeric(),
                // TextColumn::make('student.name')
                //     ->label(__('ms_lang.Student Name'))
                //     ->searchable()
                //     ->sortable(),
                // TextColumn::make('status')
                //     ->label(__('ms_lang.status'))
                //     ->formatStateUsing(fn($state) => match ($state) {
                //         'upcoming' => __('ms_lang.upcoming'),
                //         'in_progress' => __('ms_lang.in_progress'),
                //         'completed' => __('ms_lang.completed'),
                //         'cancelled' => __('ms_lang.cancelled'),
                //         default => __('ms_lang.upcoming'),
                //     })
                //     ->badge()
                //     ->colors([
                //         'upcoming' => 'success',
                //         'cancelled' => 'danger',
                //     ])
            ])
            ->filters([
                SelectFilter::make('children')
                    ->label(__('ms_lang.children'))
                    ->query(fn($query, $state) => $state['value'] ? $query->where('student_id', $state) : $query)
                    ->options(User::whereIn('id', $childrenIds)->pluck('name', 'id'))
                    ->columnSpan(2),
                SelectFilter::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->query(fn($query, $state) => $state['value'] ? $query->whereHas('teacherGroup', fn($q) => $q->whereIn('subject_id', $state)) : $query)
                    ->options(fn() => Subject::pluck('name', 'id')->toArray()),
                Filter::make('class_start_time')
                    ->form([
                        DatePicker::make('date')
                            ->label(__('ms_lang.date')),
                    ])
                    ->query(fn($query, $data) => $data['date'] ? $query->whereHas('teacherGroup', fn($q) => $q->whereDate('class_start_time', $data['date'])) : $query)
                    ->label(__('ms_lang.subject')),
                SelectFilter::make('teacher')
                    ->label(__('ms_lang.teacher'))
                    ->modifyQueryUsing(fn($query, $state) =>  $state['value'] ? $query->whereHas('teacherGroup', fn($q) => $q->where('teacher_id', $state)) : $query)
                    ->options(fn() => User::where('type', 'teacher')->pluck('name', 'id')->toArray())
                    ->selectablePlaceholder(true),
            ], layout: FiltersLayout::AboveContent)
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\ViewAction::make(),
                // Tables\Actions\Action::make('plan')
                //     ->label(__('ms_lang.lesson_plan'))
                //     ->icon('heroicon-o-document-text')
                //     ->visible(fn($record) => $record->teacherGroup->lessonPlan)
                //     ->url(fn($record) => asset("storage/" . $record->teacherGourp?->lessonPlan->file_path)),
                ActionGroup::make([
                    Tables\Actions\Action::make('cancel')
                        ->extraAttributes([
                            'class' => 'action_group'
                        ])
                        ->visible(fn($record) => $record->status == 'confirmed' && $record->teacherGroup->status == 'published')
                        ->label(__('ms_lang.cancel'))
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading(__('ms_lang.cancel_class'))
                        ->modalSubheading(__('ms_lang.are_you_sure_cancel_class'))
                        ->modalDescription(fn($record) => now()->diffInHours(parseDate($record->teacherGroup->class_start_time)) >= 12 ? __('ms_lang.are_you_sure_cancel_class') : __('ms_lang.no_refund_cancelation'))
                        // ->modalDescription(fn($record) => dd(parseDate($record->teacherGroup->class_start_time)->diffInHours(now())))
                        ->form([
                            Forms\Components\Select::make('cancellation_selection')
                                ->label(__('ms_lang.cancellation_reason'))
                                ->required()
                                ->live()
                                ->options([
                                    'sched_conf' => __('ms_lang.sched_conf'),
                                    'not_interested' => __('ms_lang.not_interested'),
                                    'found_another_class' => __('ms_lang.found_another_class'),
                                    'tech_issue' => __('ms_lang.tech_issue'),
                                    'personal_emergency' => __('ms_lang.personal_emergency'),
                                    'other' => __('ms_lang.other')
                                ]),
                            Forms\Components\Textarea::make('cancellation_reason')
                                ->label(__('ms_lang.cancellation_reason'))
                                ->placeholder(__('ms_lang.optional_cancellation_reason'))
                                ->maxLength(500)
                                ->minLength(10)
                                ->visible(fn(Get $get) => $get('cancellation_selection') == 'other')
                                ->rows(3),
                        ])
                        ->action(function (Enrollment $record, array $data) {
                            if ($record->student->parent_id !== auth()->id()) {
                                Notification::make()
                                    ->title(__('ms_lang.unauthorized_action'))
                                    ->body(__('ms_lang.only_assigned_teacher_can_cancel'))
                                    ->danger()
                                    ->send();
                                return;
                            }
                            if ($record->teacherGroup->class_start_time <= now()) {
                                Notification::make()
                                    ->title(__('ms_lang.cannot_cancel_class'))
                                    ->body(__('ms_lang.class_already_started_cannot_cancel'))
                                    ->danger()
                                    ->send();
                                return;
                            }
                            try {
                                DB::transaction(function () use ($record, $data) {
                                    $record->update([
                                        'status' => 'cancelled',
                                        'cancellation_reason' => $data['cancellation_reason'] ?? $data['cancellation_selection'],
                                        'cancelled_at' => now(),
                                        'cancelled_by' => auth()->id(),
                                    ]);

                                    $enrollments = $record;
                                    if ($enrollments->count() > 0) {
                                        static::refundToStudent($enrollments);

                                        static::sendCancellationNotification($enrollments->student, $record->teacherGroup);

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
                ])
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
            'index' => Pages\ListChildrenPrivateClasses::route('/'),
            'view' => Pages\InfolistPrivateClass::route('/{record}')
            // 'create' => Pages\CreateChildrenEnrollment::route('/create'),
            // 'edit' => Pages\EditChildrenEnrollment::route('/{record}/edit'),
        ];
    }

    private static function refundToStudent($enrollment)
    {
        if (now()->diffInHours(parseDate($enrollment->teacherGroup->class_start_time)) >= 12) {
            return;
        }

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
            'description' => 'استرجاع مبلغ حصة ملغاة: ' . $enrollment?->teacherGroup?->title,
            'status' => 1,
        ]);

        $enrollment->update(['status' => 'cancelled']);
    }

    private static function sendCancellationNotification($student, $class)
    {
        Mail::to($student->email)->send(new ClassCancellationMail($class, $student));
    }

    public static function getTitle(): string
    {
        return __('ms_lang.private_sessions');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.private_sessions');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.private_sessions');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.private_sessions');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.classes_management');
    }
}
