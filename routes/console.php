<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:process-rewards-expiry')
    ->dailyAt('00:00')
    ->timezone('Africa/Cairo')
    ->withoutOverlapping()
    ->runInBackground();;
