<?php

namespace Modules\Adminpanel\Filament\Widgets\WalletReports;

use App\Models\Transaction;
use App\Models\UserBalance;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Stats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('ms_lang.total_wallet_balances'), fn() => UserBalance::sum('balance_money'))
                ->description(__('ms_lang.total_balances_platform_wide'))
                ->descriptionIcon('heroicon-m-wallet', IconPosition::Before)
                ->color('primary'),

            Stat::make(__('ms_lang.prent_total_wallet_balances'), fn() => UserBalance::whereHas('user', fn($q) => $q->where('type', 'parent'))->sum('balance_money'))
                ->description(__('ms_lang.prent_total_wallet_balances_desc'))
                ->descriptionIcon('heroicon-m-wallet', IconPosition::Before)
                ->color('danger'),

            Stat::make(__('ms_lang.total_paid_teacher'), 
                    fn() => Transaction::whereHas('user', fn($q) => $q->
                        where('type', Transaction::TYPE_TEACHER_PAYMENT)
                        ->where('status', Transaction::STATUS_COMPLETED)
                    )->sum('amount')
                )
                ->description(__('ms_lang.total_paid_teacher'))
                ->descriptionIcon('heroicon-m-wallet', IconPosition::Before)
                ->color('success'),

            Stat::make(__('ms_lang.bonus_balance'), 
                    fn() => Transaction::whereHas('user', fn($q) => $q->
                        where('type', Transaction::TYPE_ADD_BONUS)
                        ->where('status', Transaction::STATUS_COMPLETED)
                    )->sum('amount')
                )
                ->description(__('ms_lang.total_bonus_desc'))
                ->descriptionIcon('heroicon-m-book-open', IconPosition::Before)
                ->color('warning'),
        ];
    }

    public function getChartData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Users Growth',
                    'data' => [5, 15, 25, 40, 60],
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        ];
    }
}
