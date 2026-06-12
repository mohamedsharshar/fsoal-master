<?php

namespace Modules\Adminpanel\Filament\Resources\ServicesResource\Pages;

use Modules\Adminpanel\Filament\Resources\ServicesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateServices extends CreateRecord
{
    protected static string $resource = ServicesResource::class;
          protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
