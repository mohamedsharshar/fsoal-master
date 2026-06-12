<?php

namespace Modules\Student\Filament\Resources\StudentLessonPlanResource\Pages;

use Modules\Student\Filament\Resources\StudentLessonPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentLessonPlan extends EditRecord
{
    protected static string $resource = StudentLessonPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
