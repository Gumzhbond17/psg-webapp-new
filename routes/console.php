<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Trigger the request data refresh command daily at 8:00 AM, server time
Schedule::command('app:request-data-refresh')->dailyAt('08:00');

// Trigger the app:heartbeat command every minute
Schedule::command('app:heartbeat')->everyMinute();