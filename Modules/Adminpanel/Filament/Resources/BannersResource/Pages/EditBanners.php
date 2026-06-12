<?php

namespace Modules\Adminpanel\Filament\Resources\BannersResource\Pages;

use Modules\Adminpanel\Filament\Resources\BannersResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBanners extends EditRecord
{
    protected static string $resource = BannersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
