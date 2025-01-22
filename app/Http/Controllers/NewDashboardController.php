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

class NewDashboardController extends Controller
{
    public function index(Request $request) {
        return view('dashboard.index');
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

    public function removeFavoriteProperties(Ad $ad) {
		$user = Auth::user();
        $user->favourite_ads()->detach($ad);
        return redirect()->route('new-dashboard.favorite.properties')
            ->with('success', "Your favorite property has been removed!");
    }
}
