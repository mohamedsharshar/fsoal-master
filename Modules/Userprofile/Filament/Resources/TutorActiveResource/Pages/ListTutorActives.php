<?php

namespace Modules\Userprofile\Filament\Resources\TutorActiveResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorActiveResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTutorActives extends ListRecords
{
    protected static string $resource = TutorActiveResource::class;

    protected function getHeaderActions(): array
    {
        return [
           Actions\CreateAction::make(),
        ];
    }
}
