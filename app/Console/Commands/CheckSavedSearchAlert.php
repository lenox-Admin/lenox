<?php

namespace App\Console\Commands;

use App\SaveSearch;
use App\Services\SearchService;
use Illuminate\Console\Command;

class CheckSavedSearchAlert extends Command
{
    protected $signature = 'ads:save-search-alert {--property-id= : Test notifications for a specific property ID}';

    protected $description = 'Check Saved Search Alert Daily and send alert notification to user. 
    Use --property-id to test a specific property.';

    public function handle(): void
    {
        // Check if testing a specific property
        $propertyId = $this->option('property-id');
        
        if ($propertyId)
        {
            $this->info("Testing saved search notifications for property ID: $propertyId");
            SearchService::processNewProperty($propertyId);
            $this->info('Test completed! Check saveSearchEmails log for detailed results.');
            return;
        }

        // Regular daily email processing
        try {
            $builder = SaveSearch::join('users', 'save_search.user_id', '=', 'users.id')
                ->where('save_search.alert', 'daily')
                // Only active users
                ->where('users.active_status', '1')
                // Only verified email users
                ->where('users.is_email_verified', '1')
                // Ensure email exists
                ->whereNotNull('users.email')
                // Ensure query_param exists
                ->whereNotNull('save_search.query_param')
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
