<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ad;
use App\Services\SearchService;

class SearchController extends Controller
{
    /**
	 * Filter
	 */
	public function index(Request $request) {
	    if($request->ajax()) {
			$ads = SearchService::getSearchResults($request);
			return response()->json(['success' => true, 'html' => view('components.landing.search-results-widget', compact('ads'))->render()]);
		}
        return view('landing.search-results');
	}
}
