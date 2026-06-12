<?php

namespace Modules\Adminpanel\Filament\Resources\LessonResource\Pages;

use Modules\Adminpanel\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLesson extends CreateRecord
{
    protected static string $resource = LessonResource::class;

    public static function canCreate(): bool
{
    return false;
}
}
