<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Contact_query;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;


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
        
            if ($request->has('status') && !empty($request->status)) {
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
}
