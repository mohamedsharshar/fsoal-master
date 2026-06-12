<?php

namespace Modules\Userprofile\Filament\Resources\SenioritySubjectResource\Pages;

use Modules\Userprofile\Filament\Resources\SenioritySubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSenioritySubject extends ViewRecord
{
    protected static string $resource = SenioritySubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
