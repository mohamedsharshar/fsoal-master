<?php

namespace Modules\Teacher\Filament\Resources\DeleteAccountResource\Pages;

use Modules\Teacher\Filament\Resources\DeleteAccountResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeleteAccounts extends ListRecords
{
    protected static string $resource = DeleteAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
