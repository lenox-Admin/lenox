<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestCron extends Command
{
    protected $signature = 'cron:test';

    protected $description = 'Test if cron job is working on live server';

    public function handle(): void
    {
        Log::info('✅ Laravel cron job executed successfully at '.now());
    }
}
