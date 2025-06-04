<?php

/*
|--------------------------------------------------------------------------|Application Routes
|--------------------------------------------------------------------------
||Here is where you can register all of the routes for an application.|It's a breeze. Simply tell Laravel the URIs it should respond to|and give it the controller to call when that URI is requested.
|
*/

use App\Ad;
use App\Http\Controllers\ProfileController;

Route::get('buyer-information', 'HomeController@buyerInformation')->name('buyer_information');
Route::get('home-selling-tips', 'HomeController@sellerInformation')->name('home-selling-tips');
Route::get('what-is-my-home-worth', 'HomeController@homeWorth')->name('what_is_my_home_worth');
Route::get('real-estate-professionals', 'HomeController@realEstateProfessionals')->name('real_estate_professionals');
Route::get('/landlord-information', 'PagesController@landlordInformation');
Route::get('/tenant-information', 'PagesController@tenantInformation');
Route::get('/landlord-tenant-information', 'PagesController@landlordTenantInformation');
Route::get('/landlord-all-you-need-to-know', 'PagesController@landlordAll');

// Route::get('tenant-all-you-need-to-know', ['as' => 'tenant_all_you_need_to_know', 'uses'=>'HomeController@tenantAll']);
Route::get('/tenant-all-you-need-to-know', 'PagesController@tenantAll');
// Route::get('ri-city-and-town-info', ['as' => 'ri_city_and_town_info', 'uses'=>'HomeController@riCityTownInfo']);
// Route::get('ma-city-and-town-info', ['as' => 'ma_city_and_town_info', 'uses'=>'HomeController@maCityTownInfo']);
// Route::get('ri-eviction', ['as' => 'ri_eviction', 'uses'=>'HomeController@riEviction']);
// Route::get('ma-eviction', ['as' => 'ma_eviction', 'uses'=>'HomeController@maEviction']);
// Route::get('ri-free-leases-and-other-documents', ['as' => 'ri_free_leases_and_other_documents', 'uses'=>'HomeController@riDocuments']);
// Route::get('ma-free-leases-and-other-documents', ['as' => 'ma_free_leases_and_other_documents', 'uses'=>'HomeController@maDocuments']);
// Route::get('ri-lead-and-fire-law', ['as' => 'ri_lead_and_fire_law', 'uses'=>'HomeController@riLeadFire']);
// Route::get('ma-lead-and-fire-law', ['as' => 'ma_lead_and_fire_law', 'uses'=>'HomeController@maLeadFire']);
// Route::get('ri-links-to-local-laws', ['as' => 'ri_links_to_local_laws', 'uses'=>'HomeController@riLocalLaws']);
// Route::get('ma-links-to-local-laws', ['as' => 'ma_links_to_local_laws', 'uses'=>'HomeController@maLocalLaws']);
// Route::get('ri-screening-tools', ['as' => 'ri_screening_tools', 'uses'=>'HomeController@riScreeningTools']);
// Route::get('ma-screening-tools', ['as' => 'ma_screening_tools', 'uses'=>'HomeController@maScreeningTools']);
// Route::get('ri-utility-information', ['as' => 'ri_utility_information', 'uses'=>'HomeController@riUtilities']);
// Route::get('ma-utility-information', ['as' => 'ma_utility_information', 'uses'=>'HomeController@maUtilities']);
Route::get('/ri-lead-and-fire-law', 'PagesController@riLeadFire');
Route::get('/ma-lead-and-fire-law', 'PagesController@maLeadFire');
Route::get('/co-lead-and-fire-law', 'PagesController@coLeadFire');
Route::get('/ri-screening-tools', 'PagesController@riScreeningTools');
Route::get('/ma-screening-tools', 'PagesController@maScreeningTools');
Route::get('/co-screening-tools', 'PagesController@coScreeningTools');
Route::get('/ri-eviction', 'PagesController@riEviction');
Route::get('/ma-eviction', 'PagesController@maEviction');
Route::get('/co-eviction', 'PagesController@coEviction');
Route::get('/ri-city-and-town-info', 'PagesController@riCityTownInfo');
Route::get('/ma-city-and-town-info', 'PagesController@maCityTownInfo');
Route::get('/co-city-and-town-info', 'PagesController@coCityTownInfo');
Route::get('/ri-links-to-local-laws', 'PagesController@riLocalLaws');
Route::get('/ma-links-to-local-laws', 'PagesController@maLocalLaws');
Route::get('/co-links-to-local-laws', 'PagesController@coLocalLaws');
Route::get('/ri-utility-information', 'PagesController@riUtilities');
Route::get('/ma-utility-information', 'PagesController@maUtilities');
Route::get('/co-utility-information', 'PagesController@coUtilities');
Route::get('/ri-free-leases-and-other-documents', 'PagesController@riDocuments');
Route::get('/ma-free-leases-and-other-documents', 'PagesController@maDocuments');
Route::get('/co-free-leases-and-other-documents', 'PagesController@coDocuments');

Route::post('set-rating', 'UserController@setRating')->name('set-rating');
Route::get('ave-rating', 'UserController@aveRating')->name('ave-rating');
Route::get('load-more-ratings', 'UserController@loadMoreRatings')->name('load-more-ratings');

Route::get('/old-design', 'HomeController@index')->name('home-old');
Route::get('/', 'HomeController@indexNew')->name('home');

Route::get('advanced_search', 'AdsController@advanced_search')->name('advanced_search');

Auth::routes(['verify' => true]);

Route::get('register/verify/{token}', 'Auth\RegisterController@verify');

Route::get('sidebar', 'UserController@showSidebar');

Route::get('upload', 'UploadController@uploadForm');
Route::post('upload', 'UploadController@upload');

// Route::get('agent/{slug}', ['as'=>'agent_ad', 'uses' => 'UserController@agentAd']);
Route::get('agent/{user}', 'PagesController@agentAd')->name('agent_ad');
Route::get('professional/{slug}', 'UserController@profAd')->name('prof_ad');
Route::get('professional_backup/{slug}', 'UserController@profAdBkp')->name('prof_ad_backup');
Route::get('owner/{user}', 'PagesController@ownerAd')->name('owner_ad');
Route::get('shareagent/{user}', 'PagesController@shareAgentAd')->name('shareagent');

Route::get('pmc', 'HomeController@pmc')->name('pmc');

Route::get('LanguageSwitch/{lang}', 'HomeController@switchLang')->name('switch_language');

// Listing Page Routes

// Route::get('contact-us', ['as' => 'contact_us_page', 'uses'=>'HomeController@contactUs']);
Route::get('/contact-us', 'PagesController@contactUs')->name('contact_us');
Route::post('/contact-us', 'PagesController@contactUsPost');
Route::get('/reload-captcha', 'PagesController@reloadCaptcha')->name('reload_captcha');

// Route::get('about-us', ['as' => 'about_us_page', 'uses'=>'HomeController@aboutUs']);
Route::get('/about-us', 'PagesController@aboutUs');

Route::get('page/{slug}', 'PostController@showPage')->name('single_page');

Route::get('blog', 'PostController@blogIndex')->name('blog');
Route::get('blog/{slug}', 'PostController@blogSingle')->name('blog_single');
Route::get('blog/author/{id}', 'PostController@authorPosts')->name('author_blog_posts');

Route::get('new-listing', 'AdsController@newListing')->name('new-listing');
Route::get('real-estate-properties', 'AdsController@listing')->name('listing');
Route::get('search-results', 'SearchController@index')->name('search.results');
Route::get('residential-rentals', 'AdsController@resRentalListing')->name('resrentallisting');
Route::get('residential-sales', 'AdsController@resSaleListing')->name('ressalelisting');
Route::get('commercial-rentals', 'AdsController@commRentalListing')->name('commrentallisting');
Route::get('commercial-sales', 'AdsController@commSaleListing')->name('commsalelisting');
Route::get('real-estate-properties/land-sales', 'AdsController@landSaleListing')->name('landsalelisting');
Route::get('advlisting', 'AdsController@advlisting')->name('advlisting');
Route::get('search-listing', 'AdsController@searchListing')->name('search-listing');
Route::get('advanced-search', 'AdsController@search')->name('advanced-search');
Route::get('filter', 'AdsController@filter')->name('filter');
Route::get('pmclisting', 'AdsController@pmclisting')->name('pmc-listing');
Route::get('commlisting', 'AdsController@commlisting')->name('comm-listing');
Route::get('real-estate-old/{slug}', 'AdsController@singleAd')->name('old_single_ad');
Route::get('real-estate/{ad}', 'PropertyController@detailPage')->name('single_ad');
Route::get('embedded/{slug}', 'AdsController@embeddedAd')->name('embedded_ad');
// Route::get('real-estate/{category}', ['as' => 'real-estate', 'uses' => 'AdsController@catListing']);
Route::get('cat-listing', 'AdsController@catListing')->name('cat-listing');

// Service Page Routes

// Route::get('home-improvement', ['as' => 'homeimprovement', 'uses'=>'AdsController@homeimprovement']);

// Route::get('realestateagent', ['as' => 'realestateagent', 'uses'=>'AdsController@realestateagents']);
Route::get('/realestateagent', 'PagesController@realestateagent');
Route::get('{pageSlug}', 'PagesController@getUserListingPages')->name('users.listing')
    ->where('pageSlug', 'realestateagentlisting|brokerlisting|attorneylisting|inspectorlisting|agentlisting|photographerlisting|videographerlisting|appraiserlisting|alarmlistin|alarmlisting|appliancelisting|carpetlisting|drivewaylisting|electricianlisting|fencelisting|garagelisting|contractorlisting|gutterlisting|handymenlisting|theaterlisting|hvaclisting|landscapinglisting|movinglisting|paintinglisting|pestlisting|plumbinglisting|poollisting|roofinglisting|septiclisting|sidinglisting|tilelisting|windowlisting');
// Route::get('realestateagentlisting', ['as' => 'realestateagent-listing', 'uses'=>'AdsController@realestateagentlisting']);

Route::get('professionals', 'UserController@professionals')->name('professionals');
Route::get('professionallisting', 'UserController@professionallisting')->name('professional-listing');

// Route::get('appraisers', ['as' => 'appraisers', 'uses'=>'AdsController@appraisers']);
Route::get('/appraisers', 'PagesController@appraisers');
Route::get('/property-management', 'PagesController@propertymanagement');
Route::get('appraiserlisting', 'AdsController@appraiserlisting')->name('appraiser-listing');

// Route::get('home-improvement/alarm-companies', ['as' => 'alarms', 'uses'=>'AdsController@alarms']);
// Route::get('alarmlisting', ['as' => 'alarm-listing', 'uses'=>'AdsController@alarmlisting']);
// Route::get('home-improvement/appliance-repair', ['as' => 'appliances', 'uses'=>'AdsController@appliances']);
// Route::get('appliancelisting', ['as' => 'appliance-listing', 'uses'=>'AdsController@appliancelisting']);
// Route::get('home-improvement/carpet-install-cleaning', ['as' => 'carpets', 'uses'=>'AdsController@carpets']);
// Route::get('carpetlisting', ['as' => 'carpet-listing', 'uses'=>'AdsController@carpetlisting']);
// Route::get('home-improvement/driveway-paving-sealing', ['as' => 'driveways', 'uses'=>'AdsController@driveways']);
// Route::get('drivewaylisting', ['as' => 'driveway-listing', 'uses'=>'AdsController@drivewaylisting']);
// Route::get('home-improvement/electrical-contractors', ['as' => 'electricians', 'uses'=>'AdsController@electricians']);
// Route::get('electricianlisting', ['as' => 'electrician-listing', 'uses'=>'AdsController@electricianlisting']);
// Route::get('home-improvement/fencing-companies', ['as' => 'fences', 'uses'=>'AdsController@fences']);
// Route::get('fencelisting', ['as' => 'fence-listing', 'uses'=>'AdsController@fencelisting']);
// Route::get('home-improvement/garage-door-companies', ['as' => 'garages', 'uses'=>'AdsController@garages']);
// Route::get('garagelisting', ['as' => 'garage-listing', 'uses'=>'AdsController@garagelisting']);
// Route::get('home-improvement/general-contractors', ['as' => 'contractors', 'uses'=>'AdsController@contractors']);
// Route::get('contractorlisting', ['as' => 'contractor-listing', 'uses'=>'AdsController@contractorlisting']);
// Route::get('home-improvement/gutter-install-cleaning', ['as' => 'gutters', 'uses'=>'AdsController@gutters']);
// Route::get('gutterlisting', ['as' => 'gutter-listing', 'uses'=>'AdsController@gutterlisting']);
// Route::get('home-improvement/handyman', ['as' => 'handymen', 'uses'=>'AdsController@handymen']);
// Route::get('handymenlisting', ['as' => 'handymen-listing', 'uses'=>'AdsController@handymenlisting']);
// Route::get('home-improvement/home-theater', ['as' => 'theaters', 'uses'=>'AdsController@theaters']);
// Route::get('theaterlisting', ['as' => 'theater-listing', 'uses'=>'AdsController@theaterlisting']);
// Route::get('home-improvement/hvac-specialists', ['as' => 'hvac', 'uses'=>'AdsController@hvac']);
// Route::get('hvaclisting', ['as' => 'hvac-listing', 'uses'=>'AdsController@hvaclisting']);
// Route::get('home-improvement/landscaping-tree-service', ['as' => 'landscaping', 'uses'=>'AdsController@landscaping']);
// Route::get('landscapinglisting', ['as' => 'landscaping-listing', 'uses'=>'AdsController@landscapinglisting']);
// Route::get('home-improvement/moving-companies', ['as' => 'moving', 'uses'=>'AdsController@moving']);
// Route::get('movinglisting', ['as' => 'moving-listing', 'uses'=>'AdsController@movinglisting']);
Route::get('paving', 'AdsController@paving')->name('paving');
// Route::get('pavinglisting', ['as' => 'paving-listing', 'uses'=>'AdsController@pavinglisting']);
// Route::get('home-improvement/painting-companies', ['as' => 'painting', 'uses'=>'AdsController@painting']);
// Route::get('paintinglisting', ['as' => 'painting-listing', 'uses'=>'AdsController@paintinglisting']);
// Route::get('home-improvement/pest-control', ['as' => 'pest', 'uses'=>'AdsController@pest']);
// Route::get('pestlisting', ['as' => 'pest-listing', 'uses'=>'AdsController@pestlisting']);
// Route::get('home-improvement/pool-companies', ['as' => 'pool', 'uses'=>'AdsController@pool']);
// Route::get('poollisting', ['as' => 'pool-listing', 'uses'=>'AdsController@poollisting']);
// Route::get('home-improvement/plumbing-companies', ['as' => 'plumbing', 'uses'=>'AdsController@plumbing']);
// Route::get('plumbinglisting', ['as' => 'plumbing-listing', 'uses'=>'AdsController@plumbinglisting']);
// Route::get('home-improvement/roofing-companies', ['as' => 'roofing', 'uses'=>'AdsController@roofing']);
// Route::get('roofinglisting', ['as' => 'roofing-listing', 'uses'=>'AdsController@roofinglisting']);
// Route::get('home-improvement/septic-services', ['as' => 'septic', 'uses'=>'UserController@septic']);
// Route::get('septiclisting', ['as' => 'septic-listing', 'uses'=>'AdsController@septiclisting']);
// Route::get('home-improvement/siding-companies', ['as' => 'siding', 'uses'=>'AdsController@siding']);
// Route::get('sidinglisting', ['as' => 'siding-listing', 'uses'=>'AdsController@sidinglisting']);
// Route::get('home-improvement/tile-contractors', ['as' => 'tile', 'uses'=>'AdsController@tile']);
// Route::get('tilelisting', ['as' => 'tile-listing', 'uses'=>'AdsController@tilelisting']);
// Route::get('home-improvement/window-contractors', ['as' => 'window', 'uses'=>'AdsController@window']);
// Route::get('windowlisting', ['as' => 'window-listing', 'uses'=>'AdsController@windowlisting']);

// Route::get('home-inspection-companies', ['as' => 'home-inspection-companies', 'uses'=>'AdsController@inspectors']);
// Route::get('inspectorlisting', ['as' => 'inspector-listing', 'uses'=>'AdsController@inspectorlisting']);
// Route::get('insurance-agent', ['as' => 'insurance-agent', 'uses'=>'AdsController@agents']);
Route::get('/insurance-agent', 'PagesController@insuranceAgent');
Route::get('agentlisting', 'AdsController@agentlisting')->name('agent-listing');
// Route::get('brokers', ['as' => 'brokers', 'uses'=>'AdsController@brokers']);
Route::get('/brokers', 'PagesController@brokers');
Route::get('brokerlisting', 'AdsController@brokerlisting')->name('broker-listing');
// Route::get('photographers', ['as' => 'photographers', 'uses'=>'AdsController@photographers']);
Route::get('/photographers', 'PagesController@photographers');
Route::get('photographerlisting', 'AdsController@photographerlisting')->name('photographer-listing');
// Route::get('real-estate-attorneys', ['as' => 'real-estate-attorneys', 'uses'=>'AdsController@attorneys']);
Route::get('/real-estate-attorneys', 'PagesController@realEstateAttorneys');
Route::get('attorneylisting', 'AdsController@attorneylisting')->name('attorney-listing');
// Route::get('videographers', ['as' => 'videographers', 'uses'=>'AdsController@videographers']);
Route::get('/videographers', 'PagesController@videographers');
Route::get('videographerlisting', 'AdsController@videographerlisting')->name('videographer-listing');

// Route::get('open-houses', ['as' => 'open-houses', 'uses'=>'AdsController@openhouses']);
Route::get('/open-houses', 'PagesController@openhouses');
Route::get('open-house-rhode-island-', 'AdsController@openhouselisting')->name('open-house');

Route::get('service/{slug}', 'AdsController@serviceAd')->name('service_ad');

Route::get('directory', 'DirectoryController@directory')->name('directory');
Route::get('directory_cat', 'DirectoryController@category')->name('directory_cat');
Route::get('directory_ad', 'DirectoryController@ad')->name('directory_ad');

// Route::get('slider', ['as' => 'slider', 'uses' => 'AdsController@slider']);

Route::post('save-ad-as-favorite', 'UserController@saveAdAsFavorite')->name('save_ad_as_favorite');
// New
Route::post('save-favorite-ad', 'SearchController@saveAdAsFavorite')->name('save_favorite_ad');
Route::post('save-user-as-favorite', 'UserController@saveUserAsFavorite')->name('save_user_as_favorite');
Route::post('report-post', 'AdsController@reportAds')->name('report_ads_pos');
Route::post('reply-by-email', 'UserController@replyByEmailPost')->name('reply_by_email_post');
Route::post('recommend', 'UserController@recommendPost')->name('recommend_post');
Route::post('share-by-email', 'UserController@shareByEmailPost')->name('share_by_email_post');
Route::post('save-search-ad', 'UserController@saveSearchAd')->name('save_search_ad');

// Password reset routes...
// Route::post('send-password-reset-link', ['as' => 'send_reset_link', 'uses'=>'Auth\ForgotPasswordController@postEmail']);
Route::post('send-password-reset-link', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('send_reset_link');
// Route::get('password/reset/{token}', 'Auth\ForgotPasswordController@getReset');
Route::get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
Route::post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.update');

Route::post('get-sub-category-by-category', 'AdsController@getSubCategoryByCategory')->name('get_sub_category_by_category');
Route::post('get-brand-by-category', 'AdsController@getBrandByCategory')->name('get_brand_by_category');
Route::post('get-category-info', 'AdsController@getParentCategoryInfo')->name('get_category_info');
Route::post('get-state-by-country', 'AdsController@getStateByCountry')->name('get_state_by_country');
Route::post('get-city-by-state', 'AdsController@getCityByState')->name('get_city_by_state');
Route::post('get-neighborhood-by-city', 'AdsController@getNeighborhoodByCity')->name('get_neighborhood_by_city');
Route::post('switch/product-view', 'AdsController@switchGridListView')->name('switch_grid_list_view');

Route::prefix('login')->group(function () {
    // Native login route
    Route::get('/', 'UserController@login')->name('login');
    Route::post('/', 'UserController@loginPost');

    // Social login route

    Route::get('facebook', 'SocialLogin@redirectFacebook')->name('facebook_redirect');
    Route::get('facebook-callback', 'SocialLogin@callbackFacebook')->name('facebook_callback');

    Route::get('google', 'SocialLogin@redirectGoogle')->name('google_redirect');
    Route::get('google-callback', 'SocialLogin@callbackGoogle')->name('google_callback');

    Route::get('login-review', 'UserController@loginReviewPost')->name('login_review');

});

Route::resource('user', 'UserController');

// New Dashboard Route
Route::prefix('new-dashboard')->middleware('dashboard')->group(function () {
    Route::get('/', 'NewDashboardController@index')->name('new-dashboard');

    Route::name('new-dashboard.')->group(function () {

        Route::prefix('property')->name('property.')->group(function () {
            Route::get('/saved-searches', 'NewDashboardController@savedSearches')->name('saved-searches');
            Route::get('/saved-searches/delete/{id}', 'NewDashboardController@removeSaveSearch')->name('saved-searches.remove');
            Route::POST('/saved-searches/edit/{id}', 'NewDashboardController@editSaveSearch')->name('saved-searches.edit');
        });

        Route::prefix('property')->name('property.')->middleware('only_seller_access')->group(function () {
            Route::get('/list', 'NewDashboardController@myProperties')->name('list');
            Route::post('/change-status/{ad}', 'NewDashboardController@changePropertyStatus')->name('change-status');
            Route::post('/extend-marketing/{ad}', 'NewDashboardController@extendMarketingDays')->name('extend-marketing');
            Route::post('/store-open-house/{ad}', 'NewDashboardController@storeOpenHouseDetails')->name('store-open-house');
            Route::get('/create/{step}', 'PropertyController@create')->name('create');
            Route::post('/create/{step}', 'PropertyController@store')->name('store');
            Route::get('/edit/{step}/{ad}', 'PropertyController@edit')->name('edit');
            Route::post('/edit/{step}/{ad}', 'PropertyController@update')->name('update');
            Route::get('/success', 'PropertyController@success')->name('success');
            Route::POST('/deleteMedia', 'PropertyController@deleteMedia')->name('deleteMedia');
            Route::POST('/uploadMedia/{ad}', 'PropertyController@uploadMedia')->name('uploadMedia');
            Route::POST('/updateMediaOrder', 'PropertyController@updateMediaOrder')->name('updateMediaOrder');
        });
        Route::prefix('favorite')->name('favorite.')->group(function () {
            Route::get('/properties', 'NewDashboardController@favoriteProperties')->name('properties');
            Route::get('/property/delete/{ad}', 'NewDashboardController@removeFavoriteProperties')->name('property.remove');

            Route::get('/agents', 'NewDashboardController@favoriteAgents')->name('agents');
            Route::get('/professionals', 'NewDashboardController@favoriteProfessionals')->name('professionals');
            Route::get('/user/delete/{favUser}', 'NewDashboardController@removeFavoriteUser')->name('user.remove');
            Route::post('/share-property', 'NewDashboardController@shareProperty')->name('share-property');
            Route::post('/share-agent', 'NewDashboardController@shareAgent')->name('share-agent');

        });
        Route::get('/shared-properties', 'NewDashboardController@sharedProperties')->name('shared.properties');
        Route::prefix('leads')->name('leads.')->group(function () {
            Route::get('/', 'NewDashboardController@leadsList')->name('list');
            Route::get('/delete/{lead}', 'NewDashboardController@removeLead')->name('remove');
        });

        Route::post('change-password', 'ProfileController@changePasswordPost');
        Route::get('change-password', 'ProfileController@changePassword')->name('change-password');
    });
    Route::get('profile', [ProfileController::class, 'showProfile'])->name('profile.main');                                                            // progress
    Route::post('profile/owner/update/{id}', [ProfileController::class, 'updateOwnerProfile'])->name('ownerProfile.update');
    Route::post('profile/upload-profile-image', [ProfileController::class, 'uploadProfileImage'])->name('profile.uploadProfileImage');
    Route::delete('/delete-media/{id}', [ProfileController::class, 'deleteMedia'])->name('delete.media');
});

// Dashboard Route
Route::prefix('dashboard')->middleware('dashboard')->group(function () {
    Route::get('/', 'DashboardController@dashboard')->name('dashboard');
    Route::post('register_user', 'UserController@registerUser')->name('register_user');

    Route::get('leasor_dashboard', 'DashboardController@leasorDashboard')->name('leasor_dashboard');
    Route::get('seller_dashboard', 'DashboardController@sellerDashboard')->name('seller_dashboard');
    // Route::get('pmc_dashboard', ['as'=>'pmc_dashboard', 'uses' => 'DashboardController@pmcDashboard']);
    Route::get('prof_dashboard', 'DashboardController@profDashboard')->name('prof_dashboard');

    Route::get('agent_dashboard', 'DashboardController@agentDashboard')->name('agent_dashboard');
    Route::get('landlord_dashboard', 'DashboardController@landlordDashboard')->name('landlord_dashboard');

    Route::get('storyboard', 'DashboardController@storyboard')->name('storyboard');
    Route::get('profile/setup', 'ProfileController@setup');
    Route::post('profile/setup', 'ProfileController@setup')->name('profile.setup');
    Route::get('profile/complete', 'ProfileController@complete');
    Route::post('profile/complete', 'ProfileController@complete')->name('profile.complete');

    Route::middleware('only_admin_access')->group(function () {
        Route::prefix('settings')->group(function () {
            Route::get('theme-settings', 'SettingsController@ThemeSettings')->name('theme_settings');
            Route::get('modern-theme-settings', 'SettingsController@modernThemeSettings')->name('modern_theme_settings');
            Route::get('social-url-settings', 'SettingsController@SocialUrlSettings')->name('social_url_settings');
            Route::get('general', 'SettingsController@GeneralSettings')->name('general_settings');
            Route::get('payments', 'SettingsController@PaymentSettings')->name('payment_settings');
            Route::get('ad', 'SettingsController@AdSettings')->name('ad_settings');
            Route::get('languages', 'LanguageController@index')->name('language_settings');
            Route::post('languages', 'LanguageController@store');
            Route::post('languages-delete', 'LanguageController@destroy')->name('delete_language');

            Route::get('storage', 'SettingsController@StorageSettings')->name('file_storage_settings');
            Route::get('social', 'SettingsController@SocialSettings')->name('social_settings');
            Route::get('blog', 'SettingsController@BlogSettings')->name('blog_settings');
            Route::get('other', 'SettingsController@OtherSettings')->name('other_settings');
            Route::post('other', 'SettingsController@OtherSettingsPost');

            // Save settings / options
            Route::post('save-settings', 'SettingsController@update')->name('save_settings');
            Route::get('monetization', 'SettingsController@monetization')->name('monetization');
        });

        Route::prefix('location')->group(function () {
            Route::get('country', 'LocationController@countries')->name('country_list');
            Route::get('country-data', 'LocationController@getCountriesData')->name('get_countries_data');
            Route::get('states', 'LocationController@stateList')->name('state_list');
            Route::post('states', 'LocationController@saveState');
            Route::get('states/{id}/edit', 'LocationController@stateEdit')->name('edit_state');
            Route::post('states/{id}/edit', 'LocationController@stateEditPost');
            Route::post('states/delete', 'LocationController@stateDestroy')->name('delete_state');
            Route::get('state-data', 'LocationController@getStatesData')->name('get_state_data');
            Route::get('cities', 'LocationController@cityList')->name('city_list');
            Route::post('cities', 'LocationController@saveCity');
            Route::get('city-data', 'LocationController@getCityData')->name('get_city_data');

            Route::get('cities/{id}/edit', 'LocationController@cityEdit')->name('edit_city');
            Route::post('cities/{id}/edit', 'LocationController@cityEditPost');
            Route::post('city/delete', 'LocationController@cityDestroy')->name('delete_city');
        });

        Route::prefix('categories')->group(function () {
            Route::get('/', 'CategoriesController@index')->name('parent_categories');
            Route::post('/', 'CategoriesController@store');

            Route::get('edit/{id}', 'CategoriesController@edit')->name('edit_categories');
            Route::post('edit/{id}', 'CategoriesController@update');

            Route::post('delete-categories', 'CategoriesController@destroy')->name('delete_categories');
        });

        Route::prefix('distances')->group(function () {
            Route::get('/', 'BrandsController@index')->name('admin_brands');
            Route::post('/', 'BrandsController@store');
            Route::get('edit/{id}', 'BrandsController@edit')->name('edit_brands');
            Route::post('edit/{id}', 'BrandsController@update');
            Route::post('delete-distances', 'BrandsController@destroy')->name('delete_brands');
        });

        Route::prefix('posts')->group(function () {
            Route::get('/', 'PostController@posts')->name('posts');
            Route::get('data', 'PostController@postsData')->name('posts_data');

            Route::get('create', 'PostController@createPost')->name('create_new_post');
            Route::post('create', 'PostController@storePost');
            Route::post('delete', 'PostController@destroyPost')->name('delete_post');

            Route::get('edit/{slug}', 'PostController@editPost')->name('edit_post');
            Route::post('edit/{slug}', 'PostController@updatePost');
        });

        Route::prefix('pages')->group(function () {
            Route::get('/', 'PostController@index')->name('pages');
            Route::get('data', 'PostController@pagesData')->name('pages_data');

            Route::get('create', 'PostController@create')->name('create_new_page');
            Route::post('create', 'PostController@store');
            Route::post('delete', 'PostController@destroy')->name('delete_page');

            Route::get('edit/{slug}', 'PostController@edit')->name('edit_page');
            Route::post('edit/{slug}', 'PostController@updatePage');
        });

        Route::prefix('slider')->group(function () {
            Route::get('/', 'SliderController@index')->name('slider');
            Route::get('create', 'SliderController@create')->name('create_slider');
            Route::post('create', 'SliderController@store');
            Route::post('crop', 'SliderController@postCrop')->name('create_crop');
            Route::post('delete', 'SliderController@destroy')->name('delete_slider');
            Route::post('update-caption', 'SliderController@update')->name('update_slider_caption');
        });

        Route::post('save-usertype', 'UserController@saveType')->name('save_usertype');

        Route::get('importExport', 'MaatwebsiteDemoController@importExport')->name('import-export');
        Route::get('exportAds', 'MaatwebsiteDemoController@exportAds')->name('exportAds');
        Route::get('exportUsers', 'MaatwebsiteDemoController@exportUsers')->name('exportUsers');
        Route::post('importAds', 'MaatwebsiteDemoController@importAds')->name('importAds');
        Route::post('importUsers', 'MaatwebsiteDemoController@importUsers')->name('importUsers');

        Route::get('approved', 'AdsController@index')->name('approved_ads');
        Route::get('pending', 'AdsController@adminPendingAds')->name('admin_pending_ads');
        Route::get('blocked', 'AdsController@adminBlockedAds')->name('admin_blocked_ads');
        Route::get('pmc', 'AdsController@adminPMCAds')->name('admin_pmc_ads');
        Route::get('comm', 'AdsController@adminCommAds')->name('admin_comm_ads');
        Route::get('sale', 'AdsController@adminSaleAds')->name('admin_sale_ads');
        Route::get('single-family-sale', 'AdsController@adminSingleFamilySaleAds')->name('admin_single_family_sale_ads');
        Route::get('multi-family-sale', 'AdsController@adminMultiFamilySaleAds')->name('admin_multi_family_sale_ads');
        Route::get('condo-sale', 'AdsController@adminCondoSaleAds')->name('admin_condo_sale_ads');
        Route::get('land-sale', 'AdsController@adminLandSaleAds')->name('admin_land_sale_ads');
        Route::get('comm-sale', 'AdsController@adminCommSaleAds')->name('admin_comm_sale_ads');
        Route::get('res-sales', 'AdsController@adminResSaleAds')->name('admin_res_sale_ads');
        Route::get('mixed-sale', 'AdsController@adminMixedSaleAds')->name('admin_mixed_sale_ads');
        Route::post('status-change', 'AdsController@adStatusChange')->name('ads_status_change');

        Route::get('ad-reports', 'AdsController@reports')->name('ad_reports');
        Route::get('users', 'UserController@index')->name('users');
        Route::get('ratings', 'UserController@ratings')->name('ratings');
        Route::post('delete-rating', 'UserController@ratingDestroy')->name('delete_rating');

        Route::get('current-data', 'UserController@currentUsersData')->name('get_current_data');
        Route::get('currentusers', 'UserController@current')->name('currentusers');
        Route::get('saveuser-data', 'UserController@saveuserUsersData')->name('get_saveuser_data');
        Route::get('saveusersall', 'UserController@saveusers')->name('saveusersall');
        Route::get('agents-data', 'UserController@agentUsersData')->name('get_agent_data');
        Route::get('agentsall', 'UserController@agents')->name('agentsall');
        Route::get('landlord-data', 'UserController@landlordUsersData')->name('get_landlord_data');
        Route::get('landlordsall', 'UserController@landlords')->name('landlordsall');
        Route::get('prof-data', 'UserController@profUsersData')->name('get_prof_data');
        Route::get('profsall', 'UserController@profs')->name('profsall');

        Route::get('users-data', 'UserController@usersData')->name('get_users_data');
        Route::get('prof-data', 'UserController@profData')->name('get_prof_data');
        Route::get('ads-data', 'AdsController@adsData')->name('get_ads_data');
        Route::get('users-info/{id}', 'UserController@userInfo')->name('user_info');
        Route::get('user/edit/{id}', 'UserController@userEdit')->name('user_edit');
        Route::post('user/edit/{id}', 'UserController@userEditPost');
        Route::post('change-user-status', 'UserController@changeStatus')->name('change_user_status');
        Route::post('change-user-feature', 'UserController@changeFeature')->name('change_user_feature');
        Route::post('delete-reports', 'AdsController@deleteReports')->name('delete_report');
        Route::get('ratings-data', 'UserController@ratingsData')->name('get_ratings_data');

        Route::post('delete', 'HomeController@destroyContact')->name('delete_contact');

        Route::prefix('administrators')->group(function () {
            Route::get('/', 'UserController@administrators')->name('administrators');
            Route::get('create', 'UserController@addAdministrator')->name('add_administrator');
            Route::post('create', 'UserController@storeAdministrator');

            Route::post('block-unblock', 'UserController@administratorBlockUnblock')->name('administratorBlockUnblock');

        });

    });

    Route::get('contact-messages', 'HomeController@contactMessages')->name('contact_messages');
    Route::get('contact-messages-data', 'HomeController@contactMessagesData')->name('contact_messages_data');

    // All user can access this route
    Route::get('payments', 'PaymentController@index')->name('payments');
    Route::get('payments-data', 'PaymentController@paymentsData')->name('get_payments_data');
    Route::get('payments-info/{trand_id}', 'PaymentController@paymentInfo')->name('payment_info');
    // End all users access

    Route::prefix('u')->group(function () {
        Route::prefix('posts')->group(function () {
            // Route::get('/', ['as' => 'my_ads', 'uses' => 'AdsController@myAds']);
            Route::get('create_pmc', 'AdsController@create_pmc')->name('create_pmc_ad');
            Route::post('create_pmc', 'AdsController@store_pmc');
            Route::get('create_res', 'AdsController@create_res')->name('create_res_ad');
            Route::post('create_res', 'AdsController@store_res');
            Route::get('create_comm', 'AdsController@create_comm')->name('create_comm_ad');
            Route::post('create_comm', 'AdsController@store_comm');
            Route::get('create_res_sale', 'AdsController@create_res_sale')->name('create_res_sale_ad');
            Route::post('create_res_sale', 'AdsController@store_res_sale');
            Route::get('create_multi_family_sale', 'AdsController@create_multi_family_sale')->name('create_multi_family_sale_ad');
            Route::post('create_multi_family_sale', 'AdsController@store_multi_family_sale');
            Route::get('create_condo_sale', 'AdsController@create_condo_sale')->name('create_condo_sale_ad');
            Route::post('create_condo_sale', 'AdsController@store_condo_sale');
            Route::get('create_land_sale', 'AdsController@create_land_sale')->name('create_land_sale_ad');
            Route::post('create_land_sale', 'AdsController@store_land_sale');
            Route::get('create_comm_sale', 'AdsController@create_comm_sale')->name('create_comm_sale_ad');
            Route::post('create_comm_sale', 'AdsController@store_comm_sale');
            Route::post('delete', 'AdsController@destroy')->name('delete_ads');
            Route::get('edit/{id}', 'AdsController@edit')->name('edit_ad');
            Route::post('edit/{id}', 'AdsController@update');
            Route::get('my-lists', 'AdsController@myAds')->name('my_ads');
            Route::get('favorite-lists', 'AdsController@favoriteAds')->name('favorite_ads');
            Route::post('reply-by-email-favorite', 'UserController@replyByEmailPost')->name('reply_by_email_favorite_post');
            Route::get('business-listings', 'UserController@businessListings')->name('business_listings');
            Route::get('business-info/edit', 'UserController@businessInfo')->name('business_info');
            Route::post('business-info/edit', 'UserController@businessEditPost');
            // Upload ads image
            Route::post('upload-a-image', 'AdsController@uploadAdsImage')->name('upload_ads_image');
            Route::post('upload-post-image', 'PostController@uploadPostImage')->name('upload_post_image');

            Route::post('upload-ajax-images', 'AdsController@ajaxImages')->name('upload_ajax_images');

            Route::get('images-upload', 'AdsController@dropzone');
            // Route::post('images-upload/store/{id}', ['as' => 'dropzone.store', 'uses' => 'AdsController@dropzoneStore']);

            // Standalone image upload
            // Route::get('images', ['as' => 'images', 'uses' => 'AdsController@images']);

            Route::get('images/{id}', 'AdsController@images')->name('images');

            // Delete media
            Route::post('delete-media', 'AdsController@deleteMedia')->name('delete_media');
            Route::post('delete-ajax-media', 'AdsController@ajaxDeleteMedia')->name('delete_ajax_media');
            Route::post('feature-media-creating', 'AdsController@featureMediaCreatingAds')->name('feature_media_creating_ads');
            Route::get('append-media-image', 'AdsController@appendMediaImage')->name('append_media_image');
            Route::get('append-post-media-image', 'PostController@appendPostMediaImage')->name('append_post_media_image');
            Route::get('pending-lists', 'AdsController@pendingAds')->name('pending_ads');
            Route::get('archive-lists', 'AdsController@create')->name('favorite_ad');
            // Checkout payment
            Route::get('checkout/{transaction_id}', 'PaymentController@checkout')->name('payment_checkout');
            Route::post('checkout/{transaction_id}', 'PaymentController@chargePayment');
            // Payment success url
            Route::post('checkout/{transaction_id}/payment-success', 'PaymentController@paymentSuccess')->name('payment_success_url');
            Route::post('checkout/{transaction_id}/paypal-notify', 'PaymentController@paypalNotify')->name('paypal_notify_url');
            Route::get('reports-by/{slug}', 'AdsController@reportsByAds')->name('reports_by_ads');
            Route::get('profile', 'UserController@showProfile')->name('profile');
            Route::get('profile/edit', 'UserController@profileEdit')->name('profile_edit');
            Route::post('profile/edit', 'UserController@profileEditPost');
            Route::get('profile/change-avatar', 'UserController@changeAvatar')->name('change_avatar');
            Route::post('upload-avatar', 'UserController@uploadAvatar')->name('upload_avatar');
            Route::get('profile/change-agent-logo', 'UserController@changeAgentLogo')->name('change_agent_logo');
            Route::post('upload-agent-logo', 'UserController@uploadAgentLogo')->name('upload_agent_logo');

            Route::get('image-crop', 'UserController@imageCrop');
            Route::post('image-crop', 'UserController@imageCropPost');

            Route::get('agent_profile', 'UserController@agentProfile')->name('agent_profile');

            Route::post('images-store/{id}', 'AdsController@imagesStore')->name('images_store');

            Route::get('/multi/intro-info', 'AdsController@introInfo')->name('property.add');

            Route::get('/multi/create-info', 'AdsController@createInfo');
            Route::post('/multi/create-info/{category}/{sale_type}', 'AdsController@postCreateInfo');

            Route::get('/multi/create-detail', 'AdsController@createDetail');
            Route::post('/multi/create-detail', 'AdsController@postcreateDetail');

            Route::get('/multi/pmc-units', 'AdsController@pmcUnits');
            Route::post('/multi/pmc-units', 'AdsController@postPMCUnits');

            Route::get('/multi/multi-units', 'AdsController@multiUnits');
            Route::post('/multi/multi-units', 'AdsController@postMultiUnits');

            Route::get('/multi/create-media', 'AdsController@createMedia');
            Route::post('/multi/create-media', 'AdsController@postCreateMedia');

            Route::get('/multi/create-review', 'AdsController@createReview');
            Route::post('/multi/create-review', 'AdsController@postCreateReview');

            Route::get('/multi/create-images', 'AdsController@createImages');
            Route::post('/multi/create-images', 'AdsController@postCreateImages');

            Route::get('/multi/show-images', 'AdsController@showImages');
            Route::post('/multi/show-images', 'AdsController@postShowImages');

            Route::get('/multi/create-success/{id}', 'AdsController@createSuccess');

            /**
             * Change Password route
             */
            Route::prefix('account')->group(function () {
                Route::get('change-password', 'UserController@changePassword')->name('change_password');
                Route::post('change-password', 'UserController@changePasswordPost');
            });

        });
    });

    Route::get('logout', 'DashboardController@logout')->name('dashboard.logout');
});

// Route::get('/how-it-works', 'HomeController@howitworks');
Route::get('/how-it-works', 'PagesController@howitworks');
Route::get('so-do-i-need-a-real-estate-agent-in-order-to-sell-a-property', 'PagesController@needAgentToSellProperty')->name('so_do_i_need_a_real_estate_agent_in_order_to_sell_a_property');
Route::get('so-do-i-need-a-real-estate-agent-in-order-to-buy-a-property', 'PagesController@needAgentToBuyProperty')->name('so_do_i_need_a_real_estate_agent_in_order_to_buy_a_property');

Route::get('/home-buyer-information', 'HomeController@homebuyerinformation');
Route::get('/home-sale-information', 'HomeController@homesellerinformation');

Route::get('/reorderimages', 'AdsController@reorderImages');
Route::post('/uploadimages/{id}', 'AdsController@dropzoneStore')->name('dropzone.store');

Route::get('/ajaximages', 'AdsController@ajaxImages');

Route::get('gmaps', 'HomeController@gmaps');

Route::get('/mortgage', 'AdsController@mortgage');

Route::get('/open-house-rhode-island-{city}', 'AdsController@test')->name('test');

Route::get('search/servicecity', 'AdsController@testsearch')->name('searchServiceCityForm');
Route::post('search/servicecity', 'AdsController@process')->name('processServiceCity');

Route::get('open-house/rhode-island/{city}', 'AdsController@anotherMethod');

Route::get('newsearch/{search}', 'AdsController@newsearch')->name('search');

Route::get('/home-inspection-companies', 'PagesController@inspectors');
Route::get('/home-improvement', 'PagesController@homeimprovement');
Route::get('home-improvement/alarm-companies', 'PagesController@alarms')->name('alarms');
Route::get('home-improvement/appliance-repair', 'PagesController@appliances')->name('appliances');
Route::get('home-improvement/carpet-install-cleaning', 'PagesController@carpets')->name('carpets');
Route::get('home-improvement/driveway-paving-sealing', 'PagesController@driveways')->name('driveways');
Route::get('home-improvement/electrical-contractors', 'PagesController@electricians')->name('electricians');
Route::get('home-improvement/fencing-companies', 'PagesController@fences')->name('fences');
Route::get('home-improvement/garage-door-companies', 'PagesController@garages')->name('garages');
Route::get('home-improvement/general-contractors', 'PagesController@contractors')->name('contractors');
Route::get('home-improvement/gutter-install-cleaning', 'PagesController@gutters')->name('gutters');
Route::get('home-improvement/handyman', 'PagesController@handymen')->name('handymen');
Route::get('home-improvement/home-theater', 'PagesController@theaters')->name('theaters');
Route::get('home-improvement/hvac-specialists', 'PagesController@hvac')->name('hvac');
Route::get('home-improvement/landscaping-tree-service', 'PagesController@landscaping')->name('landscaping');
Route::get('home-improvement/moving-companies', 'PagesController@moving')->name('moving');
Route::get('home-improvement/painting-companies', 'PagesController@painting')->name('painting');
Route::get('home-improvement/pest-control', 'PagesController@pest')->name('pest');
Route::get('home-improvement/plumbing-companies', 'PagesController@plumbing')->name('plumbing');
Route::get('home-improvement/pool-companies', 'PagesController@pool')->name('pool');
Route::get('home-improvement/roofing-companies', 'PagesController@roofing')->name('roofing');
Route::get('home-improvement/septic-services', 'PagesController@septic')->name('septic');
Route::get('home-improvement/siding-companies', 'PagesController@siding')->name('siding');
Route::get('home-improvement/tile-contractors', 'PagesController@tile')->name('tile');
Route::get('home-improvement/window-contractors', 'PagesController@window')->name('window');
// Route::get('prop-detail', ['as' => 'window', 'uses'=>'PagesController@propDetail']);
Route::get('/agent-detail', 'PagesController@agentDetail');
Route::get('/real-state-agent-listing', 'PagesController@realStateAgentListing');
Route::get('/owner-profile-setup', 'PagesController@ownerprofileSetup');
Route::get('/business-profile-setup', 'PagesController@businessprofileSetup');
Route::get('/realestateagent-profile-setup', 'PagesController@realestateagentprofileSetup');

Route::get('/reels', 'TestController@reels');

Route::get('property/{ad}/extend-expiry/{token}', 'PropertyController@extendExpiryFromEmail')->name('extendExpiryFromEmail');
Route::get('property/{ad}/disable/{token}', 'PropertyController@disablePropertyFromEmail')->name('disablePropertyFromEmail');

// Route::get('/call-save-search-cron', function() {
//     Artisan::call("ads:save-search-alert");

//     return false;
// });
