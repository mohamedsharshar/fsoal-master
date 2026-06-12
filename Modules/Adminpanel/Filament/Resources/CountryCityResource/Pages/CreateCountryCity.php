<?php

namespace Modules\Adminpanel\Filament\Resources\CountryCityResource\Pages;

use Modules\Adminpanel\Filament\Resources\CountryCityResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCountryCity extends CreateRecord
{
    protected static string $resource = CountryCityResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
