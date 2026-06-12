<?php

namespace Modules\Adminpanel\Filament\Resources\CountryCityResource\Pages;

use Modules\Adminpanel\Filament\Resources\CountryCityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCountryCity extends EditRecord
{
    protected static string $resource = CountryCityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
