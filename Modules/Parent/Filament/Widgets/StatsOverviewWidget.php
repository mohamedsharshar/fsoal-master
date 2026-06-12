<?php

namespace Modules\Parent\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('إجمالي الساعات', '12 ساعة')
                ->description('هذا الشهر')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('متوسط الحضور', '85%')
                ->description('من الجلسات')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
                
            Stat::make('الواجبات المكتملة', '9 من 10')
                ->description('هذا الشهر')
                ->descriptionIcon('heroicon-m-document-check')
                ->color('warning'),
                
            Stat::make('التقييم العام', '4.5/5')
                ->description('من المدرسين')
                ->descriptionIcon('heroicon-m-star')
                ->color('success'),
        ];
    }
}