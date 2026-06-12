<?php

namespace Modules\Parent\Filament\Resources\ReferEarnResource\Pages;

use Modules\Parent\Filament\Resources\ReferEarnResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReferEarn extends EditRecord
{
    protected static string $resource = ReferEarnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
