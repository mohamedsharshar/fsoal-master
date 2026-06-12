<?php

namespace Modules\Parent\Filament\Resources\ChildrenClassResource\Pages;

use Modules\Parent\Filament\Resources\ChildrenClassResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChildrenClass extends EditRecord
{
    protected static string $resource = ChildrenClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
