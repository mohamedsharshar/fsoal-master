<?php

namespace Modules\Parent\Filament\Resources\ChildrenPrivateClassResource\Pages;

use Modules\Parent\Filament\Resources\ChildrenPrivateClassResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChildrenPrivateClass extends EditRecord
{
    protected static string $resource = ChildrenPrivateClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
