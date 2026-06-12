<?php

namespace Modules\Teacher\Filament\Resources\TeacherSkillResource\Pages;

use Modules\Teacher\Filament\Resources\TeacherSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTeacherSkills extends ListRecords
{
    protected static string $resource = TeacherSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
