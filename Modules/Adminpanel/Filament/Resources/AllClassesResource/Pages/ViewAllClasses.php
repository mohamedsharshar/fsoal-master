<?php

namespace Modules\Adminpanel\Filament\Resources\AllClassesResource\Pages;

use App\Models\Transaction;
use App\Models\User;
use App\Models\UserBalance;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;
use Modules\Adminpanel\Filament\Resources\AllClassesResource;
use Modules\Auth\Emails\ClassCancellationMail;
use Illuminate\Support\Facades\Mail;

class ViewAllClasses extends ViewRecord
{
    protected static string $resource = AllClassesResource::class;

    protected function getHeaderActions(): array
    {
        $teacher = User::find($this->getRecord()->teacher_id);
        $record = $this->getRecord();
        return [
            Action::make('join_session')
                ->label(__('ms_lang.join_session_mentor_mode'))
                ->color('success')
                ->icon('heroicon-o-arrow-right-circle')
                ->visible(fn() => $this->record->status === 'published' && $this->record->class_start_time <= now())
                ->action(function () {
                    Notification::make()
                        ->title(__('ms_lang.joining_session'))
                        ->body(__('ms_lang.joining_as_mentor_observer'))
                        ->success()
                        ->send();
                }),

            Action::make('change_status')
                ->label(__('ms_lang.change_status'))
                ->icon('heroicon-o-arrow-path')
                ->modalContent(fn() => view('teacher::filament.modals.teacher-summary', [
                    'record' => $teacher,
                ]))
                ->form([
                    Forms\Components\Grid::make(2)
                        ->schema([
                            TextInput::make('price_per_student')
                                ->numeric()
                                ->label(__('ms_lang.price'))
                                ->required()
                                ->default(fn() => $record->price_per_student)
                                ->minValue(0),
                            Select::make('status')
                                ->label(__('ms_lang.new_status'))
                                ->options([
                                    'draft' => __('ms_lang.draft'),
                                    'pending' => __("ms_lang.pending_review"),
                                    'published' => __('ms_lang.published'),
                                    'cancelled' => __('ms_lang.cancelled'),
                                ])
                                ->default(fn() => $record->status)
                                ->searchable()
                                ->preload()
                                ->required(),
                        ]),
                    Textarea::make('reason')
                        ->label(__('ms_lang.reason_status_change'))
                        ->maxLength(500)
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    $oldStatus = $this->record->status;
                    $this->record->update([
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
                ->visible(fn() => $this->record->status !== 'completed'),

            Action::make('cancel')
                ->label(__('ms_lang.cancel_class'))
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->visible(fn() => in_array($this->record->status, ['published', 'upcoming']) && $this->record->class_start_time > now())
                ->form([
                    Textarea::make('cancellation_reason')
                        ->label(__('ms_lang.cancellation_reason'))
                        ->placeholder(__('ms_lang.optional_cancellation_reason'))
                        ->maxLength(500)
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    try {
                        DB::transaction(function () use ($data) {
                            $this->record->update([
                                'status' => 'cancelled',
                                'cancellation_reason' => $data['cancellation_reason'] ?? null,
                                'cancelled_at' => now(),
                                'cancelled_by' => auth()->id(),
                            ]);

                            $enrollments = $this->record->enrollments()->get();

                            if ($enrollments->count() > 0) {
                                foreach ($enrollments as $enrollment) {
                                    $this->refundToStudent($enrollment);
                                    $this->sendCancellationNotification($enrollment->student, $this->record);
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
                }),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('ms_lang.class_info'))
                    ->schema([
                        ImageEntry::make('banner_path')
                            ->label('')
                            ->width('100%')
                            ->height('200px')
                            ->extraAttributes(['style' => 'object-fit: cover;']),

                        Grid::make(3)
                            ->schema([
                                TextEntry::make('title')
                                    ->label(__('ms_lang.title'))
                                    ->columnSpan(2),

                                TextEntry::make('status')
                                    ->label(__('ms_lang.status'))
                                    ->badge()
                                    ->color(fn($state) => match ($state) {
                                        'draft' => 'warning',
                                        'published' => 'success',
                                        'upcoming' => 'primary',
                                        'cancelled' => 'danger',
                                        'completed' => 'gray',
                                        default => 'secondary',
                                    })
                                    ->formatStateUsing(fn($state) => __("ms_lang.{$state}")),

                                TextEntry::make('teacher.name')
                                    ->label(__('ms_lang.teacher')),

                                TextEntry::make('subject.name')
                                    ->label(__('ms_lang.subject')),

                                TextEntry::make('gradeLevel.name')
                                    ->label(__('ms_lang.grade_level')),

                                TextEntry::make('language')
                                    ->label(__('ms_lang.language'))
                                    ->formatStateUsing(fn($state) => $state == 'en' ? __('ms_lang.english') : __('ms_lang.arabic')),

                                TextEntry::make('price_per_student')
                                    ->label(__('ms_lang.price_per_student'))
                                    ->money('SAR')
                                    ->default(fn() => __('ms_lang.Unkonw')),

                                TextEntry::make('max_students')
                                    ->label(__('ms_lang.capacity'))
                                    ->formatStateUsing(fn($record) => ($record->enrollments_count ?: '0') . ' / ' . ($record->max_students ?: '0')),

                                TextEntry::make('class_start_time')
                                    ->label(__('ms_lang.start_time'))
                                    ->dateTime('M j, Y g:i A')
                                    ->visible(fn($record) => $record->type != 'package'),

                                TextEntry::make('start_date')
                                    ->label(__('ms_lang.start_date'))
                                    ->visible(fn($record) => $record->type == 'package')
                                    ->formatStateUsing(fn($record) => parseDate($record->start_date)?->translatedFormat('d M - Y h:i:s A')),

                                TextEntry::make('end_date')
                                    ->label(__('ms_lang.end_date'))
                                    ->formatStateUsing(fn($record) => parseDate($record->end_date)?->translatedFormat('d M - Y h:i:s A')),

                                TextEntry::make('schdule')
                                    ->label(__('ms_lang.schedule'))
                                    ->state(function ($record) {
                                        $days = (array) $record->schedule_days;
                                        $time = $record->schedule_time;

                                        $daysLabel = $days ? implode(' / ', array_map(fn($v) => __("ms_lang.$v"), $days)) : __('ms_lang.select_days');
                                        $timeLabel = $time ?: __('ms_lang.select_time');

                                        return $days ? "$daysLabel - $timeLabel" : __('ms_lang.Unknown');
                                    })
                                    ->visible(fn($record) => $record->type == 'package'),

                                TextEntry::make('duration_minutes')
                                    ->label(__('ms_lang.duration'))
                                    ->formatStateUsing(fn($state) => $state . ' ' . __('ms_lang.minutes')),
                            ]),

                        TextEntry::make('short_description')
                            ->label(__('ms_lang.description'))
                            ->columnSpanFull()
                            ->html()
                            ->visible(fn($record) => !empty($record->short_description)),

                        Section::make(__('ms_lang.lesson_plan'))
                            ->relationship('lessonPlan')
                            // ->visible(fn($record) => dd($record))
                            ->visible(fn($record) => $record->type != 'package' && !empty($record->lessonPlan))
                            ->schema([
                                TextEntry::make('title')
                                    ->label(__('ms_lang.title'))
                                    ->size(TextEntry\TextEntrySize::Large),

                                TextEntry::make('objectives')
                                    ->label(__('ms_lang.learning_objectives'))
                                    ->html()
                                    ->columnSpanFull(),

                            ])
                            ->collapsible()
                            ->collapsed(false),

                    ]),

                Section::make(__('ms_lang.units'))
                    ->visible(fn($record) => $record->type == 'package')
                    ->schema([
                        RepeatableEntry::make('units')
                            ->label('')
                            ->schema([
                                TextEntry::make('title')
                                    ->label(__('ms_lang.title')),

                                TextEntry::make('description')
                                    ->label(__('ms_lang.description'))
                                    ->html(),

                                RepeatableEntry::make('lesson_plans')
                                    ->label(__('ms_lang.lesson_plans'))
                                    ->schema([
                                        TextEntry::make('title')
                                            ->label(__('ms_lang.title')),
                                    ]),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(false),

                $this->getStatusSpecificSections(),
            ]);
    }

    protected function getStatusSpecificSections()
    {
        $status = $this->record->status;

        if ($status === 'draft') {
            return Section::make(__('ms_lang.draft_class_details'))
                ->description(__('ms_lang.draft_class_description'))
                ->schema([
                    TextEntry::make('created_at')
                        ->label(__('ms_lang.created_at'))
                        ->dateTime(),
                ]);
        }

        if ($status === 'published' || $status === 'upcoming') {
            return Group::make()
                ->schema([
                    Section::make(__('ms_lang.enrolled_students'))
                        ->schema([
                            TextEntry::make('enrollments_count')
                                ->label(__('ms_lang.total_enrolled'))
                                ->formatStateUsing(fn($record) => $record->enrollments_count . ' ' . __('ms_lang.students')),

                            TextEntry::make('enrollment_list')
                                ->label('')
                                ->state(fn() => $this->record->enrollments->pluck('student.name')->join(', '))
                                ->placeholder(__('ms_lang.no_students_enrolled'))
                                ->columnSpanFull(),
                        ]),
                ]);
        }

        if ($status === 'completed') {
            return Group::make()
                ->schema([
                    Section::make(__('ms_lang.session_results'))
                        ->schema([
                            TextEntry::make('attendance_count')
                                ->label(__('ms_lang.attendance'))
                                ->state(fn() => $this->record->enrollments()->where('attended', true)->count() . '/' . $this->record->enrollments_count),

                            TextEntry::make('average_rating')
                                ->label(__('ms_lang.average_rating'))
                                ->state(fn() => number_format($this->record->feedbacks()->avg('rating') ?? 0, 1))
                                ->placeholder(__('ms_lang.no_ratings_yet')),
                        ]),

                    Section::make(__('ms_lang.feedback'))
                        ->schema([
                            // Feedback entries would go here
                            TextEntry::make('feedback_count')
                                ->label(__('ms_lang.feedback_received'))
                                ->state(fn() => $this->record->feedbacks()->count() . ' ' . __('ms_lang.responses')),
                        ])
                        ->visible(fn() => $this->record->feedbacks()->count() > 0),
                ]);
        }

        if ($status === 'cancelled') {
            return Section::make(__('ms_lang.cancellation_details'))
                ->schema([
                    TextEntry::make('cancellation_reason')
                        ->label(__('ms_lang.cancellation_reason'))
                        ->placeholder(__('ms_lang.no_reason_provided')),

                    TextEntry::make('cancelled_by')
                        ->label(__('ms_lang.cancelled_by'))
                        ->state(fn() => $this->record->cancelled_by ? User::find($this->record->cancelled_by)->name : __('ms_lang.unknown')),

                    TextEntry::make('cancelled_at')
                        ->label(__('ms_lang.cancelled_at'))
                        ->dateTime(),
                ]);
        }

        return Section::make(__('ms_lang.additional_info'));
    }

    private function refundToStudent($enrollment)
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

    private function sendCancellationNotification($student, $class)
    {
        Mail::to($student->email)->send(new ClassCancellationMail($class, $student));
    }

    public function getHeading(): string|Htmlable
    {
        return $this->getRecord()->title;
    }

    public function getBreadCrumb(): string
    {
        return $this->getRecord()->title;
    }
}
