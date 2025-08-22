<?php

namespace App\Console\Commands;

use App\SaveSearch;
use App\Services\SearchService;
use Illuminate\Console\Command;

class CheckSavedSearchAlert extends Command
{
    protected $signature = 'ads:save-search-alert';

    protected $description = 'Check Saved Search Alert Daily and send alert notification to user';

    public function handle(): void
    {
        try {
            $builder = SaveSearch::join('users', 'save_search.user_id', '=', 'users.id')
                ->where('save_search.alert', 'daily')
                ->where('users.active_status', '1')  // Only active users
                ->where('users.is_email_verified', '1')  // Only verified email users
                ->whereNotNull('users.email')  // Ensure email exists
                ->whereNotNull('save_search.query_param')  // Ensure query_param exists
                ->select('users.email', 'save_search.*')
                ->orderBy('users.id');
            $builder->chunk(100, function ($savedSearches) use (&$html) {
                $grouped = $savedSearches->groupBy('email');
                foreach ($grouped as $email => $searches) {
                    foreach ($searches as $searcheItem) {
                        SearchService::processRecentPropertiesEmailOnSaveSearches($searcheItem);
                    }
                }
            });
        } catch (Exception $e) {
            \Log::channel('saveSearchEmails')->error($e);
            $this->error('Something went wrong! Please check logs.');
        }

        $this->info('Saved search properties emails are sent!');
    }
}
