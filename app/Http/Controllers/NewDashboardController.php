<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Contact_query;
use App\Payment;
use App\Report_ad;
use App\User;
use Illuminate\Http\Request;
use Session;
use App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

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
            'description' => 'required|string',
            'send_me_copy' => 'sometimes|accepted',
        ]);
        $user = Auth::user();
        $ad = $user->favourite_ads()
            ->with('city', 'country', 'state')
            ->where('ads.id', $validatedData['adId'])
            ->orderBy('id', 'desc')
            ->first();

        if ($ad) {
            $ad->image_url = DB::table('media')->where('ad_id', $ad->id)->value('media_name');
        } else {
            $ad = null;
        }

        $emails = array_map('trim', explode(';', $validatedData['email']));

        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Mail::send('emails.share-property', [
                    'ad' => $ad,
                    'description' => $validatedData['description'],
                ], function ($message) use ($email, $ad) {
                    $message->to($email)
                        ->subject('Property Shared: ' . $ad->title);
                });
            }
        }

        if ($request->has('send_me_copy')) {
            Mail::send('emails.share-property', [
                'ad' => $ad,
                'description' => $validatedData['description'],
            ], function ($message) use ($request, $ad) {
                $message->to(auth()->user()->email)
                    ->subject('Property Shared: ' . $ad->title);
            });
        }

        return response()->json(['success' => true]);
    }
}
