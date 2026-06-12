<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\Feedback;
use App\Models\LessonPlan;
use App\Models\Quiz;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\TeacherGroup;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\Pages;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers;
use App\Models\TeacherGroups;
use App\Models\Transaction;
use App\Models\UserBalance;
use App\Models\UserCurriculumSubject;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextColumn\TextColumnSize;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers\EnrollmentsRelationManager;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\RelationManagers\WaitlistsRelationManager;
use Filament\Forms\Components\Section;
use Filament\Navigation\NavigationItem;
use Filament\Tables\Columns\IconColumn;

class TeacherGroupsResource extends Resource
{
    protected static ?string $model = TeacherGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static bool $shouldRegisterNavigation = false;
    public static ?string $slug = 'classes';

    public static function table(Table $table): Table
    {


        return $table
            ->defaultSort('created_at', 'desc')
            ->contentGrid([
                'md' => 1,
                
                'xl' => 1,
            ])
            ->columns([
                Split::make([
                    Split::make([
                        Stack::make([
                            Tables\Columns\TextColumn::make('start_date')
                                ->grow(false)
                                ->label('')
                                ->state(fn($record) => parseDate($record->class_start_time)?->translatedFormat('d , F Y')),

                            Tables\Columns\TextColumn::make('start_time')
                                ->grow(false)
                                ->label('')
                                ->size('md')
                                ->weight(FontWeight::Bold)
                                ->state(fn($record) =>
                                parseDate($record->class_start_time)?->format('H:i') .
                                    ' - ' .
                                    parseDate($record->class_start_time)?->addMinutes($record->duration_minutes)->format('H:i')),
                        ])
                            ->space(1)
                            ->grow(false)
                            ->extraAttributes(['class' => 'p-3']),
                        // ]),

                        // Split::make([
                        Tables\Columns\Layout\Stack::make([
                            Tables\Columns\TextColumn::make('title')
                                ->label(__('ms_lang.title'))
                                ->searchable()
                                ->sortable()
                                ->weight(FontWeight::Bold)
                                ->wrap(),
                            Split::make([
                                Tables\Columns\TextColumn::make('subject.name')
                                    ->label(__('ms_lang.subject'))
                                    ->badge()
                                    ->size('lg')
                                    ->color('primary'),
                                Tables\Columns\TextColumn::make('status')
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

                            Split::make([
                                Tables\Columns\TextColumn::make('lesson_plan')
                                    ->icon('heroicon-o-clipboard-document-list')
                                    ->grow(false)
                                    // ->state(fn($record) => $record->lessonPlan->count() . ' ' . __('ms_lang.lesson_plan')),
                                   ->state(fn($record) => ($record->lessonPlan ? $record->lessonPlan->count() : 0) . ' ' . __('ms_lang.lesson_plan')),

                                Tables\Columns\TextColumn::make('quizzes')
                                    ->icon('heroicon-o-clipboard-document-list')
                                    ->grow(false)
                                    ->state(function ($record) {
                                        $quizzesCount = Quiz::where('subject_id', $record->subject_id)->count();
                                        return $quizzesCount . ' ' . __('ms_lang.quizzes');
                                    })

                            ])
                        ])
                            ->space(2)
                            ->extraAttributes(['class' => 'p-3']),
                    ]),


                    // Split::make([
                    Stack::make([
                        Split::make([
                            ImageColumn::make('teacher_image')
                                ->size(50)
                                ->extraAttributes(['class' => 'rounded-md float-left block'])
                                ->state(fn($record) => img_chk_exist($record->teacher->img)),

                            Stack::make([
                                TextColumn::make('teacher.name')
                                    ->size('md')
                                    ->extraAttributes(['style' => 'white-space: nowrap;'])
                                    ->weight(FontWeight::SemiBold),

                                TextColumn::make('teacher.country.name')
                                    ->extraAttributes(['style' => 'white-space: nowrap;'])
                                    ->size('md')
                                    ->weight(FontWeight::SemiBold),
                            ]),
                        ])
                            ->extraAttributes([
                                'class' => 'px-0'
                            ]),
                        IconColumn::make('View Recordings')
                            ->extraAttributes([
                                'style' => 'background: #EAECF0; border-radius: 8px; margin-top:10px; margin-right: 1rem; margin-left: 1rem;',
                                'class' => 'mx-4 fi-btn .fi-color-primary relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action'
                            ])
                            // ->color('#000')
                            ->label(__('ms_lang.view_recordings'))
                            ->state('heroicon-o-video-camera')
                            ->icon('heroicon-o-video-camera')
                            ->url(fn($record) => url('recordings/' . $record->meeting_id))
                            ->openUrlInNewTab()
                            ->grow(false),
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
                ])


            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->options([
                        'draft' => __('ms_lang.draft'),
                        'pending' => __('ms_lang.pending_review'),
                        'published' => __('ms_lang.published'),
                        'upcoming' => __('ms_lang.upcoming'),
                        'completed' => __('ms_lang.completed'),
                        'cancelled' => __('ms_lang.cancelled'),
                    ]),

                Tables\Filters\SelectFilter::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->relationship('subject', 'name'),

                Tables\Filters\SelectFilter::make('grade_level')
                    ->label(__(key: 'ms_lang.grade_level'))
                    ->relationship('gradeLevel', 'name'),

                Tables\Filters\TernaryFilter::make('is_public')
                    ->label(__('ms_lang.visibility'))
                    ->placeholder(__('ms_lang.all_classes'))
                    ->trueLabel(__('ms_lang.public_classes'))
                    ->falseLabel(__('ms_lang.private_classes')),

                Tables\Filters\Filter::make('has_available_spots')
                    ->label(__('ms_lang.has_available_spots'))
                    ->toggle()
                    ->query(function (Builder $query) {
                        return $query->whereRaw('
                            teacher_groups.max_students > (
                                SELECT COUNT(*)
                                FROM enrollments
                                WHERE enrollments.group_id = teacher_groups.id
                                AND enrollments.status != "cancelled"
                                AND enrollments.deleted_at IS NULL
                            )
                        ');
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            // ->deferFilters()
            ->actions([

                // ActionGroup::make([
                Tables\Actions\Action::make('addFeedback')
                    ->button()
                    ->label(__('ms_lang.add_feedback'))
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->modalHeading(fn(TeacherGroup $record) => __('ms_lang.add_feedback_for_students', ['title' => $record->title]))
                    ->modalSubmitActionLabel(__('ms_lang.save_feedback'))
                    ->modalCancelActionLabel(__('ms_lang.cancel'))
                    ->form([
                        Forms\Components\Repeater::make('students')
                            ->schema([
                                Forms\Components\TextInput::make('student_name')
                                    ->label(__('ms_lang.student_name'))
                                    ->disabled()
                                    ->columnSpan(1),

                                Forms\Components\Textarea::make('feedback')
                                    ->label(__('ms_lang.feedback'))
                                    ->placeholder(__('ms_lang.add_feedback_placeholder'))
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->columnSpan(1),

                                Forms\Components\Hidden::make('user_id'),
                                Forms\Components\Hidden::make('feedback_id'),
                            ])
                            ->default(function (TeacherGroup $record) {
                                $enrollments = $record->enrollments()->with('student')->get();
                                $existingFeedback = Feedback::where('group_id', $record->id)
                                    ->where('from_user_id', auth()->id())
                                    ->get()
                                    ->keyBy('to_user_id');

                                return $enrollments->map(function ($enrollment) use ($existingFeedback) {
                                    $feedback = $existingFeedback->get($enrollment->student_id);

                                    return [
                                        'student_name' => $enrollment->student->name,
                                        'feedback' => $feedback->comment ?? '',
                                        'user_id' => $enrollment->student_id,
                                        'feedback_id' => $feedback->id ?? null,
                                    ];
                                })->toArray();
                            })
                            ->columns(2)
                            ->deletable(false)
                            ->addable(false)
                            ->reorderable(false)
                            ->columnSpanFull()
                            ->grid(1),
                    ])
                    ->action(function (TeacherGroup $record, array $data) {
                        try {
                            foreach ($data['students'] as $studentData) {
                                if (isset($studentData['user_id'])) {
                                    $feedbackData = [
                                        'from_user_id' => auth()->id(),
                                        'to_user_id' => $studentData['user_id'],
                                        'group_id' => $record->id,
                                        'comment' => $studentData['feedback'] ?? '',
                                    ];
                                    if (!empty($studentData['feedback_id'])) {
                                        $feedback = Feedback::find($studentData['feedback_id']);
                                        if ($feedback && $feedback->from_user_id === auth()->id()) {
                                            $feedback->update($feedbackData);
                                        }
                                    } else {

                                        Feedback::create($feedbackData);
                                    }
                                }
                            }

                            Notification::make()
                                ->title(__('ms_lang.feedback_updated_successfully'))
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title(__('ms_lang.error_saving_feedback'))
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn(TeacherGroup $record) => $record->enrollments()->count() > 0 && $record->status === 'completed'),

                Tables\Actions\ViewAction::make()
                    ->button()
                    ->label(__('ms_lang.view_details')),

                Tables\Actions\Action::make('share')
                    ->button()
                    ->label(__('ms_lang.share'))
                    ->icon('heroicon-o-share')
                    ->modalHeading(__('ms_lang.share_class'))
                    ->modalDescription(
                        fn(TeacherGroup $record) =>
                        $record->is_public
                            ? __('ms_lang.share_this_class_public_url')
                            : __('ms_lang.share_this_invite_code')
                    )
                    ->modalContent(
                        fn(TeacherGroup $record) =>
                        view('modules.teacher.filament.resources.teacher-groups-resource.pages.share-modal', [
                            'url' => $record->is_public
                                ? TeacherGroupsResource::getUrl('view', ['record' => $record])
                                : $record->invite_code,
                            'isPublic' => $record->is_public
                        ])
                    )
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(__('ms_lang.close')),

                Tables\Actions\EditAction::make()
                    ->button()
                    ->visible(
                        fn(TeacherGroup $record) =>
                        $record->status !== 'completed' && $record->status !== 'cancelled'
                    )
                    ->color('gray'),

                Tables\Actions\Action::make('cancel')
                    ->button()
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
                        if ($record->teacher_id !== auth()->id()) {
                            Notification::make()
                                ->title(__('ms_lang.unauthorized_action'))
                                ->body(__('ms_lang.only_assigned_teacher_can_cancel'))
                                ->danger()
                                ->send();
                            return;
                        }
                        if ($record->class_start_time <= now()) {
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
                        fn(TeacherGroup $record) => ($record->status === 'published') &&
                            $record->canBeCancelled() &&
                            $record->teacher_id === auth()->id()
                    ),

                // ])
                //     ->extraAttributes(   ['class' => 'font-bold'])
                //     ->size(ActionSize::ExtraLarge)
                //     ->color('gray'),
            ])
            // ])
            // ->bulkActions([
            //     Tables\Actions\BulkActionGroup::make([
            //         // Tables\Actions\DeleteBulkAction::make(),
            //         Tables\Actions\BulkAction::make('publishSelected')
            //             ->label(__('ms_lang.publish_selected'))
            //             ->icon('heroicon-o-check-circle')
            //             ->action(function ($records) {
            //                 foreach ($records as $record) {
            //                     if ($record->canPublish()) {
            //                         $record->update(['status' => 'published']);
            //                     }
            //                 }
            //             })
            //             ->deselectRecordsAfterCompletion(),
            //     ]),
            // ])
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn(TeacherGroup $record) => match ($record->status) {
                'cancelled', 'completed' => 'opacity-60 bg-gray-50',
                default => '',
            });
    }

    public static function getRelations(): array
    {
        return [
            // EnrollmentsRelationManager::class,
            // WaitlistsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            // 'index' => Pages\ListTeacherGroups::route('/'),
            'create' => Pages\CreateTeacherGroups::route('/group-class/create'),
            'edit' => Pages\EditTeacherGroups::route('/group-class/{record}/edit'),
            'view' => Pages\ViewTeacherGroup::route('/group-class/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('teacher_id', auth()->id())
            ->where('type', 'class')
            ->with(['subject', 'gradeLevel', 'teacher'])
            ->withCount('enrollments');
    }

    public static function getTitle(): string
    {
        return __('ms_lang.teacher_groups');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.teacher_groups');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.teacher_group');
    }
    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.teacher_groups');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.classes_management');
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
            'description' => 'استرجاع مبلغ حصة ملغاة: ' . $enrollment?->teacherGroup?->title,
            'status' => 1,
        ]);

        $enrollment->update(['status' => 'cancelled']);
    }

    private static function sendCancellationNotification($student, $class)
    {
        Mail::to($student->email)->send(new ClassCancellationMail($class, $student));
    }
}
