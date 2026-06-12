<?php

namespace Modules\Student\Filament\Resources\StudentLessonPlanResource\Pages;

use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserBalance;
use Modules\Student\Filament\Resources\StudentLessonPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\Student\Filament\Resources\StudentLessonPlanResource\Widgets\StudentNextClassGroup;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource;

class ListStudentLessonPlans extends ListRecords
{
    protected static string $resource = StudentLessonPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('ms_lang.all'))
                ->modifyQueryUsing(fn(Builder $query) => $query),
            'coming' => Tab::make(__('ms_lang.upcoming'))
                ->modifyQueryUsing(function(Builder $query) {
                    return $query->where('status', 'published')
                        ->whereDate('class_start_time', '>=', now());
                }),
            'completed' => Tab::make(__('ms_lang.completed'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'completed')),
            'cancelled' => Tab::make(__('ms_lang.cancelled'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'cancelled')),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            StudentNextClassGroup::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    public function cancelPrivateLesson(TeacherGroup $record)
    {

        if (
            $record->enrollment->first()->student_id != Auth::id()
            || now() > parseDate($record->class_start_time)->subMinutes(60)
        ) {
            return;
        }

        $studentBalance = Auth::user()->balance()->firstOrCreate();
        $teacherBalance = UserBalance::where('user_id', $record->teacher_id)->firstOrCreate();

        $transaction = Transaction::create([
            'from_user_id' => $record->teacher_id,
            'to_user_id' => Auth::id(),
            'amount' => $record->price_per_student,
            'type' => Transaction::TYPE_CANCEL_CLASS,
            'lesson_id' => $record->id,
            'description' => 'استرجاع مبلغ حصة ملغاة: ' . $record->title,
            'status' => Transaction::STATUS_IN_PROGRESS,
        ]);

        try {
            $studentBalance->balance_money += $record->price_per_student;
            $teacherBalance->balance_money -= $record->price_per_student;

            $transaction->update([
                'status' => Transaction::STATUS_COMPLETED,
                'updated_at' => now(),
            ]);
        } catch (\Throwable $th) {
            $transaction->update([
                'status' => Transaction::STATUS_FAILED,
                'updated_at' => now(),
            ]);

            return;
        }

        $record->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => Auth::id(),
        ]);
    }
}
