<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Ad;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdExpiryReminder;

class CheckAdExpiry extends Command
{
    protected $signature = 'ads:check-expiry';
    protected $description = 'Update expired ads and send reminders for ads expiring in 5 days';

    public function handle()
    {
        $today = Carbon::today();

        // Expire ads
        Ad::where('end_date', '<', $today)
            ->where('status', '!=', 3)
            ->update(['status' => 3]);

        // Ads expiring in 5 days
        $reminderDate = $today->copy()->addDays(5);
        $adsExpiringSoon = Ad::whereDate('end_date', $reminderDate)
            ->where('status', 1)
            ->get();

        foreach ($adsExpiringSoon as $ad) {
            if ($ad->user && $ad->user->email) {
                Mail::to($ad->user->email)
                ->from(get_option('email_address'), get_option('site_name'))
                ->send(new AdExpiryReminder($ad));
            }
        }

        $this->info('Checked ads for expiry and sent reminders.');
    }
}
