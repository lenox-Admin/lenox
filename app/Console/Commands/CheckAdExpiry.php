<?php

namespace App\Console\Commands;

use App\Ad;
use App\Mail\AdExpiryReminder;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckAdExpiry extends Command
{
    protected $signature = 'ads:check-expiry';

    protected $description = 'Update expired ads and send reminders for ads expiring in 5 days';

    public function handle(): void
    {
        $today = Carbon::today();
        \Log::channel('expiry-emails')->info("------ Expiry Email Started ------ $today");

        // Step 1: Expire past-due ads
        Ad::where('end_date', '<', $today)
            ->where('status', '!=', 3)
            ->update(['status' => 3]);

        // Step 2: Reminder Rules
        $reminderRules = [
            'residential_sale' => 30,
            'residential_rental' => 15,
            'commercial_rental' => 30,
            'commercial_sale' => 60,
        ];

        foreach ($reminderRules as $category => $daysBeforeExpiry) {
            $ads = Ad::where('category', $category)
                ->where('status', '!=', 3)
                ->whereDate('end_date', '>=', $today)
                ->with('user', 'media_img')
                ->get()
                ->filter(function ($ad) use ($today, $daysBeforeExpiry) {
                    $daysLeft = Carbon::parse($ad->end_date)->diffInDays($today);
                    return $daysLeft <= $daysBeforeExpiry && $daysLeft % 7 === 0;
                });

            foreach ($ads as $ad) {
                $ad->extend_token = Str::random(40);
                $ad->save();

                if ($ad->user && $ad->user->email) {
                    \Log::channel('expiry-emails')->info('Email sent to: '.$ad->user->email." For Property : $ad->id");

                    Mail::to($ad->user->email)
                        ->send((new AdExpiryReminder($ad))->from(get_option('email_address'), get_option('site_name')));
                }
            }
        }

        $this->info('Checked ads for expiry and sent reminders.');
        \Log::channel('expiry-emails')->info("------ Expiry Email Ended ------ $today");
    }
}
