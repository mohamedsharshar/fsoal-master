<?php

namespace Modules\Teacher\Filament\Clusters;

use Filament\Clusters\Cluster;
use Modules\Teacher\Filament\Widgets\ProfileProgressWidget;

class Settings extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function shouldRegister(): bool
    {
        return false;
    }

    // public static function getWidgets(): array
    // {
    //     return [
    //         ProfileProgressWidget::class,
    //     ];
    // }
    public static function getDefaultWidgetsColumnSpan(): int | array
    {
        return 2; // full width (or adjust as needed)
    }

    public static function getLabel(): string
    {
        return __('ms_lang.settings');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.settings');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.settings');
    }

    public function getTitle(): string
    {
        return __('ms_lang.settings');
    }
    public static function getClusterBreadcrumb(): string
    {
        return __('ms_lang.settings');
    }
}
