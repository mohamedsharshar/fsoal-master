<?php

namespace Modules\Parent\Filament\Resources\ParentProfileResource\Pages;

use Modules\Parent\Filament\Resources\ParentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateParentProfile extends CreateRecord
{
    protected static string $resource = ParentProfileResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {

        return $data;
    }
}
