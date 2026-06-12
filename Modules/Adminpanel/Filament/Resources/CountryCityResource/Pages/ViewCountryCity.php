<?php

namespace Modules\Adminpanel\Filament\Resources\CountryCityResource\Pages;

use Modules\Adminpanel\Filament\Resources\CountryCityResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCountryCity extends ViewRecord
{
    protected static string $resource = CountryCityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
