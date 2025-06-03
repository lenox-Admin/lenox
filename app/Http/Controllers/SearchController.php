<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Favorite;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Filter
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $ads = SearchService::getSearchResults($request);
            if ($ads->count() == 1 && $request->street_number) {
                return response()->json(['success' => true, 'redirectTo' => route('single_ad', $ads->first()->slug)]);
            }

            return response()->json(['success' => true, 'html' => view('components.landing.search-results-widget', compact('ads'))->render()]);
        }

        return view('landing.search-results');
    }

    /**
     * @return array
     */
    public function saveAdAsFavorite(Request $request)
    {
        if (! Auth::check()) {
            return ['status' => 0, 'msg' => trans('app.error_msg'), 'redirect_url' => route('login')];
        }

        $user = Auth::user();

        $slug = $request->slug;
        $ad = Ad::whereSlug($slug)->first();

        if ($ad) {
            $get_previous_favorite = Favorite::whereUserId($user->id)->whereAdId($ad->id)->first();
            if (! $get_previous_favorite) {
                Favorite::create(['user_id' => $user->id, 'ad_id' => $ad->id]);

                return ['status' => 1, 'action' => 'added', 'msg' => "<img src='".asset('assets/img/heart-rounded-checked.svg')."' alt='heart icon'>"];
            } else {
                $get_previous_favorite->delete();

                return ['status' => 1, 'action' => 'removed', 'msg' => "<img src='".asset('assets/img/heart-rounded.svg')."' alt='heart icon'>"];
            }
        }

        return ['status' => 0, 'msg' => trans('app.error_msg')];
    }
}
