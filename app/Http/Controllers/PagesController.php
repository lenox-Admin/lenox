<?php

namespace App\Http\Controllers;

use App\Contact_query;
use App\Media;
use App\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function howitworks(): View
    {
        return view('inner-pages.how-it-works');
    }

    public function needAgentToSellProperty(): View
    {
        return view('inner-pages.agent-to-sell-property');
    }

    public function needAgentToBuyProperty(): View
    {
        return view('inner-pages.agent-to-buy-property');
    }

    public function aboutUs(): View
    {
        return view('inner-pages.about-us');
    }

    public function contactUs(): View
    {
        return view('inner-pages.contact-us');
    }

    public function contactUsPost(Request $request): JsonResponse
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|email',
            'question' => 'required',
            'message' => 'required',
            'captcha' => 'required|captcha',
        ];
        $messages = [
            'captcha.captcha' => 'The CAPTCHA code is incorrect. Please try again.',
        ];
        $request->validate($rules, $messages);
        Contact_query::create(array_only($request->input(), ['name', 'email', 'question', 'message']));
        try {
            Mail::send('emails.reply_by_email', ['data' => $request->all()], function ($m) {
                $m->from(get_option('email_address'), get_option('site_name'));
                $m->to('karan.jadav@growexx.com')->subject('Testing');
            });
        } catch (\Exception $e) {
            Log::error($e);
        }

        return response()->json(['message' => trans('app.your_message_has_been_sent')]);
    }

    public function reloadCaptcha(): JsonResponse
    {
        // the generated type will be stored in the captchaImage
        $captchaImage = captcha_img('flat');

        // Return JSON response with the generated captcha image
        return response()->json(['captcha' => $captchaImage]);
    }

    public function realestateagent(): View
    {
        return view('inner-pages.realestateagent');
    }

    /**
     * getUserListingPages
     *
     * @param  mixed  $pageSlug
     */
    public function getUserListingPages(Request $request, $pageSlug): View
    {
        $users = User::select(
            'id', 'name', 'user_type', 'email', 'mobile', 'address', 'website', 'office', 'photo', 'agent_logo', 'description',
            'city', 'state', 'zip', 'fax', 'company', 'title', 'years_bus', 'video', 'asp', 'asp2', 'asp3', 'asp4', 'asp5',
            'mh', 'th', 'wh', 'rh', 'fh', 'twitter', 'facebook', 'instagram', 'first_name', 'last_name'
        );
        if ($request->user_type) {
            $users->where('user_type', $request->user_type);
        }
        if ($request->category) {
            $users->where('category', $request->category);
        }
        if ($request->subcat) {
            $users->where('subcat', $request->subcat);
        }

        if (! empty($request->street_number)) {
            $users->where(function ($query) use ($request) {
                $query->where('street_num', 'LIKE', "%$request->street_number%")
                    ->where('street_name', 'LIKE', "%$request->street_name%")
                    ->where('street_type', 'LIKE', "%$request->street_type%")
                    ->where('city', 'LIKE', "%{$request->city}%");
                // ->Where('zipcode', $request->zipcode);
            });
        } elseif ($request->city || $request->state || $request->zipcode) {
            if ($request->city) {
                $users->where('city', 'LIKE', "%{$request->city}%");
            }
            if ($request->state) {
                $users->where('state', 'LIKE', "%{$request->state}%");
            }
            if ($request->zipcode) {
                $users->where('zip', 'LIKE', "%{$request->zipcode}%");
            }
        } elseif (! empty($request->q)) {
            $users->where(function ($query) use ($request) {
                $query->where('name', 'LIKE', "%{$request->q}%")
                    ->orWhere('zip', 'LIKE', "%{$request->q}%");
            });
        }

        if($request->input('city') != ""){
            $cityName = $request->input('city');
        }else{
            $cityName = "United States";
        }

        $users = $users->get();

        return view('inner-pages.agent-prof-listing', ['users' => $users, 'pageSlug' => $pageSlug, 'cityName' => $cityName]);
        // return view($this->theme . $pageSlug, compact('users'));
    }

    public function agentAd(User $user): View
    {
        $data = [
            'user' => $user,
            'userImages' => Media::whereUserId($user->id)->whereRef('user')->get(),
        ];

        return view('inner-pages.agent-detail', $data);
    }

    public function shareAgentAd(User $user): View
    {
        $data = [
            'user' => $user,
            'userImages' => Media::whereUserId($user->id)->whereRef('user')->get(),
        ];

        return view('components.dashboard.share-agent-modal', $data);
    }

    public function brokers(): View
    {
        return view('inner-pages.brokers');
    }

    public function realEstateAttorneys(): View
    {
        return view('inner-pages.real-estate-attorneys');
    }

    public function inspectors(): View
    {
        return view('inner-pages.home-inspection-companies');
    }

    public function photographers(): View
    {
        return view('inner-pages.photographers');
    }

    public function videographers(): View
    {
        return view('inner-pages.videographers');
    }

    public function insuranceAgent(): View
    {
        return view('inner-pages.insurance-agent');
    }

    public function appraisers(): View
    {
        return view('inner-pages.appraisers');
    }

    public function propertymanagement(): View
    {
        return view('inner-pages.property-management');
    }

    public function homeimprovement(): View
    {
        return view('inner-pages.home-improvement');
    }

    public function alarms(): View
    {
        $data = trans('inner-pages.home-improvements.alarm-companies');
        $data += [
            'subcat' => 'alarms',
            'listing' => 'alarmlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function appliances(): View
    {
        $data = trans('inner-pages.home-improvements.appliance-repair');
        $data += [
            'subcat' => 'appliances',
            'listing' => 'appliancelisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function carpets(): View
    {
        $data = trans('inner-pages.home-improvements.carpet-install-cleaning');
        $data += [
            'subcat' => 'carpets',
            'listing' => 'carpetlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function driveways(): View
    {
        $data = trans('inner-pages.home-improvements.driveway-paving-sealing');
        $data += [
            'subcat' => 'driveways',
            'listing' => 'drivewaylisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function electricians(): View
    {
        $data = trans('inner-pages.home-improvements.electrical-contractors');
        $data += [
            'subcat' => 'electricians',
            'listing' => 'electricianlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function fences(): View
    {
        $data = trans('inner-pages.home-improvements.fencing-companies');
        $data += [
            'subcat' => 'fences',
            'listing' => 'fencelisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function garages(): View
    {
        $data = trans('inner-pages.home-improvements.garage-door-companies');
        $data += [
            'subcat' => 'garages',
            'listing' => 'garagelisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function contractors(): View
    {
        $data = trans('inner-pages.home-improvements.general-contractors');
        $data += [
            'subcat' => 'contractors',
            'listing' => 'contractorlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function gutters(): View
    {
        $data = trans('inner-pages.home-improvements.gutter-install-cleaning');
        $data += [
            'subcat' => 'gutters',
            'listing' => 'gutterlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function handymen(): View
    {
        $data = trans('inner-pages.home-improvements.handyman');
        $data += [
            'subcat' => 'handymen',
            'listing' => 'handymenlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function theaters(): View
    {
        $data = trans('inner-pages.home-improvements.home-theater');
        $data += [
            'subcat' => 'theaters',
            'listing' => 'theaterlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function hvac(): View
    {
        $data = trans('inner-pages.home-improvements.hvac-specialists');
        $data += [
            'subcat' => 'hvac',
            'listing' => 'hvaclisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function landscaping(): View
    {
        $data = trans('inner-pages.home-improvements.landscaping-tree-service');
        $data += [
            'subcat' => 'landscapers',
            'listing' => 'landscapinglisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function moving(): View
    {
        $data = trans('inner-pages.home-improvements.moving-companies');
        $data += [
            'subcat' => 'moving',
            'listing' => 'movinglisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function painting(): View
    {
        $data = trans('inner-pages.home-improvements.painting-companies');
        $data += [
            'subcat' => 'painting',
            'listing' => 'paintinglisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function pest(): View
    {
        $data = trans('inner-pages.home-improvements.pest-control');
        $data += [
            'subcat' => 'pest',
            'listing' => 'pestlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function plumbing(): View
    {
        $data = trans('inner-pages.home-improvements.plumbing-companies');
        $data += [
            'subcat' => 'plumbing',
            'listing' => 'plumbinglisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function pool(): View
    {
        $data = trans('inner-pages.home-improvements.pool-companies');
        $data += [
            'subcat' => 'pool',
            'listing' => 'poollisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function roofing(): View
    {
        $data = trans('inner-pages.home-improvements.roofing-companies');
        $data += [
            'subcat' => 'roofing',
            'listing' => 'roofinglisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function septic(): View
    {
        $data = trans('inner-pages.home-improvements.septic-services');
        $data += [
            'subcat' => 'septic',
            'listing' => 'septiclisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function siding(): View
    {
        $data = trans('inner-pages.home-improvements.siding-companies');
        $data += [
            'subcat' => 'siding',
            'listing' => 'sidinglisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function tile(): View
    {
        $data = trans('inner-pages.home-improvements.tile-contractors');
        $data += [
            'subcat' => 'tile',
            'listing' => 'tilelisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function window(): View
    {
        $data = trans('inner-pages.home-improvements.window-contractors');
        $data += [
            'subcat' => 'window',
            'listing' => 'windowlisting',
        ];

        return view('inner-pages.home-improvements-inner', $data);
    }

    public function propDetail(): View
    {
        $data = trans('inner-pages.home-improvements.window-contractors');

        return view('inner-pages.property-detail', $data);
    }

    public function landlordAll(): View
    {
        return view('inner-pages.landlord-all-you-need-to-know');
    }

    public function tenantAll(): View
    {
        return view('inner-pages.tenant-all-you-need-to-know');
    }

    public function landlordTenantInformation(): View
    {
        return view('inner-pages.landlord-tenant-information');
    }

    public function landlordInformation(): View
    {
        return view('inner-pages.landlord-information');
    }

    public function tenantInformation(): View
    {
        return view('inner-pages.tenant-information');
    }

    public function openhouses(): View
    {
        return view('inner-pages.open-houses');
    }

    public function riLeadFire(): View
    {
        return view('inner-pages.ri-lead-and-fire-law');
    }

    public function maLeadFire(): View
    {
        return view('inner-pages.ma-lead-and-fire-law');
    }

    public function coLeadFire(): View
    {
        return view('inner-pages.co-lead-and-fire-law');
    }

    public function riScreeningTools(): View
    {
        return view('inner-pages.ri-screening-tools');
    }

    public function maScreeningTools(): View
    {
        return view('inner-pages.ma-screening-tools');
    }

    public function coScreeningTools(): View
    {
        return view('inner-pages.co-screening-tools');
    }

    public function riEviction(): View
    {
        return view('inner-pages.ri-eviction');
    }

    public function maEviction(): View
    {
        return view('inner-pages.ma-eviction');
    }

    public function coEviction(): View
    {
        return view('inner-pages.co-eviction');
    }

    public function riCityTownInfo(): View
    {
        return view('inner-pages.ri-city-and-town-info');
    }

    public function maCityTownInfo(): View
    {
        return view('inner-pages.ma-city-and-town-info');
    }

    public function coCityTownInfo(): View
    {
        return view('inner-pages.co-city-and-town-info');
    }

    public function riLocalLaws(): View
    {
        return view('inner-pages.ri-links-to-local-laws');
    }

    public function maLocalLaws(): View
    {
        return view('inner-pages.ma-links-to-local-laws');
    }

    public function coLocalLaws(): View
    {
        return view('inner-pages.co-links-to-local-laws');
    }

    public function riUtilities(): View
    {
        return view('inner-pages.ri-utility-information');
    }

    public function maUtilities(): View
    {
        return view('inner-pages.ma-utility-information');
    }

    public function coUtilities(): View
    {
        return view('inner-pages.co-utility-information');
    }

    public function riDocuments(): View
    {
        return view('inner-pages.ri-free-leases-and-other-documents');
    }

    public function maDocuments(): View
    {
        return view('inner-pages.ma-free-leases-and-other-documents');
    }

    public function coDocuments(): View
    {
        return view('inner-pages.co-free-leases-and-other-documents');
    }

    public function realStateAgentListing(): View
    {
        return view('inner-pages.real-state-agent-listing');
    }

    public function ownerprofileSetup(): View
    {
        return view('inner-pages.owner-profile-setup');
    }

    public function businessprofileSetup(): View
    {
        return view('inner-pages.business-profile-setup');
    }

    public function realestateagentprofileSetup(): View
    {
        return view('inner-pages.realestateagent-profile-setup');
    }

    public function ownerAd(User $user): View
    {
        $data = [
            'user' => $user,
            'userImages' => Media::whereUserId($user->id)->whereRef('user')->get(),
        ];

        return view('inner-pages.owner-detail', $data);
    }
}
