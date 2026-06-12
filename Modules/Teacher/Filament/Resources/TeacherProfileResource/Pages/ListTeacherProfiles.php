<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\Pages;

use Modules\Teacher\Filament\Resources\TeacherProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTeacherProfiles extends ListRecords
{
    protected static string $resource = TeacherProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
