<?php

namespace Modules\Adminpanel\Filament\Resources\AllClassesResource\Pages;

use Modules\Adminpanel\Filament\Resources\AllClassesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAllClasses extends EditRecord
{
    protected static string $resource = AllClassesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
