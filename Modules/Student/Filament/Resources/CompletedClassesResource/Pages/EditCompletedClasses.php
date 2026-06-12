<?php

namespace Modules\Student\Filament\Resources\CompletedClassesResource\Pages;

use Modules\Student\Filament\Resources\CompletedClassesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompletedClasses extends EditRecord
{
    protected static string $resource = CompletedClassesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
