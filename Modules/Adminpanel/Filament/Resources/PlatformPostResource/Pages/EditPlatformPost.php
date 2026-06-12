<?php

namespace Modules\Adminpanel\Filament\Resources\PlatformPostResource\Pages;

use Modules\Adminpanel\Filament\Resources\PlatformPostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlatformPost extends EditRecord
{
    protected static string $resource = PlatformPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
