<?php

namespace App\Console\Commands;

use App\Ad;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Mail\AdExpiryReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckAdExpiry extends Command
{
    protected $signature = 'ads:check-expiry';
    protected $description = 'Update expired ads and send reminders for ads expiring in 5 days';

    public function handle()
    {
        $today = Carbon::today();
        \Log::channel('expiry-emails')->info("------ Expiry Email Started ------ $today");

        // Expire ads
        Ad::where('end_date', '<', $today)
            ->where('status', '!=', 3)
            ->update(['status' => 3]);

        // Ads expiring in 5 days
        $reminderFiveDays = $today->copy()->addDays(5);
        $reminderOneDay = $today->copy()->addDays(1);
        $adsExpiringSoon = Ad::select('id', 'extend_token', 'end_date', 'status', 'user_id', 'slug', 'sale_type', 'price', 'title')
            ->where(function ($query) use ($reminderFiveDays, $reminderOneDay) {
                $query->whereDate('end_date', $reminderFiveDays)
                    ->orWhereDate('end_date', $reminderOneDay);
            })->with('media_img')->get();
        foreach ($adsExpiringSoon as $ad) {
            $ad->extend_token = Str::random(40); // Or 60 if you want longer
            $ad->save();
        \Log::channel('expiry-emails')->info("------ before ------ $ad->feature_img");
        $ad->load('media_img');
        \Log::channel('expiry-emails')->info("------ after ------ $ad->feature_img");

            // if ($ad->user && $ad->user->email) {
            //     \Log::channel('expiry-emails')->info("Email sent to: " . $ad->user->email . " For Property : $ad->id");

            //     Mail::to($ad->user->email)
            //         ->send((new AdExpiryReminder($ad))->from(get_option('email_address'), get_option('site_name')));
            // }            
        }

        $this->info('Checked ads for expiry and sent reminders.');
        \Log::channel('expiry-emails')->info("------ Expiry Email Ended ------ $today");
    }
}
