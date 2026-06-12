<?php

namespace Modules\Userprofile\Filament\Resources\TutorBannedResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorBannedResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTutorBanned extends CreateRecord
{
    protected static string $resource = TutorBannedResource::class;

      protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }


    
}
