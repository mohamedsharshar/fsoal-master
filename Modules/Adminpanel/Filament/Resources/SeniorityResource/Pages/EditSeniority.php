<?php

namespace Modules\Adminpanel\Filament\Resources\SeniorityResource\Pages;

use Modules\Adminpanel\Filament\Resources\SeniorityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSeniority extends EditRecord
{
    protected static string $resource = SeniorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
