<?php

namespace Modules\Student\Filament\Resources\StudentLessonPlanResource\Pages;

use Modules\Student\Filament\Resources\StudentLessonPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentLessonPlan extends CreateRecord
{
    protected static string $resource = StudentLessonPlanResource::class;
}
