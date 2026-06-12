<?php

namespace Modules\Teacher\Filament\Resources\AssignedQuizzesResource\Pages;

use Modules\Teacher\Filament\Resources\AssignedQuizzesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAssignedQuizzes extends EditRecord
{
    protected static string $resource = AssignedQuizzesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
