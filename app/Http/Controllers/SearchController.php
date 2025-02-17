<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ad;


class SearchController extends Controller
{
    /**
	 * Filter
	 */
	public function index(Request $request) {
	    $currentDate = date('Y-m-d');
	    $ads = Ad::active ()
			->with('city')
	        ->where([
                ['start_date', '<=', "$currentDate"],
                ['end_date','>=', "$currentDate"]
			]);
	    
		if ($request->city) {
			$ads = $ads->whereHas('city', function ($query) use ($request) {
				$query->where('city_name','LIKE', "%$request->city%");
			});
		} else if ($request->searchTerms) {
			$ads = $ads->where ( function ($ads) use ($request) {
                $ads->where('title','like', "%{$request->searchTerms}%")
					->orWhere('description','like', "%{$request->searchTerms}%")
                    ->orWhere('zipcode', 'LIKE', $request->searchTerms)
                    ->orWhere ( 'street_num', 'LIKE', $request->searchTerms )
                    ->orWhere ( 'street_name', 'LIKE', $request->searchTerms )
                    ->orWhereIn( 'street_name', explode(' ', $request->searchTerms) );
			});
		}
		if ($request->q_new){
            $ads = $ads->where(function($ads) use($request){
                $ads->where('title','like', "%{$request->q_new}%")->orWhere('description','like', "%{$request->q_new}%");
            });
        }
		if ($request->type) {
			$ads = $ads->whereIn('type', $request->type);
		}
		if ($request->sale_type) {
			$ads = $ads->whereIn('sale_type', $request->sale_type);
		}
		if ($request->comm_type) {
			$ads = $ads->whereIn('comm_type', $request->comm_type);
		}
		if ($request->land_type) {
			$ads = $ads->whereIn('land_type', $request->land_type);
		}
		if ($request->category) {
            $ads = $ads->whereCategory ( $request->category );
		}
		if ($request->address) {
			$ads = $ads->whereAddress ( $request->street_name )->orWhere('street_num', 'LIKE', $request->street_name);
		}
		if ($request->state) {
			// $ads = $ads->whereStateId ( $request->state );
			// $ads = $ads->whereHas('state', function ($query) use ($request) {
			// 	$query->where('state_name', $request->city);
			// });
		}
		
		if ($request->beds) {
			$ads = $ads->where ( 'beds', '>=', $request->beds );
		}
		if ($request->attached_bath) {
			$ads = $ads->where ( 'attached_bath', '>=', $request->attached_bath );
		}
		if ($request->min_price) {
			$ads = $ads->where ( 'price', '>=', $request->min_price );
		}
		if ($request->max_price) {
			$ads = $ads->where ( 'price', '<=', $request->max_price );
		}
		if ($request->min_sqft) {
			$ads = $ads->where ( 'square_unit_space', '>=', $request->min_sqft );
		}
		if ($request->max_sqft) {
			$ads = $ads->where ( 'square_unit_space', '<=', $request->max_sqft );
		}
		if ($request->zipcode) {
			$ads = $ads->where('zipcode', $request->zipcode );
		}
		
		if ( $request->category == 'residential_rental' ) {
            $ads = $ads->orderBy ( 'price', 'asc' )->whereCategory( 'residential_rental' );
        } else if ( $request->category == 'residential_sale' ) {
            $ads = $ads->orderBy ( 'price', 'asc' )->whereCategory( 'residential_sale' );
        } else if ( $request->category == 'commercial_rental' ) {
            $ads = $ads->orderBy ( 'price', 'asc' )->whereCategory( 'commercial_rental' );
        } else if ( $request->category == 'commercial_sale' ) {
            $ads = $ads->orderBy ( 'price', 'asc' )->whereCategory( 'commercial_sale' );
        } else {
            $ads = $ads->orderBy ( 'price', 'asc' );
        }

		$ads_per_page = get_option('ads_per_page');
		$ads = $ads->orderBy ( 'price', 'asc' );
		$ads = $ads->paginate($ads_per_page);
		$map_ads = $ads->where('status', 1);
				
		$title = trans ( 'app.search_properties' );
		
        return view('landing.search-results', compact ('ads','title', 'map_ads'));
		// return view ( $this->theme . 'listing', compact ( 'ads', 'title', 'map_ads' ) );
	}
}
