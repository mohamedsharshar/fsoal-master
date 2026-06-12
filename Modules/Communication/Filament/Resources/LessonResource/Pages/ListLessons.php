<?php

namespace Modules\Communication\Filament\Resources\LessonResource\Pages;

use Modules\Communication\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLessons extends ListRecords
{
    protected static string $resource = LessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
             Actions\CreateAction::make(),
        ];
    }
}
