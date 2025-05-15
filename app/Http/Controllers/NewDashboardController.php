<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Contact_query;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use App\SaveSearch;
use \App\Constants;
use App\Services\SearchService;
use Illuminate\Support\Facades\View;

class NewDashboardController extends Controller
{
    public function index(Request $request) {
        $user = Auth::user();
        return view('dashboard.index', compact('user'));
    }

    public function favoriteProperties() {
        $title = trans ('app.favorite_ads');
		$user = Auth::user();
		$ads = $user->favourite_ads()
            ->with('city', 'country', 'state')
            ->orderBy ('id', 'desc')
            ->paginate ( 20 );

		return view('dashboard.favorite.properties', ['ads' => $ads]);
    }

    /**
     * myProperties
     *
     * @param  mixed $request
     * @return void
     */
    public function myProperties(Request $request) {
		$user = Auth::user();
        if($request->ajax()) {
            $userAdsBuilder = $user->ads()
                ->with('city', 'country', 'state')
                ->orderBy ('id', 'desc');
                // ->paginate ( 20 );
            if ($request->has('search') && !empty($request->search)) {
                $userAdsBuilder->where(function($subQuery) use ($request) {
                    $subQuery->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('street_num', 'like', '%' . $request->search . '%')
                        ->orWhere('street_name', 'like', '%' . $request->search . '%');
                });
            }

            if(!empty($request->sale_type)) {
                $userAdsBuilder->where('sale_type', $request->sale_type);
            }

            if ($request->has('status') && $request->status != '') {
                $userAdsBuilder->where('status', $request->status);
            }

            return DataTables::of($userAdsBuilder)
                    ->addColumn('row_html', function ($ad) {
                        return view('components.dashboard.property-list-items', compact('ad'))->render();
                    })
                    ->rawColumns(['row_html'])
                    ->make(true);
        }

		return view('dashboard.property-list');
    }

    /**
     * changePropertyStatus
     *
     * @param  mixed $request
     * @param  mixed $ad
     * @return void
     */
    public function changePropertyStatus(Request $request, Ad $ad) {
        $ad->status = $request->status ?? 0;
        $ad->save();
        return response()->json(['success' => true, 'message' => 'Property status has been changed!']);
    }

    /**
     * extendMarketingDays
     *
     * @param  mixed $request
     * @param  mixed $ad
     * @return void
     */
    public function extendMarketingDays(Request $request, Ad $ad) {
        if (!$request->filled('marketing_date')) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid date!'
            ]);
        }
        $ad->end_date = $request->marketing_date;
        $ad->save();
        return response()->json(['success' => true, 'message' => 'Marketing campaign successfully extended until '. $request->marketing_date]);
    }

    /**
     * storeOpenHouseDetails
     *
     * @param  mixed $request
     * @param  mixed $ad
     * @return void
     */
    public function storeOpenHouseDetails(Request $request, Ad $ad) {
        $today = now()->format('Y-m-d'); // Get today's date

        // Validate input fields
        $validatedData = $request->validate([
            'openhouse_date' => ['required', 'date', "after_or_equal:$today"], // Date must be today or future
            'openhouse_time' => ['required', 'date_format:H:i', 'not_in:00:00'], // Time must not be 00:00
            'openhouse_finish' => ['required', 'date_format:H:i', 'not_in:00:00'], // Finish time must not be 00:00
        ], [
            'openhouse_date.required' => 'The open house date is required.',
            'openhouse_date.date' => 'Please provide a valid date.',
            'openhouse_date.after_or_equal' => 'The open house date cannot be in the past.',

            'openhouse_time.required' => 'The start time is required.',
            'openhouse_time.date_format' => 'Invalid time format. Use HH:MM.',
            'openhouse_time.not_in' => 'The start time cannot be 00:00.',

            'openhouse_finish.required' => 'The finish time is required.',
            'openhouse_finish.date_format' => 'Invalid time format. Use HH:MM.',
            'openhouse_finish.not_in' => 'The finish time cannot be 00:00.',
        ]);

        // Update Ad model with validated data
        $ad->update([
            'openhouse_date' => $validatedData['openhouse_date'],
            'openhouse_time' => $validatedData['openhouse_time'],
            'openhouse_finish' => $validatedData['openhouse_finish'],
        ]);

        return response()->json(['success' => true, 'message' => 'Open house details updated successfully!']);
    }

    public function favoriteAgents() {
        $user = Auth::user();
		$favUsers = $user->favoriteAgents()
            ->orderBy ('id', 'desc')
            ->paginate (20);
		return view('dashboard.favorite.agents', ['favUsers' => $favUsers]);
    }

    public function favoriteProfessionals() {
        $user = Auth::user();
		$favUsers = $user->favoriteProfessionals()
            ->orderBy ('id', 'desc')
            ->paginate (20);
		return view('dashboard.favorite.professionals', ['favUsers' => $favUsers]);
    }

    public function removeFavoriteProperties(Ad $ad) {
		$user = Auth::user();
        $user->favourite_ads()->detach($ad);
        return redirect()->route('new-dashboard.favorite.properties')
            ->with('success', "Your favorite property has been removed!");
    }

    public function leadsList() {
        $user = Auth::user ();
        $user_id = $user->id;
        if($user->user_type != "admin") {
            $leads = Contact_query::orderBy('id', 'desc')->where('user_id', $user_id)->get();
        } else {
            $leads = Contact_query::orderBy('id', 'desc')->get();
        }

		return view('dashboard.leads', ['leads' => $leads]);
    }

    public function removeLead(Contact_query $lead) {
        $lead->delete();
        return redirect()->route('new-dashboard.leads.list')
            ->with('success', "Your lead has been removed!");
    }

    public function removeFavoriteUser(User $favUser) {
        $user = Auth::user();
        $userType = ($favUser->user_type == 'agent') ? 'Agent' : 'Professional';
        $user->favoriteUsers()->detach($favUser);
        return redirect()->back()->with('success', "$userType removed from favorites.");
    }

    /**
     * Share a property via email.
     *
     * This function allows a user to share a favorite property with multiple email recipients.
     * The user can also request to receive a copy of the email.
     *
     * @param Request $request The HTTP request containing ad ID, recipient email(s), description, and optional copy request.
     * @return \Illuminate\Http\JsonResponse JSON response indicating success or failure.
     */
    public function shareProperty(Request $request)
    {
        $validatedData = $request->validate([
            'adId' => 'required|exists:ads,id',
            'email' => 'required|string',
            // 'description' => 'required|string',
            'send_me_copy' => 'sometimes|accepted',
        ]);
        $user = Auth::user();
        $ad = Ad::with('city', 'country', 'state')
            ->where('id', $validatedData['adId'])
            ->first();
        if(!empty($ad)) {
            $emails = array_map('trim', explode(';', $validatedData['email']));
            foreach ($emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Mail::send('emails.share-property', [
                        'ad' => $ad,
                        'user' => $user
                    ], function ($message) use ($email, $ad, $user) {
                        $message->to($email)
                            ->from(get_option('email_address'), get_option('site_name'))
                            ->subject($user->full_name . ' has shared this listing with you from 1-800RealEstate.com');
                    });
                }
            }

            if ($request->has('send_me_copy')) {
                Mail::send('emails.share-property', [
                    'ad' => $ad,
                    'user' => $user
                ], function ($message) use ($request, $ad, $user) {
                    $message->to(auth()->user()->email)
                        ->from(get_option('email_address'), get_option('site_name'))
                        ->subject($user->full_name . ' has shared this listing with you from 1-800RealEstate.com');
                });
            }

            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    /**
     * savedSearches
     *
     * @param  mixed $request
     * @return void
     */
    public function savedSearches(Request $request) {
        $user = Auth::user();
        $saveSearch = SaveSearch::where('user_id', $user->id)
            ->orderBy ('id', 'desc')
            ->paginate (20);
		return view('dashboard.saved-searches', ['saveSearch' => $saveSearch]);
    }

    public function removeSaveSearch($id) {
        $user = Auth::user();
        SaveSearch::where('id', $id)->delete();
        return redirect()->back()->with('success', "saved search removed successfully.");
    }

    public function editSaveSearch(Request $request) {
        $user = Auth::user();
        SaveSearch::where('id', $request->id)->update(['alert' => $request->alert_frequency, 'name' => $request->name]);
        /*try{
            if ($request->alert_frequency === 'rightAway') {
                $data = SaveSearch::where('id', $request->id)->first()->toArray();
                Mail::send('emails.save_search_email', ['data' =>  $data], function ($m) {
                    $m->from(get_option('email_address'), get_option('site_name'));
                    $m->to(\App\Constants::RECIPIENTS)->subject('Save Search Alert');
                });
            }
        } catch (\Exception $e)  {
            Log::error($e);
        }*/
        return redirect()->back()->with('success', "saved search updated successfully.");
    }
}
