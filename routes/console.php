<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

app(Schedule::class)->command('ads:check-expiry')->everyMinute();
app(Schedule::class)->command('ads:save-search-alert')->dailyAt('08:00');


app(Schedule::class)->command('cronjob:test')->everyMinute(); //For testing purpose
app(Schedule::class)->command('cron:test')->everyMinute();


// Optional CLI command for fun
Artisan::command('inspire', function () {
    $this->comment(\Illuminate\Foundation\Inspiring::quote());
})->purpose('Display an inspiring quote');



