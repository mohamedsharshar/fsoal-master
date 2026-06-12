<?php

namespace Modules\Parent\Filament\Clusters;

use Filament\Clusters\Cluster;

class Settings extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    public static function getDefaultWidgetsColumnSpan(): int | array
    {
        return 2; // full width (or adjust as needed)
    }

    public static function getLabel(): string
    {
        return __('ms_lang.account_settings1');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.account_settings1');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.account_settings1');
    }

    public function getTitle(): string
    {
        return __('ms_lang.account_settings1');
    }
      public static function getClusterBreadcrumb(): string
    {
        return __('ms_lang.account_settings1');
    }
}
