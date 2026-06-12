<?php

namespace Modules\Userprofile\Filament\Resources\SenioritySubjectResource\Pages;

use Modules\Userprofile\Filament\Resources\SenioritySubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSenioritySubject extends EditRecord
{
    protected static string $resource = SenioritySubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
