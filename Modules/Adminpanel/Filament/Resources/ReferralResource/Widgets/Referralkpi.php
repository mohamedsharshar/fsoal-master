<?php

namespace Modules\Adminpanel\Filament\Resources\ReferralResource\Widgets;
 
use App\Models\Referrals;
use App\Models\Transaction;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Referralkpi extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
            Stat::make(__('ms_lang.referrers_total'), Referrals::select('referrer_id')->distinct()->count())
                // ->description(__('ms_lang.total_referrals_description'))
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),

            Stat::make(__('ms_lang.referred_users_total'), Referrals::select('referred_user_id')->distinct()->count())
                // ->description(__('ms_lang.total_referrals_description'))
                ->descriptionIcon('heroicon-o-link')
                ->color('primary'),

            Stat::make(__('ms_lang.total_earned_amount'), Transaction::where('type', Transaction::TYPE_REFERRAL_EARN)->sum('amount'))
                // ->description(__('ms_lang.total_referrals_description'))
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),

            Stat::make(__('ms_lang.expired rewards'), Transaction::where('type', Transaction::TYPE_REFERRAL_EARN)->sum('amount'))
                // ->description(__('ms_lang.total_referrals_description'))
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),

        ];
    }
}
