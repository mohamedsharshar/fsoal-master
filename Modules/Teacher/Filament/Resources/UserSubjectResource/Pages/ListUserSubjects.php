<?php

namespace Modules\Teacher\Filament\Resources\UserSubjectResource\Pages;

use Modules\Teacher\Filament\Resources\UserSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserSubjects extends ListRecords
{
    protected static string $resource = UserSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
