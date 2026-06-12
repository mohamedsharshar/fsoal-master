<?php

namespace Modules\Admin\Filament\Resources\SkillsResource\Pages;

use Modules\Admin\Filament\Resources\SkillsResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSkills extends ManageRecords
{
    protected static string $resource = SkillsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
