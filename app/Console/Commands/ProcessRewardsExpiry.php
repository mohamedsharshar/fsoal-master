<?php

namespace App\Console\Commands;

use App\Models\Referrals;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Auth\Emails\ReferralEarnNotification;

class ProcessRewardsExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-rewards-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting rewards expiry process: ' . now());

        $now = Carbon::now();
        $tz = config('app.timezone'); // or force 'Africa/Cairo'

        // 1) 3-day reminders: rewards whose expires_at falls on (today + 3 days)
        $start = Carbon::now()->addDays(3)->startOfDay();
        $end   = Carbon::now()->addDays(3)->endOfDay();

        Referrals::whereNotNull('expires_at')
            ->whereNot('status', Referrals::STATUS_USED)
            ->whereNot('status', Referrals::STATUS_EXPIRED)
            ->whereNull('reminded_at')   
            ->whereBetween('expires_at', [$start, $end])
            ->chunkById(100, function ($rewards) use ($now) {
                foreach ($rewards as $reward) {
                    $reward->user->notify(new ReferralEarnNotification($reward, '3days'));
                    $reward->update(['reminded_at' => Carbon::now()]);
                }
            });

        $todayStart = Carbon::now()->startOfDay();
        $todayEnd   = Carbon::now()->endOfDay();

        Referrals::whereNotNull('expires_at')
            ->whereNull('used_at')
            ->whereNot('status', Referrals::STATUS_EXPIRED)
            ->whereNot('status', Referrals::STATUS_USED)
            ->whereBetween('expires_at', [$todayStart->copy()->subDays(30), $todayEnd])
            ->chunkById(100, function ($rewards) {
                foreach ($rewards as $reward) {
                    $reward->update([
                        'status' => Referrals::STATUS_EXPIRED,
                    ]);

                    // notify user (queued)
                    $reward->user->notify(new ReferralEarnNotification($reward, '1day'));
                }
            });

        $this->info('Rewards expiry process finished: ' . now());
        return 0;
    }
}
