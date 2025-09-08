<?php

/*
|--------------------------------------------------------------------------|Application Routes
|--------------------------------------------------------------------------
||Here is where you can register all of the routes for an application.|It's a breeze. Simply tell Laravel the URIs it should respond to|and give it the controller to call when that URI is requested.
|
*/

use App\Ad;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\BrandsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaatwebsiteDemoController;
use App\Http\Controllers\NewDashboardController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SocialLogin;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BulkPropertyUploadController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampleTemplateController;
use App\Http\Controllers\BulkAgentUploadController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\Auth\RegisterController;

// OTP Verification Routes
Route::post('/send-otp', [OTPController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [OTPController::class, 'verifyOtp'])->name('verify.otp');

Route::get('/bulk-upload', [BulkPropertyUploadController::class, 'showUploadForm'])->name('properties.bulk-upload.form');
Route::post('/properties/bulk-upload', [BulkPropertyUploadController::class, 'handleUpload'])->name('properties.bulk-upload.handle');
Route::get('/download-sample', [SampleTemplateController::class, 'download'])->name('sample.download');

// Agent Upload
Route::post('/agents/upload', [BulkAgentUploadController::class, 'upload'])->name('agents.upload');
Route::get('/agents/sample-download', [BulkAgentUploadController::class, 'downloadSample'])->name('agents.sample-download');

Route::get('buyer-information', [HomeController::class, 'buyerInformation'])->name('buyer_information');
Route::get('home-selling-tips', [HomeController::class, 'sellerInformation'])->name('home-selling-tips');
Route::get('what-is-my-home-worth', [HomeController::class, 'homeWorth'])->name('what_is_my_home_worth');
Route::get('real-estate-professionals', [HomeController::class, 'realEstateProfessionals'])->name('real_estate_professionals');
Route::get('/landlord-information', [PagesController::class, 'landlordInformation']);
Route::get('/tenant-information', [PagesController::class, 'tenantInformation']);
Route::get('/landlord-tenant-information', [PagesController::class, 'landlordTenantInformation']);
Route::get('/landlord-all-you-need-to-know', [PagesController::class, 'landlordAll']);

// Route::get('tenant-all-you-need-to-know', ['as' => 'tenant_all_you_need_to_know', 'uses'=>'HomeController@tenantAll']);
Route::get('/tenant-all-you-need-to-know', [PagesController::class, 'tenantAll']);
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
Route::get('/ri-lead-and-fire-law', [PagesController::class, 'riLeadFire']);
Route::get('/ma-lead-and-fire-law', [PagesController::class, 'maLeadFire']);
Route::get('/co-lead-and-fire-law', [PagesController::class, 'coLeadFire']);
Route::get('/ri-screening-tools', [PagesController::class, 'riScreeningTools']);
Route::get('/ma-screening-tools', [PagesController::class, 'maScreeningTools']);
Route::get('/co-screening-tools', [PagesController::class, 'coScreeningTools']);
Route::get('/ri-eviction', [PagesController::class, 'riEviction']);
Route::get('/ma-eviction', [PagesController::class, 'maEviction']);
Route::get('/co-eviction', [PagesController::class, 'coEviction']);
Route::get('/ri-city-and-town-info', [PagesController::class, 'riCityTownInfo']);
Route::get('/ma-city-and-town-info', [PagesController::class, 'maCityTownInfo']);
Route::get('/co-city-and-town-info', [PagesController::class, 'coCityTownInfo']);
Route::get('/ri-links-to-local-laws', [PagesController::class, 'riLocalLaws']);
Route::get('/ma-links-to-local-laws', [PagesController::class, 'maLocalLaws']);
Route::get('/co-links-to-local-laws', [PagesController::class, 'coLocalLaws']);
Route::get('/ri-utility-information', [PagesController::class, 'riUtilities']);
Route::get('/ma-utility-information', [PagesController::class, 'maUtilities']);
Route::get('/co-utility-information', [PagesController::class, 'coUtilities']);
Route::get('/ri-free-leases-and-other-documents', [PagesController::class, 'riDocuments']);
Route::get('/ma-free-leases-and-other-documents', [PagesController::class, 'maDocuments']);
Route::get('/co-free-leases-and-other-documents', [PagesController::class, 'coDocuments']);

Route::post('set-rating', [UserController::class, 'setRating'])->name('set-rating');
Route::get('ave-rating', [UserController::class, 'aveRating'])->name('ave-rating');
Route::get('load-more-ratings', [UserController::class, 'loadMoreRatings'])->name('load-more-ratings');

Route::get('/old-design', [HomeController::class, 'index'])->name('home-old');
Route::get('/', [HomeController::class, 'indexNew'])->name('home');

Route::get('advanced_search', [AdsController::class, 'advanced_search'])->name('advanced_search');

Auth::routes(['verify' => true]);

Route::get('register/verify/{token}', [RegisterController::class, 'verify']);

Route::get('sidebar', [UserController::class, 'showSidebar']);

Route::get('upload', [UploadController::class, 'uploadForm']);
Route::post('upload', [UploadController::class, 'upload']);

// Route::get('agent/{slug}', ['as'=>'agent_ad', 'uses' => 'UserController@agentAd']);
Route::get('agent/{user}', [PagesController::class, 'agentAd'])->name('agent_ad');
Route::get('professional/{slug}', [UserController::class, 'profAd'])->name('prof_ad');
Route::get('professional_backup/{slug}', [UserController::class, 'profAdBkp'])->name('prof_ad_backup');
Route::get('owner/{user}', [PagesController::class, 'ownerAd'])->name('owner_ad');
Route::get('shareagent/{user}', [PagesController::class, 'shareAgentAd'])->name('shareagent');

Route::get('pmc', [HomeController::class, 'pmc'])->name('pmc');

Route::get('LanguageSwitch/{lang}', [HomeController::class, 'switchLang'])->name('switch_language');

// Listing Page Routes

// Route::get('contact-us', ['as' => 'contact_us_page', 'uses'=>'HomeController@contactUs']);
Route::get('/contact-us', [PagesController::class, 'contactUs'])->name('contact_us');
Route::post('/contact-us', [PagesController::class, 'contactUsPost']);
Route::get('/reload-captcha', [PagesController::class, 'reloadCaptcha'])->name('reload_captcha');

// Route::get('about-us', ['as' => 'about_us_page', 'uses'=>'HomeController@aboutUs']);
Route::get('/about-us', [PagesController::class, 'aboutUs']);

Route::get('page/{slug}', [PostController::class, 'showPage'])->name('single_page');

Route::get('blog', [PostController::class, 'blogIndex'])->name('blog');
Route::get('blog/{slug}', [PostController::class, 'blogSingle'])->name('blog_single');
Route::get('blog/author/{id}', [PostController::class, 'authorPosts'])->name('author_blog_posts');

Route::get('new-listing', [AdsController::class, 'newListing'])->name('new-listing');
Route::get('real-estate-properties', [AdsController::class, 'listing'])->name('listing');
Route::get('search-results', [SearchController::class, 'index'])->name('search.results');
Route::get('residential-rentals', [AdsController::class, 'resRentalListing'])->name('resrentallisting');
Route::get('residential-sales', [AdsController::class, 'resSaleListing'])->name('ressalelisting');
Route::get('commercial-rentals', [AdsController::class, 'commRentalListing'])->name('commrentallisting');
Route::get('commercial-sales', [AdsController::class, 'commSaleListing'])->name('commsalelisting');
Route::get('real-estate-properties/land-sales', [AdsController::class, 'landSaleListing'])->name('landsalelisting');
Route::get('advlisting', [AdsController::class, 'advlisting'])->name('advlisting');
Route::get('search-listing', [AdsController::class, 'searchListing'])->name('search-listing');
Route::get('advanced-search', [AdsController::class, 'search'])->name('advanced-search');
Route::get('filter', [AdsController::class, 'filter'])->name('filter');
Route::get('pmclisting', [AdsController::class, 'pmclisting'])->name('pmc-listing');
Route::get('commlisting', [AdsController::class, 'commlisting'])->name('comm-listing');
Route::get('real-estate-old/{slug}', [AdsController::class, 'singleAd'])->name('old_single_ad');
Route::get('real-estate/{ad}', [PropertyController::class, 'detailPage'])->name('single_ad');
Route::get('embedded/{slug}', [AdsController::class, 'embeddedAd'])->name('embedded_ad');
// Route::get('real-estate/{category}', ['as' => 'real-estate', 'uses' => 'AdsController@catListing']);
Route::get('cat-listing', [AdsController::class, 'catListing'])->name('cat-listing');

// Service Page Routes

// Route::get('home-improvement', ['as' => 'homeimprovement', 'uses'=>'AdsController@homeimprovement']);

// Route::get('realestateagent', ['as' => 'realestateagent', 'uses'=>'AdsController@realestateagents']);
Route::get('/realestateagent', [PagesController::class, 'realestateagent']);
Route::get('{pageSlug}', [PagesController::class, 'getUserListingPages'])->name('users.listing')
    ->where('pageSlug', 'realestateagentlisting|brokerlisting|attorneylisting|inspectorlisting|agentlisting|photographerlisting|videographerlisting|appraiserlisting|alarmlistin|alarmlisting|appliancelisting|carpetlisting|drivewaylisting|electricianlisting|fencelisting|garagelisting|contractorlisting|gutterlisting|handymenlisting|theaterlisting|hvaclisting|landscapinglisting|movinglisting|paintinglisting|pestlisting|plumbinglisting|poollisting|roofinglisting|septiclisting|sidinglisting|tilelisting|windowlisting|propertymanagement');
// Route::get('realestateagentlisting', ['as' => 'realestateagent-listing', 'uses'=>'AdsController@realestateagentlisting']);

Route::get('professionals', [UserController::class, 'professionals'])->name('professionals');
Route::get('professionallisting', [UserController::class, 'professionallisting'])->name('professional-listing');

// Route::get('appraisers', ['as' => 'appraisers', 'uses'=>'AdsController@appraisers']);
Route::get('/appraisers', [PagesController::class, 'appraisers']);
Route::get('/property-management', [PagesController::class, 'propertymanagement']);
Route::get('appraiserlisting', [AdsController::class, 'appraiserlisting'])->name('appraiser-listing');
Route::get('propertymanagement', [AdsController::class, 'propertymanagement'])->name('propertymanagement-listing');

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
Route::get('paving', [AdsController::class, 'paving'])->name('paving');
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
Route::get('/insurance-agent', [PagesController::class, 'insuranceAgent']);
Route::get('agentlisting', [AdsController::class, 'agentlisting'])->name('agent-listing');
// Route::get('brokers', ['as' => 'brokers', 'uses'=>'AdsController@brokers']);
Route::get('/brokers', [PagesController::class, 'brokers']);
Route::get('brokerlisting', [AdsController::class, 'brokerlisting'])->name('broker-listing');
// Route::get('photographers', ['as' => 'photographers', 'uses'=>'AdsController@photographers']);
Route::get('/photographers', [PagesController::class, 'photographers']);
Route::get('photographerlisting', [AdsController::class, 'photographerlisting'])->name('photographer-listing');
// Route::get('real-estate-attorneys', ['as' => 'real-estate-attorneys', 'uses'=>'AdsController@attorneys']);
Route::get('/real-estate-attorneys', [PagesController::class, 'realEstateAttorneys']);
Route::get('attorneylisting', [AdsController::class, 'attorneylisting'])->name('attorney-listing');
// Route::get('videographers', ['as' => 'videographers', 'uses'=>'AdsController@videographers']);
Route::get('/videographers', [PagesController::class, 'videographers']);
Route::get('videographerlisting', [AdsController::class, 'videographerlisting'])->name('videographer-listing');

// Route::get('open-houses', ['as' => 'open-houses', 'uses'=>'AdsController@openhouses']);
Route::get('/open-houses', [PagesController::class, 'openhouses']);
Route::get('open-house', [AdsController::class, 'openhouselisting'])->name('open-house');

Route::get('service/{slug}', [AdsController::class, 'serviceAd'])->name('service_ad');

Route::get('directory', [DirectoryController::class, 'directory'])->name('directory');
Route::get('directory_cat', [DirectoryController::class, 'category'])->name('directory_cat');
Route::get('directory_ad', [DirectoryController::class, 'ad'])->name('directory_ad');

// email verification route
// Route::get('verify/{email_token}', ['as' => 'verify.email','uses' => 'Auth\VerificationController@verifyEmail']);
// EMAIL VERIFICATION route
Route::get('verify/{email_token}', [VerificationController::class, 'verifyEmail'])->name('verify.email');

// Route::get('slider', ['as' => 'slider', 'uses' => 'AdsController@slider']);

Route::post('save-ad-as-favorite', [UserController::class, 'saveAdAsFavorite'])->name('save_ad_as_favorite');
// New
Route::post('save-favorite-ad', [SearchController::class, 'saveAdAsFavorite'])->name('save_favorite_ad');
Route::post('save-user-as-favorite', [UserController::class, 'saveUserAsFavorite'])->name('save_user_as_favorite');
Route::post('report-post', [AdsController::class, 'reportAds'])->name('report_ads_pos');
Route::post('reply-by-email', [UserController::class, 'replyByEmailPost'])->name('reply_by_email_post');
Route::post('recommend', [UserController::class, 'recommendPost'])->name('recommend_post');
Route::post('share-by-email', [UserController::class, 'shareByEmailPost'])->name('share_by_email_post');
Route::post('save-search-ad', [UserController::class, 'saveSearchAd'])->name('save_search_ad');

// Password reset routes...
// Route::post('send-password-reset-link', ['as' => 'send_reset_link', 'uses'=>'Auth\ForgotPasswordController@postEmail']);
// Route::post('send-password-reset-link', [Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('send_reset_link');
// Route::get('password/reset/{token}', 'Auth\ForgotPasswordController@getReset');

Route::post('send-password-reset-link', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('send_reset_link');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::post('get-sub-category-by-category', [AdsController::class, 'getSubCategoryByCategory'])->name('get_sub_category_by_category');
Route::post('get-brand-by-category', [AdsController::class, 'getBrandByCategory'])->name('get_brand_by_category');
Route::post('get-category-info', [AdsController::class, 'getParentCategoryInfo'])->name('get_category_info');
Route::post('get-state-by-country', [AdsController::class, 'getStateByCountry'])->name('get_state_by_country');
Route::post('get-city-by-state', [AdsController::class, 'getCityByState'])->name('get_city_by_state');
Route::post('get-neighborhood-by-city', [AdsController::class, 'getNeighborhoodByCity'])->name('get_neighborhood_by_city');
Route::post('switch/product-view', [AdsController::class, 'switchGridListView'])->name('switch_grid_list_view');

Route::prefix('login')->group(function () {
    // Native login route
    Route::get('/', [UserController::class, 'login'])->name('login');
    Route::post('/', [UserController::class, 'loginPost']);

    // Social login route

    Route::get('facebook', [SocialLogin::class, 'redirectFacebook'])->name('facebook_redirect');
    Route::get('facebook-callback', [SocialLogin::class, 'callbackFacebook'])->name('facebook_callback');

    Route::get('google', [SocialLogin::class, 'redirectGoogle'])->name('google_redirect');
    Route::get('google-callback', [SocialLogin::class, 'callbackGoogle'])->name('google_callback');

    Route::get('login-review', [UserController::class, 'loginReviewPost'])->name('login_review');

});

Route::resource('user', UserController::class);

// New Dashboard Route
Route::prefix('new-dashboard')->middleware('dashboard')->group(function () {
    Route::get('/', [NewDashboardController::class, 'index'])->name('new-dashboard');

    Route::name('new-dashboard.')->group(function () {

        Route::prefix('property')->name('property.')->group(function () {
            Route::get('/saved-searches', [NewDashboardController::class, 'savedSearches'])->name('saved-searches');
            Route::get('/saved-searches/delete/{id}', [NewDashboardController::class, 'removeSaveSearch'])->name('saved-searches.remove');
            Route::POST('/saved-searches/edit/{id}', [NewDashboardController::class, 'editSaveSearch'])->name('saved-searches.edit');
        });

        Route::prefix('property')->name('property.')->middleware('only_seller_access')->group(function () {
            Route::get('/list', [NewDashboardController::class, 'myProperties'])->name('list');
            Route::post('/change-status/{ad}', [NewDashboardController::class, 'changePropertyStatus'])->name('change-status');
            Route::post('/property/{id}/reactivate-marketing', [NewDashboardController::class, 'reactivateMarketing'])->name('reactivate-marketing');
            Route::post('/extend-marketing/{ad}', [NewDashboardController::class, 'extendMarketingDays'])->name('extend-marketing');
            Route::post('/store-open-house/{ad}', [NewDashboardController::class, 'storeOpenHouseDetails'])->name('store-open-house');
            Route::get('/create/{step}', [PropertyController::class, 'create'])->name('create');
            Route::post('/create/{step}', [PropertyController::class, 'store'])->name('store');
            Route::get('/edit/{step}/{ad}', [PropertyController::class, 'edit'])->name('edit');
            Route::post('/edit/{step}/{ad}', [PropertyController::class, 'update'])->name('update');
            Route::get('/success', [PropertyController::class, 'success'])->name('success');
            Route::POST('/deleteMedia', [PropertyController::class, 'deleteMedia'])->name('deleteMedia');
            Route::POST('/uploadMedia/{ad}', [PropertyController::class, 'uploadMedia'])->name('uploadMedia');
            Route::POST('/updateMediaOrder', [PropertyController::class, 'updateMediaOrder'])->name('updateMediaOrder');
        });
        Route::prefix('favorite')->name('favorite.')->group(function () {
            Route::get('/properties', [NewDashboardController::class, 'favoriteProperties'])->name('properties');
            Route::get('/property/delete/{ad}', [NewDashboardController::class, 'removeFavoriteProperties'])->name('property.remove');

            Route::get('/agents', [NewDashboardController::class, 'favoriteAgents'])->name('agents');
            Route::get('/professionals', [NewDashboardController::class, 'favoriteProfessionals'])->name('professionals');
            Route::get('/user/delete/{favUser}', [NewDashboardController::class, 'removeFavoriteUser'])->name('user.remove');
            Route::post('/share-property', [NewDashboardController::class, 'shareProperty'])->name('share-property');
            Route::post('/share-agent', [NewDashboardController::class, 'shareAgent'])->name('share-agent');

        });
        Route::get('/shared-properties', [NewDashboardController::class, 'sharedProperties'])->name('shared.properties');
        Route::prefix('leads')->name('leads.')->group(function () {
            Route::get('/', [NewDashboardController::class, 'leadsList'])->name('list');
            Route::get('/delete/{lead}', [NewDashboardController::class, 'removeLead'])->name('remove');
        });

        Route::get('change-password', [ProfileController::class, 'changePassword'])->name('change-passwords');
        Route::post('change-password', [ProfileController::class, 'changePasswordPost'])->name('change-password-post');
    });
    Route::get('profile', [ProfileController::class, 'showProfile'])->name('profile.main');                                                       // progress
    Route::post('profile/owner/update/{id}', [ProfileController::class, 'updateOwnerProfile'])->name('ownerProfile.update');
    Route::post('profile/upload-profile-image', [ProfileController::class, 'uploadProfileImage'])->name('profile.uploadProfileImage');
    Route::delete('/delete-media/{id}', [ProfileController::class, 'deleteMedia'])->name('delete.media');
});

// Dashboard Route
Route::prefix('dashboard')->middleware('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::post('register_user', [UserController::class, 'registerUser'])->name('register_user');

    Route::get('leasor_dashboard', [DashboardController::class, 'leasorDashboard'])->name('leasor_dashboard');
    Route::get('seller_dashboard', [DashboardController::class, 'sellerDashboard'])->name('seller_dashboard');
    // Route::get('pmc_dashboard', ['as'=>'pmc_dashboard', 'uses' => 'DashboardController@pmcDashboard']);
    Route::get('prof_dashboard', [DashboardController::class, 'profDashboard'])->name('prof_dashboard');

    Route::get('agent_dashboard', [DashboardController::class, 'agentDashboard'])->name('agent_dashboard');
    Route::get('landlord_dashboard', [DashboardController::class, 'landlordDashboard'])->name('landlord_dashboard');

    Route::get('storyboard', [DashboardController::class, 'storyboard'])->name('storyboard');
    Route::get('profile/setup', [ProfileController::class, 'setup']);
    Route::post('profile/setup', [ProfileController::class, 'setup'])->name('profile.setup');
    Route::get('profile/complete', [ProfileController::class, 'complete']);
    Route::post('profile/complete', [ProfileController::class, 'complete'])->name('profile.complete');

    Route::middleware('only_admin_access')->group(function () {
        Route::prefix('settings')->group(function () {
            Route::get('theme-settings', [SettingsController::class, 'ThemeSettings'])->name('theme_settings');
            Route::get('modern-theme-settings', [SettingsController::class, 'modernThemeSettings'])->name('modern_theme_settings');
            Route::get('social-url-settings', [SettingsController::class, 'SocialUrlSettings'])->name('social_url_settings');
            Route::get('general', [SettingsController::class, 'GeneralSettings'])->name('general_settings');
            Route::get('payments', [SettingsController::class, 'PaymentSettings'])->name('payment_settings');
            Route::get('ad', [SettingsController::class, 'AdSettings'])->name('ad_settings');
            Route::get('languages', [LanguageController::class, 'index'])->name('language_settings');
            Route::post('languages', [LanguageController::class, 'store']);
            Route::post('languages-delete', [LanguageController::class, 'destroy'])->name('delete_language');

            Route::get('storage', [SettingsController::class, 'StorageSettings'])->name('file_storage_settings');
            Route::get('social', [SettingsController::class, 'SocialSettings'])->name('social_settings');
            Route::get('blog', [SettingsController::class, 'BlogSettings'])->name('blog_settings');
            Route::get('other', [SettingsController::class, 'OtherSettings'])->name('other_settings');
            Route::post('other', [SettingsController::class, 'OtherSettingsPost']);

            // Save settings / options
            Route::post('save-settings', [SettingsController::class, 'update'])->name('save_settings');
            Route::get('monetization', [SettingsController::class, 'monetization'])->name('monetization');
        });

        Route::prefix('location')->group(function () {
            Route::get('country', [LocationController::class, 'countries'])->name('country_list');
            Route::get('country-data', [LocationController::class, 'getCountriesData'])->name('get_countries_data');
            Route::get('states', [LocationController::class, 'stateList'])->name('state_list');
            Route::post('states', [LocationController::class, 'saveState']);
            Route::get('states/{id}/edit', [LocationController::class, 'stateEdit'])->name('edit_state');
            Route::post('states/{id}/edit', [LocationController::class, 'stateEditPost']);
            Route::post('states/delete', [LocationController::class, 'stateDestroy'])->name('delete_state');
            Route::get('state-data', [LocationController::class, 'getStatesData'])->name('get_state_data');
            Route::get('cities', [LocationController::class, 'cityList'])->name('city_list');
            Route::post('cities', [LocationController::class, 'saveCity']);
            Route::get('city-data', [LocationController::class, 'getCityData'])->name('get_city_data');

            Route::get('cities/{id}/edit', [LocationController::class, 'cityEdit'])->name('edit_city');
            Route::post('cities/{id}/edit', [LocationController::class, 'cityEditPost']);
            Route::post('city/delete', [LocationController::class, 'cityDestroy'])->name('delete_city');
        });

        Route::prefix('categories')->group(function () {
            Route::get('/', [CategoriesController::class, 'index'])->name('parent_categories');
            Route::post('/', [CategoriesController::class, 'store']);

            Route::get('edit/{id}', [CategoriesController::class, 'edit'])->name('edit_categories');
            Route::post('edit/{id}', [CategoriesController::class, 'update']);

            Route::post('delete-categories', [CategoriesController::class, 'destroy'])->name('delete_categories');
        });

        Route::prefix('distances')->group(function () {
            Route::get('/', [BrandsController::class, 'index'])->name('admin_brands');
            Route::post('/', [BrandsController::class, 'store']);
            Route::get('edit/{id}', [BrandsController::class, 'edit'])->name('edit_brands');
            Route::post('edit/{id}', [BrandsController::class, 'update']);
            Route::post('delete-distances', [BrandsController::class, 'destroy'])->name('delete_brands');
        });

        Route::prefix('posts')->group(function () {
            Route::get('/', [PostController::class, 'posts'])->name('posts');
            Route::get('data', [PostController::class, 'postsData'])->name('posts_data');

            Route::get('create', [PostController::class, 'createPost'])->name('create_new_post');
            Route::post('create', [PostController::class, 'storePost']);
            Route::post('delete', [PostController::class, 'destroyPost'])->name('delete_post');

            Route::get('edit/{slug}', [PostController::class, 'editPost'])->name('edit_post');
            Route::post('edit/{slug}', [PostController::class, 'updatePost']);
        });

        Route::prefix('pages')->group(function () {
            Route::get('/', [PostController::class, 'index'])->name('pages');
            Route::get('data', [PostController::class, 'pagesData'])->name('pages_data');

            Route::get('create', [PostController::class, 'create'])->name('create_new_page');
            Route::post('create', [PostController::class, 'store']);
            Route::post('delete', [PostController::class, 'destroy'])->name('delete_page');

            Route::get('edit/{slug}', [PostController::class, 'edit'])->name('edit_page');
            Route::post('edit/{slug}', [PostController::class, 'updatePage']);
        });

        Route::prefix('slider')->group(function () {
            Route::get('/', [SliderController::class, 'index'])->name('slider');
            Route::get('create', [SliderController::class, 'create'])->name('create_slider');
            Route::post('create', [SliderController::class, 'store']);
            Route::post('crop', [SliderController::class, 'postCrop'])->name('create_crop');
            Route::post('delete', [SliderController::class, 'destroy'])->name('delete_slider');
            Route::post('update-caption', [SliderController::class, 'update'])->name('update_slider_caption');
        });

        Route::post('save-usertype', [UserController::class, 'saveType'])->name('save_usertype');

        Route::get('importExport', [MaatwebsiteDemoController::class, 'importExport'])->name('import-export');
        Route::get('exportAds', [MaatwebsiteDemoController::class, 'exportAds'])->name('exportAds');
        Route::get('exportUsers', [MaatwebsiteDemoController::class, 'exportUsers'])->name('exportUsers');
        Route::post('importAds', [MaatwebsiteDemoController::class, 'importAds'])->name('importAds');
        Route::post('importUsers', [MaatwebsiteDemoController::class, 'importUsers'])->name('importUsers');

        Route::get('approved', [AdsController::class, 'index'])->name('approved_ads');
        Route::get('pending', [AdsController::class, 'adminPendingAds'])->name('admin_pending_ads');
        Route::get('blocked', [AdsController::class, 'adminBlockedAds'])->name('admin_blocked_ads');
        Route::get('pmc', [AdsController::class, 'adminPMCAds'])->name('admin_pmc_ads');
        Route::get('comm', [AdsController::class, 'adminCommAds'])->name('admin_comm_ads');
        Route::get('sale', [AdsController::class, 'adminSaleAds'])->name('admin_sale_ads');
        Route::get('single-family-sale', [AdsController::class, 'adminSingleFamilySaleAds'])->name('admin_single_family_sale_ads');
        Route::get('multi-family-sale', [AdsController::class, 'adminMultiFamilySaleAds'])->name('admin_multi_family_sale_ads');
        Route::get('condo-sale', [AdsController::class, 'adminCondoSaleAds'])->name('admin_condo_sale_ads');
        Route::get('land-sale', [AdsController::class, 'adminLandSaleAds'])->name('admin_land_sale_ads');
        Route::get('comm-sale', [AdsController::class, 'adminCommSaleAds'])->name('admin_comm_sale_ads');
        Route::get('res-sales', [AdsController::class, 'adminResSaleAds'])->name('admin_res_sale_ads');
        Route::get('mixed-sale', [AdsController::class, 'adminMixedSaleAds'])->name('admin_mixed_sale_ads');
        Route::post('status-change', [AdsController::class, 'adStatusChange'])->name('ads_status_change');

        Route::get('ad-reports', [AdsController::class, 'reports'])->name('ad_reports');
        Route::get('users', [UserController::class, 'index'])->name('users');
        Route::get('ratings', [UserController::class, 'ratings'])->name('ratings');
        Route::post('delete-rating', [UserController::class, 'ratingDestroy'])->name('delete_rating');

        Route::get('current-data', [UserController::class, 'currentUsersData'])->name('get_current_data');
        Route::get('currentusers', [UserController::class, 'current'])->name('currentusers');
        Route::get('saveuser-data', [UserController::class, 'saveuserUsersData'])->name('get_saveuser_data');
        Route::get('saveusersall', [UserController::class, 'saveusers'])->name('saveusersall');
        Route::get('agents-data', [UserController::class, 'agentUsersData'])->name('get_agent_data');
        Route::get('agentsall', [UserController::class, 'agents'])->name('agentsall');
        Route::get('landlord-data', [UserController::class, 'landlordUsersData'])->name('get_landlord_data');
        Route::get('landlordsall', [UserController::class, 'landlords'])->name('landlordsall');
        Route::get('prof-data', [UserController::class, 'profUsersData'])->name('get_prof_data');
        Route::get('profsall', [UserController::class, 'profs'])->name('profsall');

        Route::get('users-data', [UserController::class, 'usersData'])->name('get_users_data');
        Route::get('prof-data', [UserController::class, 'profData'])->name('get_prof_data');
        Route::get('ads-data', [AdsController::class, 'adsData'])->name('get_ads_data');
        Route::get('users-info/{id}', [UserController::class, 'userInfo'])->name('user_info');
        Route::get('user/edit/{id}', [UserController::class, 'userEdit'])->name('user_edit');
        Route::post('user/edit/{id}', [UserController::class, 'userEditPost']);
        Route::post('change-user-status', [UserController::class, 'changeStatus'])->name('change_user_status');
        Route::post('change-user-feature', [UserController::class, 'changeFeature'])->name('change_user_feature');
        Route::post('delete-reports', [AdsController::class, 'deleteReports'])->name('delete_report');
        Route::get('ratings-data', [UserController::class, 'ratingsData'])->name('get_ratings_data');

        Route::post('delete', [HomeController::class, 'destroyContact'])->name('delete_contact');

        Route::prefix('administrators')->group(function () {
            Route::get('/', [UserController::class, 'administrators'])->name('administrators');
            Route::get('create', [UserController::class, 'addAdministrator'])->name('add_administrator');
            Route::post('create', [UserController::class, 'storeAdministrator']);

            Route::post('block-unblock', [UserController::class, 'administratorBlockUnblock'])->name('administratorBlockUnblock');

        });

    });

    Route::get('contact-messages', [HomeController::class, 'contactMessages'])->name('contact_messages');
    Route::get('contact-messages-data', [HomeController::class, 'contactMessagesData'])->name('contact_messages_data');

    // All user can access this route
    Route::get('payments', [PaymentController::class, 'index'])->name('payments');
    Route::get('payments-data', [PaymentController::class, 'paymentsData'])->name('get_payments_data');
    Route::get('payments-info/{trand_id}', [PaymentController::class, 'paymentInfo'])->name('payment_info');
    // End all users access

    Route::prefix('u')->group(function () {
        Route::prefix('posts')->group(function () {
            // Route::get('/', ['as' => 'my_ads', 'uses' => 'AdsController@myAds']);
            Route::get('create_pmc', [AdsController::class, 'create_pmc'])->name('create_pmc_ad');
            Route::post('create_pmc', [AdsController::class, 'store_pmc']);
            Route::get('create_res', [AdsController::class, 'create_res'])->name('create_res_ad');
            Route::post('create_res', [AdsController::class, 'store_res']);
            Route::get('create_comm', [AdsController::class, 'create_comm'])->name('create_comm_ad');
            Route::post('create_comm', [AdsController::class, 'store_comm']);
            Route::get('create_res_sale', [AdsController::class, 'create_res_sale'])->name('create_res_sale_ad');
            Route::post('create_res_sale', [AdsController::class, 'store_res_sale']);
            Route::get('create_multi_family_sale', [AdsController::class, 'create_multi_family_sale'])->name('create_multi_family_sale_ad');
            Route::post('create_multi_family_sale', [AdsController::class, 'store_multi_family_sale']);
            Route::get('create_condo_sale', [AdsController::class, 'create_condo_sale'])->name('create_condo_sale_ad');
            Route::post('create_condo_sale', [AdsController::class, 'store_condo_sale']);
            Route::get('create_land_sale', [AdsController::class, 'create_land_sale'])->name('create_land_sale_ad');
            Route::post('create_land_sale', [AdsController::class, 'store_land_sale']);
            Route::get('create_comm_sale', [AdsController::class, 'create_comm_sale'])->name('create_comm_sale_ad');
            Route::post('create_comm_sale', [AdsController::class, 'store_comm_sale']);
            Route::post('delete', [AdsController::class, 'destroy'])->name('delete_ads');
            Route::get('edit/{id}', [AdsController::class, 'edit'])->name('edit_ad');
            Route::post('edit/{id}', [AdsController::class, 'update']);
            Route::get('my-lists', [AdsController::class, 'myAds'])->name('my_ads');
            Route::get('favorite-lists', [AdsController::class, 'favoriteAds'])->name('favorite_ads');
            Route::post('reply-by-email-favorite', [UserController::class, 'replyByEmailPost'])->name('reply_by_email_favorite_post');
            Route::get('business-listings', [UserController::class, 'businessListings'])->name('business_listings');
            Route::get('business-info/edit', [UserController::class, 'businessInfo'])->name('business_info');
            Route::post('business-info/edit', [UserController::class, 'businessEditPost']);
            // Upload ads image
            Route::post('upload-a-image', [AdsController::class, 'uploadAdsImage'])->name('upload_ads_image');
            Route::post('upload-post-image', [PostController::class, 'uploadPostImage'])->name('upload_post_image');

            Route::post('upload-ajax-images', [AdsController::class, 'ajaxImages'])->name('upload_ajax_images');

            Route::get('images-upload', [AdsController::class, 'dropzone']);
            // Route::post('images-upload/store/{id}', ['as' => 'dropzone.store', 'uses' => 'AdsController@dropzoneStore']);

            // Standalone image upload
            // Route::get('images', ['as' => 'images', 'uses' => 'AdsController@images']);

            Route::get('images/{id}', [AdsController::class, 'images'])->name('images');

            // Delete media
            Route::post('delete-media', [AdsController::class, 'deleteMedia'])->name('delete_media');
            Route::post('delete-ajax-media', [AdsController::class, 'ajaxDeleteMedia'])->name('delete_ajax_media');
            Route::post('feature-media-creating', [AdsController::class, 'featureMediaCreatingAds'])->name('feature_media_creating_ads');
            Route::get('append-media-image', [AdsController::class, 'appendMediaImage'])->name('append_media_image');
            Route::get('append-post-media-image', [PostController::class, 'appendPostMediaImage'])->name('append_post_media_image');
            Route::get('pending-lists', [AdsController::class, 'pendingAds'])->name('pending_ads');
            Route::get('archive-lists', [AdsController::class, 'create'])->name('favorite_ad');
            // Checkout payment
            Route::get('checkout/{transaction_id}', [PaymentController::class, 'checkout'])->name('payment_checkout');
            Route::post('checkout/{transaction_id}', [PaymentController::class, 'chargePayment']);
            // Payment success url
            Route::post('checkout/{transaction_id}/payment-success', [PaymentController::class, 'paymentSuccess'])->name('payment_success_url');
            Route::post('checkout/{transaction_id}/paypal-notify', [PaymentController::class, 'paypalNotify'])->name('paypal_notify_url');
            Route::get('reports-by/{slug}', [AdsController::class, 'reportsByAds'])->name('reports_by_ads');
            Route::get('profile', [UserController::class, 'showProfile'])->name('profile');
            Route::get('profile/edit', [UserController::class, 'profileEdit'])->name('profile_edit');
            Route::post('profile/edit', [UserController::class, 'profileEditPost']);
            Route::get('profile/change-avatar', [UserController::class, 'changeAvatar'])->name('change_avatar');
            Route::post('upload-avatar', [UserController::class, 'uploadAvatar'])->name('upload_avatar');
            Route::get('profile/change-agent-logo', [UserController::class, 'changeAgentLogo'])->name('change_agent_logo');
            Route::post('upload-agent-logo', [UserController::class, 'uploadAgentLogo'])->name('upload_agent_logo');

            Route::get('image-crop', [UserController::class, 'imageCrop']);
            Route::post('image-crop', [UserController::class, 'imageCropPost']);

            Route::get('agent_profile', [UserController::class, 'agentProfile'])->name('agent_profile');

            Route::post('images-store/{id}', [AdsController::class, 'imagesStore'])->name('images_store');

            Route::get('/multi/intro-info', [AdsController::class, 'introInfo'])->name('property.add');

            Route::get('/multi/create-info', [AdsController::class, 'createInfo']);
            Route::post('/multi/create-info/{category}/{sale_type}', [AdsController::class, 'postCreateInfo']);

            Route::get('/multi/create-detail', [AdsController::class, 'createDetail']);
            Route::post('/multi/create-detail', [AdsController::class, 'postcreateDetail']);

            Route::get('/multi/pmc-units', [AdsController::class, 'pmcUnits']);
            Route::post('/multi/pmc-units', [AdsController::class, 'postPMCUnits']);

            Route::get('/multi/multi-units', [AdsController::class, 'multiUnits']);
            Route::post('/multi/multi-units', [AdsController::class, 'postMultiUnits']);

            Route::get('/multi/create-media', [AdsController::class, 'createMedia']);
            Route::post('/multi/create-media', [AdsController::class, 'postCreateMedia']);

            Route::get('/multi/create-review', [AdsController::class, 'createReview']);
            Route::post('/multi/create-review', [AdsController::class, 'postCreateReview']);

            Route::get('/multi/create-images', [AdsController::class, 'createImages']);
            Route::post('/multi/create-images', [AdsController::class, 'postCreateImages']);

            Route::get('/multi/show-images', [AdsController::class, 'showImages']);
            Route::post('/multi/show-images', [AdsController::class, 'postShowImages']);

            Route::get('/multi/create-success/{id}', [AdsController::class, 'createSuccess']);

            /**
             * Change Password route
             */
            Route::prefix('account')->group(function () {
                Route::get('change-password', [UserController::class, 'changePassword'])->name('change_password');
                Route::post('change-password', [UserController::class, 'changePasswordPost']);
            });

        });
    });

    Route::get('logout', [DashboardController::class, 'logout'])->name('dashboard.logout');
});

// Route::get('/how-it-works', 'HomeController@howitworks');
Route::get('/how-it-works', [PagesController::class, 'howitworks']);
Route::get('so-do-i-need-a-real-estate-agent-in-order-to-sell-a-property', [PagesController::class, 'needAgentToSellProperty'])->name('so_do_i_need_a_real_estate_agent_in_order_to_sell_a_property');
Route::get('so-do-i-need-a-real-estate-agent-in-order-to-buy-a-property', [PagesController::class, 'needAgentToBuyProperty'])->name('so_do_i_need_a_real_estate_agent_in_order_to_buy_a_property');

Route::get('/home-buyer-information', [HomeController::class, 'homebuyerinformation']);
Route::get('/home-sale-information', [HomeController::class, 'homesellerinformation']);

Route::get('/reorderimages', [AdsController::class, 'reorderImages']);
Route::post('/uploadimages/{id}', [AdsController::class, 'dropzoneStore'])->name('dropzone.store');

Route::get('/ajaximages', [AdsController::class, 'ajaxImages']);

Route::get('gmaps', [HomeController::class, 'gmaps']);

Route::get('/mortgage', [AdsController::class, 'mortgage']);

Route::get('/open-house-rhode-island-{city}', [AdsController::class, 'test'])->name('test');

Route::get('search/servicecity', [AdsController::class, 'testsearch'])->name('searchServiceCityForm');
Route::post('search/servicecity', [AdsController::class, 'process'])->name('processServiceCity');

Route::get('open-house/rhode-island/{city}', [AdsController::class, 'anotherMethod']);

Route::get('newsearch/{search}', [AdsController::class, 'newsearch'])->name('search');

Route::get('/home-inspection-companies', [PagesController::class, 'inspectors']);
Route::get('/home-improvement', [PagesController::class, 'homeimprovement']);
Route::get('home-improvement/alarm-companies', [PagesController::class, 'alarms'])->name('alarms');
Route::get('home-improvement/appliance-repair', [PagesController::class, 'appliances'])->name('appliances');
Route::get('home-improvement/carpet-install-cleaning', [PagesController::class, 'carpets'])->name('carpets');
Route::get('home-improvement/driveway-paving-sealing', [PagesController::class, 'driveways'])->name('driveways');
Route::get('home-improvement/electrical-contractors', [PagesController::class, 'electricians'])->name('electricians');
Route::get('home-improvement/fencing-companies', [PagesController::class, 'fences'])->name('fences');
Route::get('home-improvement/garage-door-companies', [PagesController::class, 'garages'])->name('garages');
Route::get('home-improvement/general-contractors', [PagesController::class, 'contractors'])->name('contractors');
Route::get('home-improvement/gutter-install-cleaning', [PagesController::class, 'gutters'])->name('gutters');
Route::get('home-improvement/handyman', [PagesController::class, 'handymen'])->name('handymen');
Route::get('home-improvement/home-theater', [PagesController::class, 'theaters'])->name('theaters');
Route::get('home-improvement/hvac-specialists', [PagesController::class, 'hvac'])->name('hvac');
Route::get('home-improvement/landscaping-tree-service', [PagesController::class, 'landscaping'])->name('landscaping');
Route::get('home-improvement/moving-companies', [PagesController::class, 'moving'])->name('moving');
Route::get('home-improvement/painting-companies', [PagesController::class, 'painting'])->name('painting');
Route::get('home-improvement/pest-control', [PagesController::class, 'pest'])->name('pest');
Route::get('home-improvement/plumbing-companies', [PagesController::class, 'plumbing'])->name('plumbing');
Route::get('home-improvement/pool-companies', [PagesController::class, 'pool'])->name('pool');
Route::get('home-improvement/roofing-companies', [PagesController::class, 'roofing'])->name('roofing');
Route::get('home-improvement/septic-services', [PagesController::class, 'septic'])->name('septic');
Route::get('home-improvement/siding-companies', [PagesController::class, 'siding'])->name('siding');
Route::get('home-improvement/tile-contractors', [PagesController::class, 'tile'])->name('tile');
Route::get('home-improvement/window-contractors', [PagesController::class, 'window'])->name('window');
// Route::get('prop-detail', ['as' => 'window', 'uses'=>'PagesController@propDetail']);
Route::get('/agent-detail', [PagesController::class, 'agentDetail']);
Route::get('/real-state-agent-listing', [PagesController::class, 'realStateAgentListing']);
Route::get('/owner-profile-setup', [PagesController::class, 'ownerprofileSetup']);
Route::get('/business-profile-setup', [PagesController::class, 'businessprofileSetup']);
Route::get('/realestateagent-profile-setup', [PagesController::class, 'realestateagentprofileSetup']);

Route::get('/reels', [TestController::class, 'reels']);

Route::get('property/{ad}/extend-expiry/{token}', [PropertyController::class, 'extendExpiryFromEmail'])->name('extendExpiryFromEmail');
Route::get('property/{ad}/disable/{token}', [PropertyController::class, 'disablePropertyFromEmail'])->name('disablePropertyFromEmail');

// Route::get('/call-save-search-cron', function() {
//     Artisan::call("ads:save-search-alert");

//     return false;
// });
