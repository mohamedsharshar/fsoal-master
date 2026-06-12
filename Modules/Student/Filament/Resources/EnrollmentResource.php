<?php

namespace Modules\Student\Filament\Resources;

use Modules\Student\Filament\Resources\EnrollmentResource\Pages;
use Modules\Student\Filament\Resources\EnrollmentResource\RelationManagers;
use App\Models\Enrollment;
use App\Models\Feedback;
use App\Models\TeacherGroup;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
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

    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {

        // dd(Enrollment::with(['teacherGroup', 'teacherGroup.lessonPlan'])
        //       ->where('student_id', Auth::id())
        //        ->get());
        return $table
            ->defaultSort('created_at', 'desc')
            ->query(Enrollment::query()->with(['teacherGroup', 'teacherGroup.lessonPlan'])
                ->where('student_id', Auth::id()))
            ->columns([
                TextColumn::make('teacherGroup.teacher.name')
                    ->label(__('ms_lang.teacher_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teacherGroup.price_per_student')
                    ->label(__('ms_lang.price_per_student'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teacherGroup.title')
                    ->label(__('ms_lang.Lesson Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teacherGroup.status')
                    ->label(__('ms_lang.status'))
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => __('ms_lang.' . $state)),
                TextColumn::make('teacherGroup.class_start_time')
                    ->label(__('ms_lang.start_time'))
                    ->dateTime(),

                // ///////////////////////////////////////////////

                \Filament\Tables\Columns\IconColumn::make('teacherGroup.student_link')
                    ->label(__('ms_lang.student_link'))
                    ->url(function ($record) {

                        //dd($record->teacherGroup);
                        $startWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->addMinutes($record->teacherGroup->duration_minutes + 15);
                        $now = now();

                        return ($now >= $startWindow && $now <= $endWindow)
                            ? $record->teacherGroup->student_link . '/' . $record->teacher_id
                            : null;
                    })
                    ->openUrlInNewTab()
                    ->icon(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->addMinutes($record->teacherGroup->duration_minutes + 15);
                        $now = now();

                        // Show link icon if current time is within the window, else clock icon
                        return ($now->between($startWindow, $endWindow))
                            ? 'heroicon-o-link'
                            : 'heroicon-o-clock';
                    })
                    ->color(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->addMinutes($record->teacherGroup->duration_minutes + 15);
                        $now = now();

                        // Primary color if within window, gray otherwise
                        return ($now->between($startWindow, $endWindow))
                            ? 'primary'
                            : 'gray';
                    })

                    ->tooltip(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->addMinutes($record->teacherGroup->duration_minutes + 15);
                        $now = now();

                        if ($now < $startWindow) {
                            return __('ms_lang.link_not_yet_available');
                        } elseif ($now > $endWindow) {
                            return __('ms_lang.meeting_ended');
                        }

                        return __('ms_lang.click_to_join');
                    })
                    ->action(
                        Tables\Actions\Action::make('open_moderator_link')
                            ->icon('heroicon-o-arrow-top-right-on-square')
                            ->visible(function ($record) {
                                $startWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->subMinutes(15);
                                $endWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->addMinutes($record->teacherGroup->duration_minutes + 15);
                                $now = now();

                                return $now >= $startWindow && $now <= $endWindow;
                            })
                            ->url(fn($record) => $record->teacherGroup->student_link . '/' . $record->teacher_id)
                            ->openUrlInNewTab()
                    )
                    ->extraAttributes(function ($record) {
                        $startWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->subMinutes(15);
                        $endWindow = \Carbon\Carbon::parse($record->teacherGroup->class_start_time)->addMinutes($record->teacherGroup->duration_minutes + 15);
                        $now = now();

                        $isActive = $now >= $startWindow && $now <= $endWindow;

                        return [
                            'wire:click' => $isActive
                                ? '' // Link active, no warning
                                : "\$dispatch('notify', {type: 'warning', message: '" . __('meeting.link_expired') . "'})",
                            'style' => 'cursor: ' . ($isActive ? 'pointer' : 'default'),
                        ];
                    }),


                // /////////////////////////////////////////////////////////////////


                // ////////////////////////////////////////////////

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('plan')
                    ->label(__('ms_lang.lesson_plan'))
                    ->icon('heroicon-o-document-text')
                    ->visible(fn($record) => $record->teacherGroup?->lessonPlan?->path_file)
                    ->url(fn($record) => asset("storage/" . $record->teacherGourp?->lessonPlan?->path_file)),
                /////////////////////////////////////////////////////////////////////////////          // 
                Tables\Actions\Action::make('View Recordings')
                    ->label(__('ms_lang.view_recordings'))
                    ->icon('heroicon-o-video-camera')
                    ->url(fn($record) => url('recordings/' . $record->teacherGroup?->meeting_id))
                    ->openUrlInNewTab(),
                /////////////////////////////////////////////////////////////////////////////   
                Tables\Actions\Action::make('give_feedback')
                    ->label(__('ms_lang.give_feedback'))
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->form(CompletedClassesResource::getFeedbackFormSchema())
                    ->action(function (Enrollment $record, array $data) {
                        // التحقق من أن الطالب حضر هذه الحصة
                        $enrollment = $record;

                        //   dd($enrollment,$record->id);

                        if (!$enrollment) {
                            throw new \Exception(__('ms_lang.not_enrolled_in_class'));
                        }

                        // التحقق من عدم وجود تقييم سابق
                        $existingFeedback = Feedback::where('group_id', $record->group_id)
                            ->where('from_user_id', Auth::id())
                            ->first();

                        if ($existingFeedback) {
                            throw new \Exception(__('ms_lang.feedback_already_submitted'));
                        }


                        $classTime = Carbon::parse($record->teacherGroup?->class_start_time);
                        $feedbackDeadline = $classTime->addDays(7);

                        if (now()->gt($feedbackDeadline)) {
                            throw new \Exception(__('ms_lang.feedback_deadline_passed'));
                        }


                        Feedback::create([
                            'group_id' => $record->teacherGroup->id,
                            'to_user_id' => $record->teacherGroup->teacher_id,
                            'from_user_id' => Auth::id(),
                            'class_rating' => $data['class_rating'],
                            'additional_notes' => $data['additional_notes'] ?? null,
                            //   'teacher_rating' => $data['teacher_rating'],
                            'comment' => $data['comment'],

                            //   'suggestions' => $data['suggestions'] ?? null,
                            //   'submitted_at' => now(),
                        ]);

                        // إرسال إشعار النجاح
                        Notification::make()
                            ->title(__('ms_lang.feedback_submitted_successfully'))
                            ->success()
                            ->send();
                    })
                    ->hidden(function (Enrollment $record) {
                        // إخفاء الزر إذا كان التقييم مقدم أو انتهت المهلة
                        $feedback = Feedback::where('group_id', $record->teacherGroup->id)
                            ->where('from_user_id', Auth::id())
                            ->first();

                        if ($feedback) {
                            return true;
                        }

                        $classTime = Carbon::parse($record->teacherGroup?->class_start_time);
                        $feedbackDeadline = $classTime->addDays(7);

                        return now()->gt($feedbackDeadline);
                    }),

                Tables\Actions\Action::make('no_feedback')
                    ->disabled()
                    ->label(__('ms_lang.feedback_deadline_passed'))
                    ->color('danger')
                    ->visible(function (Enrollment $record) {
                        // إخفاء الزر إذا كان التقييم مقدم أو انتهت المهلة
                        $feedback = Feedback::where('group_id', $record->teacherGroup->id)
                            ->where('from_user_id', Auth::id())
                            ->first();

                        if ($feedback) {
                            return true;
                        }

                        $classTime = Carbon::parse($record->teacherGroup?->class_start_time);
                        $feedbackDeadline = $classTime->addDays(7);

                        return now()->gt($feedbackDeadline);
                    }),

                // Tables\Actions\Action::make('view_certificate')
                //     ->label(__('ms_lang.view_certificate'))
                //     ->icon('heroicon-o-document-text')
                //     ->url(fn(TeacherGroup $record) => '#')
                //     ->visible(fn(TeacherGroup $record) => false),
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
            'index' => Pages\ListEnrollments::route('/'),
            'view' => Pages\InfolistEnrollment::route('/{record}'),
            // 'create' => Pages\CreateEnrollment::route('/create'),
            // 'edit' => Pages\EditEnrollment::route('/{record}/edit'),
        ];
    }

    // استبدال مكون Rating بمكون Select للتقييم
    public static function getFeedbackFormSchema(): array
    {
        return [
            Forms\Components\Select::make('class_rating')
                ->label(__('ms_lang.class_rating'))
                ->required()
                ->options([
                    1 => '★ (1) - ' . __('ms_lang.poor'),
                    2 => '★★ (2) - ' . __('ms_lang.fair'),
                    3 => '★★★ (3) - ' . __('ms_lang.good'),
                    4 => '★★★★ (4) - ' . __('ms_lang.very_good'),
                    5 => '★★★★★ (5) - ' . __('ms_lang.excellent'),
                ])
                ->native(false),

            Forms\Components\Select::make('teacher_rating')
                ->label(__('ms_lang.teacher_rating'))
                ->required()
                ->options([
                    1 => '★ (1) - ' . __('ms_lang.poor'),
                    2 => '★★ (2) - ' . __('ms_lang.fair'),
                    3 => '★★★ (3) - ' . __('ms_lang.good'),
                    4 => '★★★★ (4) - ' . __('ms_lang.very_good'),
                    5 => '★★★★★ (5) - ' . __('ms_lang.excellent'),
                ])
                ->native(false),

            Forms\Components\Textarea::make('comment')
                ->label(__('ms_lang.comment'))
                ->required()
                ->maxLength(500),

            Forms\Components\Textarea::make('additional_notes')
                ->label(__('ms_lang.suggestions'))
                ->maxLength(500)
                ->helperText(__('ms_lang.suggestions_help_text')),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.enrollments');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.enrollments');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.my_classes');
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
}
