<?php

namespace Modules\Adminpanel\Filament\Resources\PostCategoryResource\Pages;

use Modules\Adminpanel\Filament\Resources\PostCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePostCategory extends CreateRecord
{
    protected static string $resource = PostCategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = 'post';
        return $data;
    }
}
