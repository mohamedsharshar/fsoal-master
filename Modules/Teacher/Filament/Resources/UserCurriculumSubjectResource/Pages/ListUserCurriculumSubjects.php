<?php


namespace Modules\Teacher\Filament\Resources\UserCurriculumSubjectResource\Pages;

use App\Models\SenioritySubject;
use App\Models\TeacherSubjectPrice;
use App\Models\UserCurriculumSubject;
use Modules\Teacher\Filament\Resources\UserCurriculumSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListUserCurriculumSubjects extends ListRecords
{
    protected static string $resource = UserCurriculumSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->after(function () {
                    $user = Auth::user();
                    if ($user->seniority_id) {
                        $subjectsIds = UserCurriculumSubject::where('user_id', $user->id)->pluck('subject_id')->toArray();

                        $seniorities = SenioritySubject::where('seniority_id', $user->seniority_id)
                            ->whereIn('subject_id', $subjectsIds)
                            ->get();

                        $prices = $seniorities->map(function ($seniority) use ($user) {
                            return [
                                'teacher_id'   => $user->id,
                                'subject_id'   => $seniority->subject_id,
                                'hourly_rate'  => $seniority->price,
                            ];
                        })->toArray();

                        if ($prices) {
                            TeacherSubjectPrice::upsert(
                                $prices,
                                ['teacher_id', 'subject_id'],
                                ['hourly_rate']
                            );
                        }
                    }
                }),
        ];
    }
}
