<?php

namespace Modules\Adminpanel\Filament\Resources\ContactUsResource\Pages;

use Modules\Adminpanel\Filament\Resources\ContactUsResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewContactUs extends ViewRecord
{
    protected static string $resource = ContactUsResource::class;

    protected function getHeaderActions(): array
    {
        return [
             Actions\EditAction::make(),
        ];
    }
}
