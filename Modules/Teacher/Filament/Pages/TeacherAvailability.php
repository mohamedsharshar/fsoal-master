<?php

namespace Modules\Teacher\Filament\Pages;

use Filament\Pages\Page;
use Modules\Teacher\Filament\Widgets\CalendarWidget;
use Modules\Teacher\Filament\Widgets\CalendarLegendWidget;

class TeacherAvailability extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.teacher.filament.pages.teacher-availability';

    public function getHeaderWidgets(): array
    {
        return [
            CalendarWidget::class,
            CalendarLegendWidget::class,
        ];
    }

    public function getHeading(): string
    {
        return '';
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.calendar');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }
}
