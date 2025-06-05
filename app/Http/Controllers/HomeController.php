<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Contact_query;
use App\Country;
use App\Post;
use App\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // $limit_premium_ads = get_option('number_of_premium_ads_in_home');
        // $limit_regular_ads = get_option('number_of_free_ads_in_home');
        // $limit_urgent_ads = get_option('number_of_urgent_ads_in_home');

        // $sliders = Slider::all();
        // $countries = Country::all();
        // $premium_ads = Ad::activePremium()->with('city', 'feature_img', 'media_img')->limit($limit_premium_ads)->orderBy('id', 'desc')->get();
        // $regular_ads = Ad::activeRegular()->with('city', 'feature_img', 'media_img')->limit($limit_regular_ads)->orderBy('id', 'desc')->get();
        // $urgent_ads = Ad::activeUrgent()->with('city', 'feature_img', 'media_img')->limit($limit_urgent_ads)->orderBy('id', 'desc')->get();

        // $posts = Post::whereType('post')->with('feature_img', 'author')->whereStatus('1')->limit(get_option('blog_post_amount_in_homepage'))->get();

        return view($this->theme.'index');
    }

    public function indexNew(): View
    {
        return view('landing.index');
    }

    public function contactUs(): View
    {
        $title = trans('app.contact_us');

        return view('theme.contact_us', compact('title'));
    }

    public function contactUsPost(Request $request): RedirectResponse
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'required',
        ];
        $this->validate($request, $rules);
        dd($request);
        Contact_query::create(array_only($request->input(), ['name', 'email', 'phone', 'message']));
        mail('ronmellojr@gmail.com', 'Contact Query', $request->message);

        return redirect()->back()->with('success', trans('app.your_message_has_been_sent'));
    }

    public function contactMessages(): View
    {
        $title = trans('app.contact_messages');
        $user = Auth::user();
        $user_id = $user->id;
        if ($user->user_type != 'admin') {
            $contact_messages = Contact_query::select('id', 'name', 'email', 'phone_number', 'message', 'ad_id', 'slug', 'created_at')->orderBy('id', 'desc')->where('user_id', $user_id)->get();
        } else {
            $contact_messages = Contact_query::select('id', 'name', 'email', 'phone_number', 'message', 'ad_id', 'slug', 'created_at')->orderBy('id', 'desc')->get();
        }

        return view('admin.contact_messages', compact('title', 'contact_messages'));
    }

    public function contactMessagesData()
    {
        $contact_messages = Contact_query::select('name', 'email', 'phone_number', 'message', 'created_at')->orderBy('id', 'desc')->get();

        return Datatables::of($contact_messages)
            ->editColumn('created_at', function ($contact_message) {
                return $contact_message->created_at_datetime();
            })
            ->make();
    }

    /**
     * Switch Language
     */
    public function switchLang($lang)
    {
        session(['lang' => $lang]);

        // return redirect(route('home'));
        return back();
    }

    /**
     * Reset Database
     */
    public function resetDatabase()
    {
        $database_location = base_path('database-backup/classified.sql');
        // Temporary variable, used to store current query
        $templine = '';
        // Read in entire file
        $lines = file($database_location);
        // Loop through each line
        foreach ($lines as $line) {
            // Skip it if it's a comment
            if (substr($line, 0, 2) == '--' || $line == '') {
                continue;
            }
            // Add this line to the current segment
            $templine .= $line;
            // If it has a semicolon at the end, it's the end of the query
            if (substr(trim($line), -1, 1) == ';') {
                // Perform the query
                DB::statement($templine);
                // Reset temp variable to empty
                $templine = '';
            }
        }
        $now_time = date('Y-m-d H:m:s');
        DB::table('ads')->update(['created_at' => $now_time, 'updated_at' => $now_time]);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     *
     * Clear all cache
     */
    public function clearCache(): RedirectResponse
    {
        Artisan::call('debugbar:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        if (function_exists('exec')) {
            exec('rm '.storage_path('logs/*'));
        }
        $this->rrmdir(storage_path('logs/'));

        return redirect(route('home'));
    }

    public function rrmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != '.' && $object != '..') {
                    if (is_dir($dir.'/'.$object)) {
                        $this->rrmdir($dir.'/'.$object);
                    } else {
                        unlink($dir.'/'.$object);
                    }
                }
            }
            // rmdir($dir);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyContact(Request $request)
    {
        $id = $request->id;
        $contact = Contact_query::whereId($id);
        if ($contact) {
            $contact->delete();

            return ['success' => 1, 'msg' => trans('app.operation_success')];
        }

        return ['success' => 0, 'msg' => trans('app.error_msg')];
    }

    public function howitworks(): View
    {
        return view('theme.modern.how-it-works');
    }

    public function homebuyerinformation(): View
    {
        // return view('theme.modern.home-buyer-information');
        return view('inner-pages.home-buyer-information');
    }

    public function homesellerinformation(): View
    {
        return view('inner-pages.home-sale-information');
    }

    public function buyerInformation(): View
    {
        return view('inner-pages.buyer-information');
    }

    public function sellerInformation(): View
    {
        return view('inner-pages.home-selling-tips');
    }

    public function homeWorth(): View
    {
        return view('inner-pages.what-is-my-home-worth');
    }

    public function realEstateProfessionals(): View
    {
        return view('inner-pages.real-estate-professionals');
    }

    public function realEstateAgent(): View
    {
        return view('theme.modern.so-do-i-need-a-real-estate-agent-in-order-to-buy-a-property');
    }

    public function landlordTenantInformation(): View
    {
        return view('theme.modern.landlord-tenant-information');
    }

    public function realEstateAgentSell(): View
    {
        return view('theme.modern.so-do-i-need-a-real-estate-agent-in-order-to-sell-a-property');
    }

    public function landlordInformation(): View
    {
        return view('theme.modern.landlord-information');
    }

    public function tenantInformation(): View
    {
        return view('theme.modern.tenant-information');
    }

    public function landlordAll(): View
    {
        return view('theme.modern.landlord-all-you-need-to-know');
    }

    public function tenantAll(): View
    {
        return view('theme.modern.tenant-all-you-need-to-know');
    }

    public function riCityTownInfo(): View
    {
        return view('theme.modern.ri-city-and-town-info');
    }

    public function maCityTownInfo(): View
    {
        return view('theme.modern.ma-city-and-town-info');
    }

    public function riEviction(): View
    {
        return view('theme.modern.ri-eviction');
    }

    public function maEviction(): View
    {
        return view('theme.modern.ma-eviction');
    }

    public function riDocuments(): View
    {
        return view('theme.modern.ri-free-leases-and-other-documents');
    }

    public function maDocuments(): View
    {
        return view('theme.modern.ma-free-leases-and-other-documents');
    }

    public function riLeadFire(): View
    {
        return view('theme.modern.ri-lead-and-fire-law');
    }

    public function maLeadFire(): View
    {
        return view('theme.modern.ma-lead-and-fire-law');
    }

    public function riLocalLaws(): View
    {
        return view('theme.modern.ri-links-to-local-laws');
    }

    public function maLocalLaws(): View
    {
        return view('theme.modern.ma-links-to-local-laws');
    }

    public function riScreeningTools(): View
    {
        return view('theme.modern.ri-screening-tools');
    }

    public function maScreeningTools(): View
    {
        return view('theme.modern.ma-screening-tools');
    }

    public function riUtilities(): View
    {
        return view('theme.modern.ri-utility-information');
    }

    public function maUtilities(): View
    {
        return view('theme.modern.ma-utility-information');
    }
}
