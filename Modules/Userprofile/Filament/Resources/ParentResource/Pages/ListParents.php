<?php

namespace Modules\Userprofile\Filament\Resources\ParentResource\Pages;

use Filament\Pages\Actions\Action;
use Modules\Userprofile\Filament\Resources\ParentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Model;

class ListParents extends ListRecords
{
    protected static string $resource = ParentResource::class;



protected function getTableRecordUrl(Model $record): ?string
{
    return null; // 🚫 disables the clickable row
}


    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            
        ];
    }
}
