<?php

namespace Modules\Student\Filament\Resources\UserAddressResource\Pages;

use Modules\Student\Filament\Resources\UserAddressResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUserAddress extends CreateRecord
{
    protected static string $resource = UserAddressResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            $this->getResource()::getUrl() => $this->getResource()::getBreadcrumb(),
            $this->getBreadcrumb(),
        ];
    }
    
}
