<?php

namespace Modules\Student\Filament\Resources;

use Modules\Student\Filament\Resources\CompletedClassesResource\Pages;
use Modules\Student\Filament\Resources\CompletedClassesResource\RelationManagers;
use App\Models\TeacherGroup;
use App\Models\Enrollment;
use App\Models\Feedback;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;


class CompletedClassesResource extends Resource
{
    protected static ?string $model = TeacherGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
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

                Tables\Columns\TextColumn::make('class_start_time')
                    ->label(__('ms_lang.class_start_time'))
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('feedback_status')
                    ->label(__('ms_lang.feedback_status'))
                    ->state(function (TeacherGroup $record) {
                        $feedback = Feedback::where('group_id', $record->id)
                            ->where('from_user_id', Auth::id())
                            ->first();

                        if ($feedback) {
                            return __('ms_lang.feedback_submitted');
                        }

                        $classTime = Carbon::parse($record->class_start_time);
                        $feedbackDeadline = $classTime->addDays(7);

                        if (now()->gt($feedbackDeadline)) {
                            return __('ms_lang.feedback_deadline_passed');
                        }

                        return __('ms_lang.feedback_pending');
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        __('ms_lang.feedback_submitted') => 'success',
                        __('ms_lang.feedback_deadline_passed') => 'danger',
                        default => 'warning',
                    }),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject')
                    ->relationship('subject', 'name')
                    ->label(__('ms_lang.subject')),

                Tables\Filters\Filter::make('class_start_time')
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
                    })
            ])
            ->actions([
                Tables\Actions\Action::make('give_feedback')
                    ->label(__('ms_lang.give_feedback'))
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->form(self::getFeedbackFormSchema())
                    ->action(function (TeacherGroup $record, array $data) {
                        // التحقق من أن الطالب حضر هذه الحصة
                        $enrollment = Enrollment::where('group_id', $record->id)
                            ->where('student_id', Auth::id())
                            ->where('status', 'confirmed')
                            ->first();

                         //   dd($enrollment,$record->id);

                        if (!$enrollment) {
                            throw new \Exception(__('ms_lang.not_enrolled_in_class'));
                        }

                        // التحقق من عدم وجود تقييم سابق
                        $existingFeedback = Feedback::where('group_id', $record->id)
                            ->where('from_user_id', Auth::id())
                            ->first();

                        if ($existingFeedback) {
                            throw new \Exception(__('ms_lang.feedback_already_submitted'));
                        }


                        $classTime = Carbon::parse($record->class_start_time);
                        $feedbackDeadline = $classTime->addDays(7);

                        if (now()->gt($feedbackDeadline)) {
                            throw new \Exception(__('ms_lang.feedback_deadline_passed'));
                        }


                        Feedback::create([
                            'group_id' => $record->id,
                            'to_user_id' => $record->teacher_id,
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
                    ->hidden(function (TeacherGroup $record) {
                        // إخفاء الزر إذا كان التقييم مقدم أو انتهت المهلة
                        $feedback = Feedback::where('group_id', $record->id)
                            ->where('from_user_id', Auth::id())
                            ->first();

                        if ($feedback) {
                            return true;
                        }

                        $classTime = Carbon::parse($record->class_start_time);
                        $feedbackDeadline = $classTime->addDays(7);

                        return now()->gt($feedbackDeadline);
                    }),

                Tables\Actions\Action::make('view_certificate')
                    ->label(__('ms_lang.view_certificate'))
                    ->icon('heroicon-o-document-text')
                    ->url(fn(TeacherGroup $record) => '#')
                    ->visible(fn(TeacherGroup $record) => false),
            ])
            ->bulkActions([]);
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

    public static function getEloquentQuery(): Builder
    {
        $studentId = Auth::id();
        return parent::getEloquentQuery()
            ->whereHas('enrollments', function (Builder $query) use ($studentId) {
                $query->where('student_id', $studentId)
                    ->where('status', 'confirmed');
            })
            ->orderBy('class_start_time', 'desc');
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
            'index' => Pages\ListCompletedClasses::route('/'),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.completed_classes');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.completed_classes');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.completed_class');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.completed_classes');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.completed_classes');
    }
}
