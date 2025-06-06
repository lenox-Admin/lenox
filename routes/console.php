<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


app(Schedule::class)->command('ads:check-expiry')->everyMinute();

// Optional CLI command for fun
Artisan::command('inspire', function () {
    $this->comment(\Illuminate\Foundation\Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ Cron Scheduling for Laravel 11
app(Schedule::class)->command('cron:test')->everyMinute();

//app(Schedule::class)->command('ads:check-expiry')->dailyAt('06:00');

app(Schedule::class)->command('ads:save-search-alert')->dailyAt('08:00');
