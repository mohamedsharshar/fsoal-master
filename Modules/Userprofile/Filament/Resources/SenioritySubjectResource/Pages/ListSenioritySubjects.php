<?php

namespace Modules\Userprofile\Filament\Resources\SenioritySubjectResource\Pages;

use Modules\Userprofile\Filament\Resources\SenioritySubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSenioritySubjects extends ListRecords
{
    protected static string $resource = SenioritySubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
