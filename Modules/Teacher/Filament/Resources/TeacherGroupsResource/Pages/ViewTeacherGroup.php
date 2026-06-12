<?php

namespace Modules\Teacher\Filament\Resources\TeacherGroupsResource\Pages;

use App\Models\Notification;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserBalance;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Auth\Emails\ClassCancellationMail;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification as NotificationsNotification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ViewTeacherGroup extends ViewRecord
{
    protected static string $resource = TeacherGroupsResource::class;

    public function getTitle(): string|Htmlable
    {
        return $this->record->title;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->visible(fn () => $this->record->status !== 'completed' && $this->record->status !== 'cancelled'),
            Actions\Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->url(TeacherGroupsResource::getUrl('index')),
            Actions\Action::make('cancel')
                ->label(__('ms_lang.cancel_class'))
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading(__('ms_lang.cancel_class'))
                ->modalSubheading(__('ms_lang.are_you_sure_cancel_class'))
                ->form([
                    Textarea::make('cancellation_reason')
                        ->label(__('ms_lang.cancellation_reason'))
                        ->placeholder(__('ms_lang.optional_cancellation_reason'))
                        ->maxLength(500)
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    $this->cancelClass($data);
                })
                ->visible(fn() => $this->record->canBeCancelled() &&
                                $this->record->teacher_id === auth()->id()),
        ];
    }

    private function cancelClass(array $data)
    {
        if ($this->record->teacher_id !== auth()->id()) {
            NotificationsNotification::make()
                ->title(__('ms_lang.unauthorized_action'))
                ->body(__('ms_lang.only_assigned_teacher_can_cancel'))
                ->danger()
                ->send();
            return;
        }

        if ($this->record->class_start_time <= now()) {
            NotificationsNotification::make()
                ->title(__('ms_lang.cannot_cancel_class'))
                ->body(__('ms_lang.class_already_started_cannot_cancel'))
                ->danger()
                ->send();
            return;
        }

        if ($this->record->status === 'cancelled') {
            NotificationsNotification::make()
                ->title(__('ms_lang.class_already_cancelled'))
                ->body(__('ms_lang.class_already_cancelled_message'))
                ->warning()
                ->send();
            return;
        }

        try {
            DB::transaction(function () use ($data) {
                $this->record->update([
                    'status' => 'cancelled',
                    'cancellation_reason' => $data['cancellation_reason'] ?? null,
                    'cancelled_at' => now(),
                    'cancelled_by' => auth()->id(),
                ]);

                $enrollments = $this->record->enrollments()->where('status', 'active')->get();

                if ($enrollments->count() > 0) {
                    foreach ($enrollments as $enrollment) {
                        $this->refundToStudent($enrollment);

                        $this->sendCancellationNotification($enrollment->student, $this->record);
                    }

                    NotificationsNotification::make()
                        ->title(__('ms_lang.class_cancelled'))
                        ->body(__('ms_lang.class_cancelled_with_refunds', ['count' => $enrollments->count()]))
                        ->success()
                        ->send();
                } else {
                    NotificationsNotification::make()
                        ->title(__('ms_lang.class_cancelled'))
                        ->body(__('ms_lang.class_cancelled_no_students'))
                        ->success()
                        ->send();
                }
            });
        } catch (\Exception $e) {
            NotificationsNotification::make()
                ->title(__('ms_lang.error_cancelling_class'))
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    private function refundToStudent($enrollment)
    {
        try {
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
                'amount' => $enrollment->teacherGroup->price_per_student,
                'type' => 4,
                'lesson_id' => $enrollment->group_id,
                'description' => 'استرجاع مبلغ حصة ملغاة: ' . $enrollment->teacherGroup->title,
                'status' => 1,
            ]);

            $enrollment->update(['status' => 'cancelled']);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function sendCancellationNotification($student, $class)
    {
        try {
            Mail::to($student->email)->send(new ClassCancellationMail($class, $student));

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }


}
