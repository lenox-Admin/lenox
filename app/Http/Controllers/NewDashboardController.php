<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Contact_query;
use App\Media;
use App\SaveSearch;
use App\SharedProperty;
use App\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;

class NewDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        return view('dashboard.index', compact('user'));
    }

    public function favoriteProperties(): View
    {
        $title = trans('app.favorite_ads');
        $user = Auth::user();
        $ads = $user->favourite_ads()
            ->with('city', 'country', 'state')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('dashboard.favorite.properties', ['ads' => $ads]);
    }

    public function sharedProperties(): View
    {
        $title = trans('app.favorite_ads');
        $user = Auth::user();
        $sharedProperties = $user->sharedProperties()
            ->with('ad')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('dashboard.shared-properties', ['sharedProperties' => $sharedProperties]);
    }

    /**
     * myProperties
     *
     * @return void
     */
    public function myProperties(Request $request)
    {
        $user = Auth::user();
        if ($request->ajax()) {
            $userAdsBuilder = $user->ads()
                ->with('city', 'country', 'state')
                ->orderByRaw('CASE WHEN status = 1 THEN 0 ELSE 1 END') // 👈 put status=1 first
                ->orderBy('status') // 👈 dynamic sort for all other statuses
                ->orderByDesc('updated_at')  // Sort active ads by most recent activity
                ->orderByDesc('id');             // Then sort by id descending for others
            // ->paginate ( 20 );
            if ($request->has('search') && ! empty($request->search)) {
                // Normalize input: remove new lines, extra spaces
                $normalizedSearch = preg_replace('/\s+/', ' ', trim($request->search));
                // Split by commas or spaces
                $searchTerms = preg_split('/[\s,]+/', $normalizedSearch);

                $userAdsBuilder->where(function ($subQuery) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $term = trim($term);
                        if ($term === '') {
                            continue;
                        }

                        $subQuery->orWhere('title', 'like', "%{$term}%")
                            ->orWhere('street_num', 'like', "%{$term}%")
                            ->orWhere('street_type', 'like', "%{$term}%")
                            ->orWhereHas('city', function ($query) use ($term) {
                                $query->where('city_name', 'like', "%{$term}%");
                            })
                            ->orWhereHas('state', function ($query) use ($term) {
                                $query->where('state_name', 'like', "%{$term}%");
                            })
                            ->orWhere('zipcode', 'like', "%{$term}%")
                            ->orWhere('price', 'like', "%{$term}%")
                            ->orWhere('street_name', 'like', "%{$term}%");
                    }
                });
            }

            if (! empty($request->sale_type)) {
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
     */
    public function changePropertyStatus(Request $request, Ad $ad): JsonResponse
    {
        $newStatus = $request->status ?? 0;

        // If changing from inactive to active, update activated_at
        if ($ad->status != 1 && $newStatus == 1) {
            $ad->activated_at = now();
        }

        $ad->status = $newStatus;
        $ad->save();

        return response()->json(['success' => true, 'message' => 'Property status has been changed!']);
    }


    public function reactivateMarketing(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);

        $now = Carbon::now()->startOfDay();
        $start = Carbon::parse($ad->start_date)->startOfDay();
        $end = Carbon::parse($ad->end_date)->startOfDay();

        // Calculate remaining days (if any)
        $daysTotal = $start->diffInDays($end) + 1;
        $daysUsed = $start->diffInDays($now) + 1;
        $daysLeft = $end->isPast() ? 0 : $now->diffInDays($end) + 1;

        if ($daysLeft < 1) {
            return response()->json([
                'message' => 'Marketing period has ended. Extend it first.',
            ], 400);
        }

        $ad->status = 1; // Active
        $ad->save();

        return response()->json([
            'message' => 'Property re-activated successfully.',
        ]);
    }

    /**
     * extendMarketingDays
     */
    public function extendMarketingDays(Request $request, Ad $ad): JsonResponse
    {
        $reactivate = $request->has('reactivate_mode');
        $customDate = $request->input('marketing_date');

        if (! $customDate) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid date!',
            ]);
        }

        if ($reactivate) {
            // Set status to active
            $ad->status = 1;

            // If extend30 flag is present
            if ($request->has('extend30')) {
                $today = now()->startOfDay();
                $endDate = $ad->end_date ? \Carbon\Carbon::parse($ad->end_date)->startOfDay() : $today;

                if ($endDate->lt($today)) {
                    // If expired, start from today
                    $endDate = $today->copy()->addDays(30);
                } else {
                    // If still valid, add 30 days from current end_date
                    $endDate = $endDate->copy()->addDays(30);
                }

                $ad->end_date = $endDate->toDateString();
            } else {
                // Use custom date
                $ad->end_date = $customDate;
            }
        } else {
            // Non-reactivate case – just update end_date
            $ad->end_date = $customDate;
        }

        $ad->save();

        return response()->json([
            'success' => true,
            'message' => 'Marketing campaign successfully extended until '.$ad->end_date
        ]);
    }


    /**
     * storeOpenHouseDetails
     */
    public function storeOpenHouseDetails(Request $request, Ad $ad): JsonResponse
    {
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

    public function favoriteAgents(): View
    {
        $user = Auth::user();
        $favUsers = $user->favoriteAgents()
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('dashboard.favorite.agents', ['favUsers' => $favUsers]);
    }

    public function favoriteProfessionals(): View
    {
        $user = Auth::user();
        $favUsers = $user->favoriteProfessionals()
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('dashboard.favorite.professionals', ['favUsers' => $favUsers]);
    }

    public function removeFavoriteProperties(Ad $ad): RedirectResponse
    {
        $user = Auth::user();
        $user->favourite_ads()->detach($ad);

        return redirect()->route('new-dashboard.favorite.properties')
            ->with('success', 'Your favorite property has been removed!');
    }

    public function leadsList(): View
    {
        $user = Auth::user();
        $user_id = $user->id;
        if ($user->user_type != 'admin') {
            $leads = Contact_query::orderBy('id', 'desc')->where('user_id', $user_id)->get();
        } else {
            $leads = Contact_query::orderBy('id', 'desc')->get();
        }

        return view('dashboard.leads', ['leads' => $leads]);
    }

    public function removeLead(Contact_query $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('new-dashboard.leads.list')
            ->with('success', 'Your lead has been removed!');
    }

    public function removeFavoriteUser(User $favUser): RedirectResponse
    {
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
     * @param  Request  $request  The HTTP request containing ad ID, recipient email(s), description, and optional copy request.
     * @return \Illuminate\Http\JsonResponse JSON response indicating success or failure.
     */
    public function shareProperty(Request $request): JsonResponse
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
        if (! empty($ad)) {
            $emails = array_map('trim', explode(';', $validatedData['email']));
            foreach ($emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Mail::send('emails.share-property', [
                        'ad' => $ad,
                        'user' => $user,
                    ], function ($message) use ($email, $user) {
                        $message->to($email)
                            ->from(get_option('email_address'), get_option('site_name'))
                            ->subject($user->full_name.' has shared this listing with you from 1-800RealEstate.com');
                    });
                    SharedProperty::create([
                        'ad_id' => $ad->id,
                        'user_id' => $user->id,
                        'sent_copy' => $request->has('send_me_copy'),
                        'to_email' => $email,
                    ]);
                }
            }

            if ($request->has('send_me_copy')) {
                Mail::send('emails.share-property', [
                    'ad' => $ad,
                    'user' => $user,
                ], function ($message) use ($user) {
                    $message->to(auth()->user()->email)
                        ->from(get_option('email_address'), get_option('site_name'))
                        ->subject($user->full_name.' has shared this listing with you from 1-800RealEstate.com');
                });
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    public function shareAgent(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'agent_id' => 'required',
            'email' => 'required|string',
            'send_me_copy' => 'sometimes|accepted',
        ]);

        $loginUser = Auth::user();
        $user = User::find($request->agent_id);
        $data = [
            'user' => $user,
            'userImages' => Media::whereUserId($user->id)->whereRef('user')->get(),
        ];

        if (! empty($data)) {
            $emails = array_map('trim', explode(';', $validatedData['email']));
            foreach ($emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Mail::send('emails.share-agent', [
                        'user' => $user,
                        'userImages' => Media::whereUserId($user->id)->whereRef('user')->get(),
                        'loginUser' => $loginUser,
                    ], function ($message) use ($email, $user, $loginUser) {
                        $message->to($email)
                            ->from(get_option('email_address'), get_option('site_name'))
                            ->subject($loginUser->full_name.' has shared this agent with you from 1-800RealEstate.com');
                    });
                }
            }

            if ($request->has('send_me_copy')) {
                Mail::send('emails.share-agent', [
                    'user' => $user,
                    'userImages' => Media::whereUserId($user->id)->whereRef('user')->get(),
                    'loginUser' => $loginUser,
                ], function ($message) use ($user, $loginUser) {
                    $message->to(auth()->user()->email)
                        ->from(get_option('email_address'), get_option('site_name'))
                        ->subject($loginUser->full_name.' has shared this agent with you from 1-800RealEstate.com');
                });
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }


    /**
     * savedSearches
     */
    public function savedSearches(Request $request): View
    {
        $user = Auth::user();
        $saveSearch = SaveSearch::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('dashboard.saved-searches', ['saveSearch' => $saveSearch]);
    }

    public function removeSaveSearch($id): RedirectResponse
    {
        $user = Auth::user();
        SaveSearch::where('id', $id)->delete();

        return redirect()->back()->with('success', 'saved search removed successfully.');
    }

    public function editSaveSearch(Request $request)
    {
        $user = Auth::user();
        // Check if another record exists with the same name or query_param
        $existing = SaveSearch::where('user_id', $user->id)
            ->where('id', '!=', $request->id)
            ->where(function ($query) use ($request) {
                $query->where('name', $request->name)
                    ->orWhere('query_param', $request->queryParam);
            })
            ->first();

        if ($existing) {
            return [
                'status' => 0,
                'login' => 1,
                'msg' => 'Another saved search already exists with the same name or query.',
            ];
        }

        // If no duplicate, update the record
        SaveSearch::where('id', $request->id)->update([
            'alert' => $request->alert_frequency,
            'name' => $request->name,
        ]);

        return [
            'status' => 1,
            'login' => 1,
            'msg' => 'Saved search updated successfully.',
        ];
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

    }
}
