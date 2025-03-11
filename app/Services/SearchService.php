<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Ad;
use Illuminate\Database\Eloquent\Builder;


class SearchService
{
    public static function getSearchResults($request) {
    try{
        $currentDate = date('Y-m-d');
	    $currentDate = now()->toDateString(); // Ensures correct format (YYYY-MM-DD)
        $ads = Ad::active()
            ->select([
                'id', 'title', 'description', 'slug', 'street_num', 'street_name', 'city_id', 'state_id', 'zipcode', 'user_id',
                'price', 'attached_bath', 'beds', 'square_unit_space', 'sale_type', 'openhouse_date', 'openhouse_time', 'openhouse_finish',
                \DB::raw("CASE 
                    WHEN lot_size_unit = 'acre' THEN lot_size * 43560 
                    ELSE lot_size 
                END AS lot_size_in_sqft") // Alias created
            ])
            ->with(['city:id,city_name', 'state:id,state_name', 'user', 'media_img'])
            ->whereDate('start_date', '<=', $currentDate)
            ->whereDate('end_date', '>=', $currentDate)

            // Use `WHERE` instead of `HAVING`
            ->when($request->has('min_lot_size') && !empty($request->min_lot_size), function ($query) use ($request) {
                return $query->whereRaw("(CASE 
                    WHEN lot_size_unit = 'acre' THEN lot_size * 43560 
                    ELSE lot_size 
                END) >= ?", [$request->min_lot_size]);
            })

            ->when($request->has('max_lot_size') && !empty($request->max_lot_size), function ($query) use ($request) {
                return $query->whereRaw("(CASE 
                    WHEN lot_size_unit = 'acre' THEN lot_size * 43560 
                    ELSE lot_size 
                END) <= ?", [$request->max_lot_size]);
            });

        $ads = self::applyFilters($ads, $request);
		$ads_per_page = get_option('ads_per_page');
		$ads = $ads->orderBy ('price', 'asc');
		$ads = $ads->paginate($ads_per_page);

        return $ads;
    } catch (\Exception $e) {
        dd($e);
    }
    }

    /**
     * Apply filters to the Ad query builder.
     *
     * @param Builder $ads The initial Ad query builder instance.
     * @param Request $request The request object containing filter parameters.
     * @return Builder The filtered Ad query builder instance.
     */
    public static function applyFilters(Builder $ads, Request $request): Builder
    {
        // Helper function to check if a value is not empty
        function isNotEmpty($value): bool
        {
            return !empty($value);
        }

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

        if (!empty($request->user_type)) {
			$ads = $ads->whereHas('user', function ($query) use ($request) {
				$query->whereIn('user_type', $request->user_type);
			});
		}
        // to check whether its studio
        if (isset($request->beds) && $request->beds == 0) {
            $ads->where('beds', $request->beds);
        }
        // Array of filterable fields and their database column names
        $filterableFields = [
            'type' => 'type',
            'sale_type' => 'sale_type',
            'comm_type' => 'comm_type',
            'land_type' => 'land_type',
            'beds' => 'beds',
            'attached_bath' => 'attached_bath',
            'min_price' => 'price',
            'max_price' => 'price',
            'min_sqft' => 'square_unit_space',
            'max_sqft' => 'square_unit_space',
            'min_year_built' => 'year_built',
            'max_year_built' => 'year_built',
            'zipcode' => 'zipcode',
        ];

        foreach ($filterableFields as $requestField => $dbField) {
            if ($request->has($requestField) && isNotEmpty($request->$requestField)) {  // Use $request->has()
                $value = $request->$requestField;

                if (is_array($value)) {
                    $ads->whereIn($dbField, $value);
                } else {
                    switch ($requestField) { // Use a switch for cleaner range checks
                        case 'min_price':
                        case 'min_sqft':
                        case 'beds':
                        case 'attached_bath':
                            $ads->where($dbField, '>=', $value);
                            break;
                        case 'max_price':
                        case 'max_sqft':
                            $ads->where($dbField, '<=', $value);
                            break;
                        default:
                            $ads->where($dbField, $value);
                    }
                }
            }
        }

        if ($request->has('keyword') && isNotEmpty($request->keyword)) {
            $keywords = explode(',', $request->keyword);
            $keywords = array_map('trim', $keywords); // Remove extra spaces
        
            $ads->where(function ($query) use ($keywords) {
                foreach ($keywords as $word) {
                    $query->orWhere('description', 'LIKE', "%{$word}%");
                }
            });
        }
        
        // Optimized category-based ordering
        $categoryOrder = [
            'residential_rental',
            'residential_sale',
            'commercial_rental',
            'commercial_sale',
            'land_sale',
        ];

        $orderBy = !empty($request->sortBy) ? $request->sortBy : 'desc';
        if ($request->has('category') && isNotEmpty($request->category) && in_array($request->category, $categoryOrder)) {
            $ads->orderBy('id', $orderBy)->where('category', $request->category);
        } else {
            $ads->orderBy('id', $orderBy); // Default ordering
        }

        return $ads;
    }
}