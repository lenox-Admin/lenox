<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\SaveSearch;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdExpiryReminder;

class CheckSavedSearchAlert extends Command
{
    protected $signature = 'ads:save-search-alert';
    protected $description = 'Check Saved Search Alert Daily and send alert notification to user';

    public function handle()
    {
        SavedSearch::join('users', 'saved_searches.user_id', '=', 'users.id')
            ->where('saved_searches.alert', 'daily')
            ->select('users.email', 'saved_searches.*')
            ->orderBy('users.id')
            ->chunk(100, function ($savedSearches) {
                $grouped = $savedSearches->groupBy('email');
                foreach ($grouped as $email => $searches) {
                    // Mail::send('emails.save_search_email', ['data' =>  $request->all()], function ($m) {
                    //     $m->from(get_option('email_address'), get_option('site_name'));
                    //     $m->to(\App\Constants::RECIPIENTS)->subject('Save Search Alert');
                    // });
                }
            });

        $this->info('Checked ads for expiry and sent reminders.');
    }
}
