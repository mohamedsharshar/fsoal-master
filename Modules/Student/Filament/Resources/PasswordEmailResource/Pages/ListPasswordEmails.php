<?php

namespace Modules\Student\Filament\Resources\PasswordEmailResource\Pages;

use Modules\Student\Filament\Resources\PasswordEmailResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPasswordEmails extends ListRecords
{
    protected static string $resource = PasswordEmailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
