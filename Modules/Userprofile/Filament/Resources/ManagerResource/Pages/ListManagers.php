<?php

namespace Modules\Userprofile\Filament\Resources\ManagerResource\Pages;

use Modules\Userprofile\Filament\Resources\ManagerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManagers extends ListRecords
{
    protected static string $resource = ManagerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(__('ms_lang.add_manager')),
        ];
    }
}
