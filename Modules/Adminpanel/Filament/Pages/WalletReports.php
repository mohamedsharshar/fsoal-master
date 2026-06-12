<?php

namespace Modules\Adminpanel\Filament\Pages;

use Filament\Pages\Page;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Adminpanel\Filament\Widgets\WalletReports\Stats;
use Modules\Adminpanel\Filament\Widgets\WalletReports\TopUpsChart;
use App\Models\Transaction;
use App\Models\UserBalance;
use Filament\Support\Enums\IconPosition;
use Modules\Adminpanel\Filament\Widgets\WalletReports\SessionPayments;
use Modules\Adminpanel\Filament\Widgets\WalletReports\TopParentWalletTable;
use Modules\Adminpanel\Filament\Widgets\WalletReports\TopTeacherEarningTable;

class WalletReports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.adminpanel.filament.pages.wallet-reports';

    public function getHeaderWidgets(): array
    {
        return [
            Stats::class,
            // TopUpsChart::class,
            SessionPayments::class,
            TopParentWalletTable::class,
            TopTeacherEarningTable::class,
            // Refunds::class,
            // Payouts::class,
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Financial Management');
    }
    public static function getLabel(): string
    {
        return __('ms_lang.wallets_balances');
    }
    public static function getPluralLabel(): string
    {
        return __('ms_lang.wallets_balances');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.wallet_reports');
    }
}
