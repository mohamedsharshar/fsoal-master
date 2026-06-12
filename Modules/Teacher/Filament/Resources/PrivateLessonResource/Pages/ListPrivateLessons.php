<?php

namespace Modules\Teacher\Filament\Resources\PrivateLessonResource\Pages;

use Modules\Teacher\Filament\Resources\PrivateLessonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Modules\Teacher\Filament\Resources\PrivateLessonResource\Widgets\TeacherNextSession;

class ListPrivateLessons extends ListRecords
{
    protected static string $resource = PrivateLessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TeacherNextSession::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

}
