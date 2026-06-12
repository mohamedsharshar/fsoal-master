<?php

namespace Modules\Adminpanel\Filament\Resources\SeniorityResource\Pages;

use Modules\Adminpanel\Filament\Resources\SeniorityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSeniorities extends ListRecords
{
    protected static string $resource = SeniorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
