<?php

namespace Modules\Student\Filament\Resources\QuizAssignmentResource\Pages;

use Modules\Student\Filament\Resources\QuizAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewQuizAssignment extends ViewRecord
{
    protected static string $resource = QuizAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
