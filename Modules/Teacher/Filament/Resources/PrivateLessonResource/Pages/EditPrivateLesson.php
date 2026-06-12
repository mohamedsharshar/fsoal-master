<?php

namespace Modules\Teacher\Filament\Resources\PrivateLessonResource\Pages;

use Modules\Teacher\Filament\Resources\PrivateLessonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPrivateLesson extends EditRecord
{
    protected static string $resource = PrivateLessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
