<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\Feedback;
use App\Models\LessonPlan;
use App\Models\Quiz;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\TeacherGroup;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Teacher\Filament\Resources\PrivateLessonResource\Pages;
use Modules\Teacher\Filament\Resources\PrivateLessonResource\RelationManagers;
use App\Models\TeacherGroups;
use App\Models\Transaction;
use App\Models\UserBalance;
use App\Models\UserCurriculumSubject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextColumn\TextColumnSize;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\Teacher\Filament\Resources\PrivateLessonResource\Widgets\TeacherNextSession;
use Modules\Teacher\Filament\Resources\PrivateLessonResource\RelationManagers\EnrollmentsRelationManager;
use Modules\Teacher\Filament\Resources\PrivateLessonResource\RelationManagers\WaitlistsRelationManager;

class PrivateLessonResource extends Resource
{
    protected static ?string $model = TeacherGroup::class;

    // protected static ?string $navigationIcon = '';

    public static function form(Form $form): Form
    {
        return $form;
    }

    public static function table(Table $table): Table
    {


        return $table
            ->contentGrid([
                'md' => 1,
                'xl' => 1,
            ])
            ->defaultSort('created_at', 'desc')
            ->columns([
                // Tables\Columns\ImageColumn::make('banner_path')
                //     ->label(__('ms_lang.class_banner'))
                //     ->circular()
                //     ->toggleable(),


                Split::make([
                    Split::make([
                        Stack::make([
                            Tables\Columns\TextColumn::make('start_date')
                                ->grow(false)
                                ->label('')
                                ->size('lg')
                                ->state(fn($record) => parseDate($record->class_start_time)?->translatedFormat('d F, Y')),

                            Tables\Columns\TextColumn::make('start_time')
                                ->grow(false)
                                ->label('')
                                ->size('md')
                                ->size('lg')
                                ->weight(FontWeight::Bold)
                                ->state(fn($record) =>
                                parseDate($record->class_start_time)?->format('H:i') .
                                    ' - ' .
                                    parseDate($record->class_start_time)?->addMinutes($record->duration_minutes)->format('H:i')),
                        ])
                            ->space(1)
                            ->grow(false)
                            ->extraAttributes(['class' => 'p-3']),

                        Tables\Columns\Layout\Stack::make([
                            Tables\Columns\TextColumn::make('title')
                                ->label(__('ms_lang.title'))
                                ->searchable()
                                ->sortable()
                                ->size('xl')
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
                                        'cancelled' => 'dnager',
                                        default => 'success'
                                    })
                                    ->formatStateUsing(fn($state) => $state == 'cancelled' ? __("ms_lang.{$state}") : __('ms_lang.sured')),
                            ])
                                ->grow(false),
                        ])
                            ->space(2)
                            ->extraAttributes(['class' => 'p-3']),
                    ]),

                    Stack::make([
                        Split::make([
                            ImageColumn::make('student_image')
                                ->size(50)
                                ->grow(false)
                                ->extraAttributes(['class' => 'rounded-md float-left block'])
                                ->state(fn($record) => img_chk_exist($record->enrollments->first()?->student->img)),

                            Stack::make([
                                TextColumn::make('student_name')
                                    ->size('md')
                                    ->grow(false)
                                    ->extraAttributes(['style' => 'white-space: nowrap;'])
                                    ->weight(FontWeight::SemiBold)
                                    ->state(fn($record) => $record->enrollments->first()?->student->name),

                                TextColumn::make('curriculums_name')
                                    ->extraAttributes(['style' => 'white-space: nowrap;'])
                                    ->grow(false)
                                    ->size('md')
                                    ->state(fn($record) => $record->enrollments->first()?->student->curriculums->first()?->name)
                                    ->weight(FontWeight::SemiBold),
                            ])
                                ->grow(false)
                        ])
                            ->extraAttributes([
                                'class' => 'px-0'
                            ]),


                        /******************************************************************************************* */
                        Split::make([
                            IconColumn::make('View Recordings')
                                ->extraAttributes([
                                    'style' => 'background: #EAECF0; border-radius: 8px; margin-top:10px;',
                                    'class' => 'mx-4 fi-btn .fi-color-primary relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action'
                                ])
                                ->color('black')
                                // ->color('#000')
                                ->label(__('ms_lang.view_recordings'))
                                ->state('heroicon-o-video-camera')
                                ->icon('heroicon-o-video-camera')
                                ->url(fn($record) => url('recordings/' . $record->meeting_id))
                                ->openUrlInNewTab()
                                ->grow(false),

                            /******************************************** */

                            Tables\Columns\IconColumn::make('moderator_link')
                                ->label(__('ms_lang.moderator_link'))
                                ->icon(fn($record) => now()->between(
                                    \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15),
                                    \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15)
                                ) ? 'heroicon-o-link' : 'heroicon-o-clock')
                                ->color(fn($record) => now()->between(
                                    \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15),
                                    \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15)
                                ) ? 'primary' : 'gray')
                                ->tooltip(function ($record) {
                                    $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                                    $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                                    $now = now();

                                    if ($now < $startWindow) {
                                        return __('ms_lang.link_not_yet_available');
                                    } elseif ($now > $endWindow) {
                                        return __('ms_lang.meeting_ended');
                                    }

                                    return __('ms_lang.click_to_join');
                                })
                                ->url(function ($record) {
                                    $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                                    $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                                    $now = now();

                                    return ($now >= $startWindow && $now <= $endWindow)
                                        ? $record->moderator_link . '/' . auth()->id()
                                        : null;
                                })
                                ->openUrlInNewTab()
                                ->color('black')
                                ->extraAttributes(function ($record) {
                                    $startWindow = \Carbon\Carbon::parse($record->class_start_time)->subMinutes(15);
                                    $endWindow = \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes + 15);
                                    $now = now();

                                    $isActive = $now >= $startWindow && $now <= $endWindow;

                                    return [
                                        'wire:click' => $isActive
                                            ? ''
                                            : "\$dispatch('notify', { type: 'warning', message: '" . __('meeting.link_expired') . "' })",
                                        'style' => 'cursor: ' . ($isActive ? 'pointer;' : 'not-allowed;') . 'background: #EAECF0; border-radius: 8px; margin-top:10px;',
                                        'class' => 'mx-4 fi-btn .fi-color-primary relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action'
                                    ];
                                }),



                            /****************************************** */

                            IconColumn::make('details')
                                ->label(__('ms_lang.view_recordings'))
                                ->state('heroicon-o-eye')
                                ->extraAttributes([
                                    'style' => 'background: #EAECF0; border-radius: 8px; margin-top:10px;',
                                    'class' => 'mx-4 fi-btn .fi-color-primary relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action'
                                ])
                                ->icon('heroicon-o-eye')
                                ->color('black')
                                ->action(
                                    Tables\Actions\Action::make('detailsAction')
                                        ->modal()
                                        ->modalHeading(__('ms_lang.private_lesson'))
                                        ->modalCancelAction(false)
                                        ->modalSubmitAction(false)
                                        ->modalContent(
                                            fn($record) => view('teacher::filament.modals.private-lesson-details', [
                                                'record' => $record,
                                                'student' => $record->enrollments->first()?->student,
                                                'enrollment' => $record->enrollments->first(),
                                            ])
                                        )
                                )
                                ->grow(false),

                        ])
                            /************************************************************************************** */


                            ->grow(false)
                            ->visible(fn($record) => $record && !empty($record->meeting_id)),
                    ])
                        ->grow(false)
                        ->extraAttributes([
                            'style' => "min-width: 20rem;",
                        ])
                ])
                    ->extraAttributes([
                        'style' => 'align-items: start;'
                    ])


            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->options([
                        'draft' => __('ms_lang.draft'),
                        'published' => __('ms_lang.published'),
                        'upcoming' => __('ms_lang.upcoming'),
                        'completed' => __('ms_lang.completed'),
                        'cancelled' => __('ms_lang.cancelled'),
                        'live' => __('ms_lang.live'),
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
            // ->actions([

            //     // ActionGroup::make([
            //     Tables\Actions\Action::make('addFeedback')
            //         ->button()
            //         ->label(__('ms_lang.add_feedback'))
            //         ->icon('heroicon-o-chat-bubble-left-ellipsis')
            //         ->modalHeading(fn(TeacherGroup $record) => __('ms_lang.add_feedback_for_students', ['title' => $record->title]))
            //         ->modalSubmitActionLabel(__('ms_lang.save_feedback'))
            //         ->modalCancelActionLabel(__('ms_lang.cancel'))
            //         ->form([
            //             Forms\Components\Repeater::make('students')
            //                 ->schema([
            //                     Forms\Components\TextInput::make('student_name')
            //                         ->label(__('ms_lang.student_name'))
            //                         ->disabled()
            //                         ->columnSpan(1),

            //                     Forms\Components\Textarea::make('feedback')
            //                         ->label(__('ms_lang.feedback'))
            //                         ->placeholder(__('ms_lang.add_feedback_placeholder'))
            //                         ->rows(3)
            //                         ->maxLength(500)
            //                         ->columnSpan(1),

            //                     Forms\Components\Hidden::make('user_id'),
            //                     Forms\Components\Hidden::make('feedback_id'),
            //                 ])
            //                 ->default(function (TeacherGroup $record) {
            //                     $enrollments = $record->enrollments()->with('student')->get();
            //                     $existingFeedback = Feedback::where('group_id', $record->id)
            //                         ->where('from_user_id', auth()->id())
            //                         ->get()
            //                         ->keyBy('to_user_id');

            //                     return $enrollments->map(function ($enrollment) use ($existingFeedback) {
            //                         $feedback = $existingFeedback->get($enrollment->student_id);

            //                         return [
            //                             'student_name' => $enrollment->student->name,
            //                             'feedback' => $feedback->comment ?? '',
            //                             'user_id' => $enrollment->student_id,
            //                             'feedback_id' => $feedback->id ?? null,
            //                         ];
            //                     })->toArray();
            //                 })
            //                 ->columns(2)
            //                 ->deletable(false)
            //                 ->addable(false)
            //                 ->reorderable(false)
            //                 ->columnSpanFull()
            //                 ->grid(1),
            //         ])
            //         ->action(function (TeacherGroup $record, array $data) {
            //             try {
            //                 foreach ($data['students'] as $studentData) {
            //                     if (isset($studentData['user_id'])) {
            //                         $feedbackData = [
            //                             'from_user_id' => auth()->id(),
            //                             'to_user_id' => $studentData['user_id'],
            //                             'group_id' => $record->id,
            //                             'comment' => $studentData['feedback'] ?? '',
            //                         ];
            //                         if (!empty($studentData['feedback_id'])) {
            //                             $feedback = Feedback::find($studentData['feedback_id']);
            //                             if ($feedback && $feedback->from_user_id === auth()->id()) {
            //                                 $feedback->update($feedbackData);
            //                             }
            //                         } else {

            //                             Feedback::create($feedbackData);
            //                         }
            //                     }
            //                 }

            //                 Notification::make()
            //                     ->title(__('ms_lang.feedback_updated_successfully'))
            //                     ->success()
            //                     ->send();
            //             } catch (\Exception $e) {
            //                 Notification::make()
            //                     ->title(__('ms_lang.error_saving_feedback'))
            //                     ->body($e->getMessage())
            //                     ->danger()
            //                     ->send();
            //             }
            //         })
            //         ->extraAttributes([
            //             'class' => 'normal-btn',
            //         ])
            //         ->visible(fn(TeacherGroup $record) => $record->enrollments()->count() > 0 && $record->status === 'completed'),

            //     Tables\Actions\Action::make('view_details')
            //         ->button()
            //         ->color('gray')
            //         ->icon('heroicon-o-eye')
            //         ->label(__('ms_lang.view_details'))
            //         ->modalHeading(__('ms_lang.lesson_details'))
            //         ->modalSubmitAction(false)
            //         ->extraAttributes([
            //             'class' => 'normal-btn',
            //         ])
            //         ->modalCancelActionLabel(__('ms_lang.close'))
            //         ->modalContent(
            //             fn(TeacherGroup $record) =>
            //             view('teacher::filament.private-lesson.lesson-details', [
            //                 'record' => $record,
            //             ])
            //         ),


            //     Tables\Actions\Action::make('share')
            //         ->button()
            //         ->label(__('ms_lang.share'))
            //         ->icon('heroicon-o-share')
            //         ->extraAttributes([
            //             'class' => 'normal-btn',
            //         ])
            //         ->modalHeading(__('ms_lang.share_class'))
            //         ->modalDescription(
            //             fn(TeacherGroup $record) =>
            //             $record->is_public
            //                 ? __('ms_lang.share_this_class_public_url')
            //                 : __('ms_lang.share_this_invite_code')
            //         )
            //         ->modalContent(
            //             fn(TeacherGroup $record) =>
            //             view('modules.teacher.filament.resources.teacher-groups-resource.pages.share-modal', [
            //                 'url' => $record->is_public
            //                     ? TeacherGroupsResource::getUrl('view', ['record' => $record])
            //                     : $record->invite_code,
            //                 'isPublic' => $record->is_public
            //             ])
            //         )
            //         ->modalSubmitAction(false)
            //         ->modalCancelActionLabel(__('ms_lang.close')),

            //     Tables\Actions\EditAction::make()
            //         ->button()
            //         ->extraAttributes([
            //             'class' => 'normal-btn',
            //         ])
            //         ->visible(
            //             fn(TeacherGroup $record) =>
            //             $record->status !== 'completed' && $record->status !== 'cancelled'
            //         )
            //         ->color('gray'),

            //     Tables\Actions\Action::make('cancel')
            //         ->button()
            //         ->extraAttributes([
            //             'class' => 'normal-btn',
            //         ])
            //         ->label(__('ms_lang.cancel'))
            //         ->icon('heroicon-o-x-circle')
            //         ->color('danger')
            //         ->requiresConfirmation()
            //         ->modalHeading(__('ms_lang.cancel_class'))
            //         ->modalSubheading(__('ms_lang.are_you_sure_cancel_class'))
            //         ->form([
            //             Forms\Components\Textarea::make('cancellation_reason')
            //                 ->label(__('ms_lang.cancellation_reason'))
            //                 ->placeholder(__('ms_lang.optional_cancellation_reason'))
            //                 ->maxLength(500)
            //                 ->rows(3),
            //         ])
            //         // ->action(function (TeacherGroup $record, array $data) {
            //         //     if ($record->teacher_id !== auth()->id()) {
            //         //         Notification::make()
            //         //             ->title(__('ms_lang.unauthorized_action'))
            //         //             ->body(__('ms_lang.only_assigned_teacher_can_cancel'))
            //         //             ->danger()
            //         //             ->send();
            //         //         return;
            //         //     }
            //         //     if ($record->class_start_time <= now()) {
            //         //         Notification::make()
            //         //             ->title(__('ms_lang.cannot_cancel_class'))
            //         //             ->body(__('ms_lang.class_already_started_cannot_cancel'))
            //         //             ->danger()
            //         //             ->send();
            //         //         return;
            //         //     }
            //         //     try {
            //         //         DB::transaction(function () use ($record, $data) {
            //         //             $record->update([
            //         //                 'status' => 'cancelled',
            //         //                 'cancellation_reason' => $data['cancellation_reason'] ?? null,
            //         //                 'cancelled_at' => now(),
            //         //                 'cancelled_by' => auth()->id(),
            //         //             ]);

            //         //             $enrollments = $record->enrollments()->get();

            //         //             if ($enrollments->count() > 0) {
            //         //                 foreach ($enrollments as $enrollment) {
            //         //                     static::refundToStudent($enrollment);
            //         //                     static::sendCancellationNotification($enrollment->student, $record);
            //         //                 }

            //         //                 Notification::make()
            //         //                     ->title(__('ms_lang.class_cancelled'))
            //         //                     ->body(__('ms_lang.class_cancelled_with_refunds', ['count' => $enrollments->count()]))
            //         //                     ->success()
            //         //                     ->send();
            //         //             } else {
            //         //                 Notification::make()
            //         //                     ->title(__('ms_lang.class_cancelled'))
            //         //                     ->body(__('ms_lang.class_cancelled_no_students'))
            //         //                     ->success()
            //         //                     ->send();
            //         //             }
            //         //         });
            //         //     } catch (\Exception $e) {
            //         //         Notification::make()
            //         //             ->title(__('ms_lang.error_cancelling_class'))
            //         //             ->body($e->getMessage())
            //         //             ->danger()
            //         //             ->send();
            //         //     }
            //         // })
            //         ->visible(
            //             fn(TeacherGroup $record) => ($record->status === 'published') &&
            //                 $record->canBeCancelled() &&
            //                 $record->teacher_id === auth()->id()
            //         ),

            //     // ])
            //     //     ->extraAttributes(   ['class' => 'font-bold'])
            //     //     ->size(ActionSize::ExtraLarge)
            //     //     ->color('gray'),
            // ])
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrivateLessons::route('/'),
            // 'create' => Pages\CreateTeacherGroups::route('/create'),
            // 'edit' => Pages\EditTeacherGroups::route('/{record}/edit'),
            // 'view' => Pages\ViewPrivateLesson::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->where('teacher_id', auth()->id())
            ->where('type', 'private')
            ->with(['subject', 'gradeLevel', 'teacher', 'enrollments'])
            ->withCount('enrollments');

        return $query;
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
        return __('ms_lang.private_session');
    }
    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.private_sessions');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.classes_management');
    }

    public static function getNavigationIcon(): string|Htmlable|null
    {
        return 'heroicon-o-chart-bar';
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

    // public static function getWidgets(): array
    // {
    //     return [
    //         TeacherNextSession::class,
    //     ];
    // }
}
