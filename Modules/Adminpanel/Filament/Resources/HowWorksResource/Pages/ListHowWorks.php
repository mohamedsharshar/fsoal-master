<?php

namespace Modules\Adminpanel\Filament\Resources\HowWorksResource\Pages;

use Modules\Adminpanel\Filament\Resources\HowWorksResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHowWorks extends ListRecords
{
    protected static string $resource = HowWorksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
