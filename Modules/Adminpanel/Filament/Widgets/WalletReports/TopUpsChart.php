<?php

namespace Modules\Adminpanel\Filament\Widgets\WalletReports;

use App\Models\Transaction;
use App\Models\UserBalance;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TopUpsChart extends ChartWidget
{
    public function getType(): string
    {
        return 'line';
    }

    public function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => __('ms_lang. '),
                    'data' => [0, 10, 5, 2, 21, 32, 45, 74, 65, 45, 77, 89],
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }
}
