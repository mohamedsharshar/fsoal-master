<?php

namespace Modules\Userprofile\Filament\Resources\TutorBannedResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorBannedResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Model;

class ListTutorBanneds extends ListRecords
{
    protected static string $resource = TutorBannedResource::class;



protected function getTableRecordUrl(Model $record): ?string
{
    return null; // 🚫 disables the clickable row
}

    protected function getHeaderActions(): array
    {
        return [
          //  Actions\CreateAction::make(),
        ];
    }





    
}
