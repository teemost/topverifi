<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily Christmas sale reminder: checks every 5 minutes, sends in batches after the set time.
Schedule::command('xmas:daily-email')->everyFiveMinutes()->withoutOverlapping(30);
