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
    protected $description = 'Update expired ads and send reminders for ads nearing expiry';

    public function handle(): void
    {
        $today = Carbon::today();
        \Log::channel('expiry-emails')->info("------ Expiry Email Started ------ {$today}");

        // Step 1: Expire past-due ads
        $expiredCount = Ad::where('end_date', '<', $today)
            ->where('status', '!=', 3)
            ->update(['status' => 3]);

        if ($expiredCount > 0) {
            \Log::channel('expiry-emails')->info("Expired {$expiredCount} ads.");
        }

        // Step 2: Reminder Rules
        $reminderRules = [
            'residential_sale'   => 30,
            'residential_rental' => 15,
            'commercial_rental'  => 30,
            'commercial_sale'    => 60,
        ];

        foreach ($reminderRules as $category => $daysBeforeExpiry) {
            $ads = Ad::where('category', $category)
                ->where('status', 1) // only active ads
                ->whereDate('end_date', '>=', $today)
                ->with(['user', 'media_img'])
                ->get()
                ->filter(function ($ad) use ($today, $daysBeforeExpiry) {
                    // Always cast to int to avoid float/double issue
                    $endDate = Carbon::parse($ad->end_date);
                    $daysLeft = (int) $today->diffInDays($endDate, false);

                    // Only send reminders if the ad is within the reminder window
                    if ($daysLeft < 0 || $daysLeft > (int)$daysBeforeExpiry) {
                        return false;
                    }

                    // First reminder at the threshold, then every 7 days after, until expiry
                    if ($daysLeft === (int)$daysBeforeExpiry) {
                        return true;
                    }

                    // Weekly reminders after the first, but only within the window
                    return ($daysLeft < (int)$daysBeforeExpiry) && ($daysLeft % 7 === 0);
                });

            foreach ($ads as $ad) {
                \Log::channel('expiry-emails')
                    ->info("Reminder email queued to: {$ad->user->email} | Property ID: {$ad->id}");

                if (empty($ad->extend_token)) {
                    $ad->extend_token = Str::random(40);
                    $ad->save();
                }

                if ($ad->user && $ad->user->email) {

                    Mail::to($ad->user->email)
                        ->send(
                            (new AdExpiryReminder($ad))
                                ->from(get_option('email_address'), get_option('site_name'))
                        );
                }
            }
        }

        $this->info('Checked ads for expiry and sent reminders.');
        \Log::channel('expiry-emails')->info("------ Expiry Email Ended ------ {$today}");
    }
}
