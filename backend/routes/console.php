<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Outreach: shared-hosting friendly queue processing — the scheduler cron
| (schedule:run every minute) drains the database queue, no daemon needed.
*/
Schedule::command('queue:work --stop-when-empty --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('outreach:followups')
    ->dailyAt('09:00')
    ->withoutOverlapping();
