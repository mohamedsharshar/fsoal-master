<?php

namespace Modules\Adminpanel\Filament\Resources\SeniorityResource\Pages;

use Modules\Adminpanel\Filament\Resources\SeniorityResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSeniority extends ViewRecord
{
    protected static string $resource = SeniorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
