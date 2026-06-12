<?php

namespace Modules\Teacher\Filament\Resources\DeleteAccountResource\Pages;

use Modules\Teacher\Filament\Resources\DeleteAccountResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeleteAccount extends EditRecord
{
    protected static string $resource = DeleteAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
