<?php

namespace Modules\Adminpanel\Filament\Resources\PostCategoryResource\Pages;

use Modules\Adminpanel\Filament\Resources\PostCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostCategory extends EditRecord
{
    protected static string $resource = PostCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['type'] = 'post';
        dd('sss');
        return $data;
    }
}
