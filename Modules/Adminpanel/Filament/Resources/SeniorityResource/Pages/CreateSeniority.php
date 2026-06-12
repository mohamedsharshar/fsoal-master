<?php

namespace Modules\Adminpanel\Filament\Resources\SeniorityResource\Pages;

use Modules\Adminpanel\Filament\Resources\SeniorityResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSeniority extends CreateRecord
{
    protected static string $resource = SeniorityResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }
}
