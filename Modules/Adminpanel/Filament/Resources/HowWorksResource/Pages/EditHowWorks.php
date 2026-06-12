<?php

namespace Modules\Adminpanel\Filament\Resources\HowWorksResource\Pages;

use Modules\Adminpanel\Filament\Resources\HowWorksResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHowWorks extends EditRecord
{
    protected static string $resource = HowWorksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
