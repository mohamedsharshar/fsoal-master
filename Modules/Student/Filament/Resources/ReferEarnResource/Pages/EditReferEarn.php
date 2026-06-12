<?php

namespace Modules\Student\Filament\Resources\ReferEarnResource\Pages;

use Modules\Student\Filament\Resources\ReferEarnResource;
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
