<?php

namespace Modules\Student\Filament\Resources\StudentLessonPlanResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Student\Filament\Resources\StudentLessonPlanResource;

class ViewStudentLessonPlan extends ViewRecord
{
    protected static string $resource = StudentLessonPlanResource::class;

    protected static ?string $title = 'تفاصيل الكورس';

    protected function getHeaderWidgets(): array
    {
        return [];
    }

    protected function getFormSchema(): array
    {
        return [
            \Filament\Forms\Components\ViewField::make('custom_card')
                ->view('student::filament.class-package.class-card-view')
                ->data(['record' => $this->record]),
        ];
    }
}
