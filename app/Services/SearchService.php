<?php

namespace App\Services;

use App\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use App\SaveSearch;
use App\User;
use Illuminate\Support\Facades\View;
class SearchService
{
    public static function getSearchResults($request) {
    try{
        $currentDate = date('Y-m-d');
	    $currentDate = now()->toDateString(); // Ensures correct format (YYYY-MM-DD)
        $ads = Ad::active()
            ->select([
                'id', 'title', 'description', 'slug', 'street_num', 'street_name','street_type', 'city_id', 'state_id', 'zipcode', 'user_id',
                'price', 'attached_bath', 'beds', 'square_unit_space', 'sale_type', 'openhouse_date', 'openhouse_time', 'openhouse_finish',
                'type', 'comm_type', 'category', 'total_units', 'lot_size', 'lot_size_unit', 'price_unit',
                'lot_frontage',
                'price_unit',
                'space_available', // For commercial_rental
                'building_size',   // For commercial_sale
                'half_bath',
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

        // TODO change in DB and then use
		// $ads_per_page = get_option('ads_per_page');
		$ads = $ads->paginate(10);

        return $ads;
    } catch (\Exception $e) {
        Log::error($e);
        dd($e);
    }
    }

    /**
     * Apply filters to the Ad query builder.
     *
     * @param Ad $ads The initial Ad query builder instance.
     * @param Request $request The request object containing filter parameters.
     * @return Ad The filtered Ad query builder instance.
     */
    public static function applyFilters($ads, Request $request)
    {
        // Helper function to check if a value is not empty
        function isNotEmpty($value): bool
        {
            return !empty($value);
        }

        if($request->street_number) {
            $ads = $ads->where ( function ($ads) use ($request) {
                $ads->where('street_num', 'LIKE', "%$request->street_number%")
                    ->Where('street_name','LIKE', "%$request->street_name%")
                    // ->Where('zipcode', $request->zipcode)
                    ->whereHas('city', function ($query) use ($request) {
                        $query->where('city_name','LIKE', "%$request->city%");
                    });
			});
        }elseif ($request->city) {
			$ads = $ads->whereHas('city', function ($query) use ($request) {
				$query->where('city_name','LIKE', "%$request->city%");
			});
        } else if ($request->state) {
            $ads = $ads->whereHas('state', function ($query) use ($request) {
                $query->where('state_name','LIKE', "%$request->state%");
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
        if (isset($request->beds)) {
            if($request->beds == "0") {
                $ads->where('beds', $request->beds);
            } else {
                $ads->where('beds', '>=', $request->beds);
            }
        }
        //Check Pets
        if(!empty($request->pets)) {
            foreach($request->pets as $pet) {
                switch ($pet) {
                    case 'dogs':
                        $ads->where('dogs', 'Dogs Allowed');
                        break;
                    case 'cats':
                        $ads->where('cats', 'Cats Allowed');
                        break;
                    case 'both':
                        $ads->where(function($subQuery){
                            $subQuery->where('dogs', 'Dogs Allowed')
                                ->orWhere('cats', 'Cats Allowed');
                        });
                        break;
                    case 'no':
                        $ads->where('dogs', 'Dogs NOT Allowed')
                            ->Where('cats', 'Cats NOT Allowed');
                        break;
                }
            }
        }

        if(!empty($request->openhouse)) {
            $currentDate = date('Y-m-d');
            $ads->where('openhouse_date', '>=', $currentDate);
        }
        // Array of filterable fields and their database column names
        $filterableFields = [
            'type' => 'type',
            'sale_type' => 'sale_type',
            'comm_type' => 'comm_type',
            'land_type' => 'land_type',
            'attached_bath' => 'attached_bath', // We'll apply the half bath logic here
            'min_price' => 'price',
            'max_price' => 'price',
            'min_sqft' => 'space_available',
            'max_sqft' => 'space_available',
            'min_year_built' => 'year_built',
            'max_year_built' => 'year_built',
            'parking' => 'parking',
            'laundry' => 'laundry',
            'utilities' => 'utilities',
            'min_building_size' => 'building_size',
            'max_building_size' => 'building_size',
        ];

        foreach ($filterableFields as $requestField => $dbField) {
            if ($request->has($requestField) && isNotEmpty($request->$requestField)) {
                $value = $request->$requestField;
                if ($requestField === 'attached_bath') {
                    // Apply half bath logic in the query: attached_bath + (half_bath * 0.5)
                    $ads->whereRaw("(`attached_bath` + `half_bath` * 0.5) >= ?", [$value]);
                } elseif (is_array($value)) {
                    $ads->whereIn($dbField, $value);
                } else {
                    $value = str_replace(',', '', $value);
                    switch ($requestField) {
                        case 'min_price':
                        case 'min_sqft':
                        case 'min_building_size':
                            $ads->where($dbField, '>=', (int) $value);
                            break;
                        case 'min_year_built':
                            $ads->where($dbField, '>=', $value);
                            break;
                        case 'max_price':
                        case 'max_sqft':
                        case 'max_building_size':
                            $ads->where($dbField, '<=', (int) $value);
                            break;
                        case 'max_year_built':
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
        if ($request->has('category') && isNotEmpty($request->category)) {
            if(in_array($request->category, $categoryOrder)) {
                $ads->where('category', $request->category);
            } else {
                $ads->whereIn('category', ['residential_sale', 'commercial_sale', 'land_sale']);
            }
        }

       // Validate and sanitize the sortBy parameter
        $validSortOptions = [
            'desc' => ['id', 'desc'],            // Newest
            'priceHL' => ['price', 'desc'],      // Price High to Low
            'priceLH' => ['price', 'asc'],       // Price Low to High
            'square_unit_space' => ['square_unit_space', 'desc'], // Sq. Footage
        ];

        // Default to 'desc' if sortBy is invalid
        $sortBy = $request->get('sortBy', 'desc');
        // Handle lot_size separately due to the alias
        if ($sortBy === 'lot_size') {
            $ads = $ads->orderByRaw("(CASE
                WHEN lot_size_unit = 'acre' THEN lot_size * 43560
                ELSE lot_size
            END) DESC");
        } else {
            $orderBy = $validSortOptions[$sortBy] ?? $validSortOptions['desc'];
            $ads = $ads->orderBy($orderBy[0], $orderBy[1]);
        }
        return $ads;
    }

    public static function processNewProperty($propertyId) {//die('test');
        // Get property details
        $property = self::getPropertyDetails($propertyId);
        if (!$property) {
            return ['error' => 'Property not found'];
        }

        // Get all saved searches
        $savedSearches = self::getAllSavedSearches();
        $notifiedUsers = [];
        //echo '<pre>property----';print_r($property);
        foreach ($savedSearches as $search) {
            // Parse the search criteria from query string format
            // $criteria = self::parseQueryString($search['query_param']);
            $request = self::requestFromQueryString($search['query_param']);
            $results = self::getSearchResults($request);
            if($results->isNotEmpty()) {
                foreach($results as $property) {
                    $user = self::getUserDetails($search['user_id']);
                    if ($user) {
                        return View::make('emails.savesearch_rightaway', compact('property', 'user', 'search'))->render();
                    }        
                }
            }
            // // Check if property matches the criteria
            // if (self::propertyMatchesCriteria($property, $criteria)) {
            //     // Send notification email
            //     $user = self::getUserDetails($search['user_id']);
            //     if ($user) {
            //         //echo '<pre>search----';print_r($search);
            //         // Mail::send('emails.save_search_email', ['data' =>  $request->all()], function ($m) {
            //         //     $m->from(get_option('email_address'), get_option('site_name'));
            //         //     $m->to($user['email'])->subject('Save Search Alert');
            //         // });
            //         //$this->sendNotificationEmail($user, $property, $search);
            //         return View::make('emails.savesearch_rightaway', compact('property', 'user', 'search'))->render();

            //         // $notifiedUsers[] = [
            //         //     'user_id' => $user['id'],
            //         //     'email' => $user['email'],
            //         //     'search_id' => $search['id']
            //         // ];
            //     }
            // }
        }
    }

    public static function requestFromQueryString($queryString): Request
    {
        $params = [];

        foreach (explode('&', $queryString) as $pair) {
            [$key, $value] = array_pad(explode('=', $pair, 2), 2, null);
            $key = urldecode($key);
            $value = urldecode($value);
    
            // Skip undefined and null strings
            if ($value === 'undefined' || $value === 'null') {
                continue;
            }
    
            if (array_key_exists($key, $params)) {
                // Convert to array if already set
                if (!is_array($params[$key])) {
                    $params[$key] = [$params[$key]];
                }
                $params[$key][] = $value;
            } else {
                $params[$key] = $value;
            }
        }
        return new Request($params);
    }

    /**
     * Get property details from the database
     *
     * @param int $propertyId Property ID
     * @return array|null Property details or null if not found
     */
    public static function getPropertyDetails($propertyId) {
        return Ad::find($propertyId);
    }

    /**
     * Get all saved searches from the database
     *
     * @return array List of saved searches
     */
    public static function getAllSavedSearches() {
        return SaveSearch::all()->toArray();
    }

    /**
     * Get user details from the database
     *
     * @param int $userId User ID
     * @return array|null User details or null if not found
     */
    public static function getUserDetails($userId) {
        $user = User::find($userId);
        return $user ? $user->toArray() : null;
    }

    /**
     * Parse search criteria from query string format
     *
     * @param string $queryParam Query string containing search criteria
     * @return array Parsed search criteria
     */
    public static function parseSearchCriteria($queryParam) {
        $criteria = [];
        parse_str($queryParam, $criteria);
        dd($criteria);

        return self::normalizeCriteria($criteria);
    }

    public static function parseQueryString($queryString) {
        $criteria = [];
    
        foreach (explode('&', $queryString) as $pair) {
            [$key, $value] = array_pad(explode('=', $pair, 2), 2, null);
            $key = urldecode($key);
            $value = urldecode($value);
    
            if (isset($criteria[$key])) {
                // Convert to array if duplicate key found
                if (!is_array($criteria[$key])) {
                    $criteria[$key] = [$criteria[$key]];
                }
                $criteria[$key][] = $value;
            } else {
                $criteria[$key] = $value;
            }
        }
    
        return $criteria;
    }
    

    /**
     * Normalize criteria for consistent comparison
     *
     * @param array $criteria Raw criteria from query string
     * @return array Normalized criteria
     */
    public static function normalizeCriteria($criteria) {
        $normalized = [];
        DD($criteria);
        foreach ($criteria as $key => $value) {
            // Skip undefined or null string values
            if ($value === 'undefined' || $value === 'null') {
                continue;
            }
    
            // Normalize arrays (e.g., user_type[], property_types[])
            if (is_array($value)) {
                $normalized[$key] = array_map('strtolower', $value);
                continue;
            }
    
            // Normalize specific numeric fields
            if (in_array($key, ['beds', 'attached_bath']) && is_numeric($value)) {
                $normalized[$key] = (int)$value;
            }
            // Normalize category
            elseif ($key === 'category') {
                $normalized[$key] = strtolower($value);
            }
            // Normalize price ranges
            elseif ($key === 'price_min' || $key === 'price_max') {
                $normalized[$key] = (int)$value;
            }
            // Catch-all
            else {
                $normalized[$key] = $value;
            }
        }
    
        return $normalized;
    }    

    /**
     * Check if a property matches the search criteria
     *
     * @param array $property Property details
     * @param array $criteria Search criteria
     * @return bool True if property matches criteria
     */
    public static function propertyMatchesCriteriaOld($property, $criteria) {
        // Check category (for_sale, for_rent)
        if (isset($criteria['category'])) {
            if ($criteria['category'] === 'for_sale' && !in_array($property['category'], ['residential_sale', 'commercial_sale', 'land_sale'])) {
                return false;
            }
            if ($criteria['category'] === 'for_rent' && $property['type'] !== 'for_rent') {
                return false;
            }
        }

        // Check property types
        if (isset($criteria['property_types']) && !empty($criteria['property_types'])) {
            $propertyType = strtolower($property['type']);
            $matchesType = false;

            foreach ($criteria['property_types'] as $type) {
                // Check if any of the selected property types match
                if (strpos($propertyType, strtolower($type)) !== false) {
                    $matchesType = true;
                    break;
                }
            }

            if (!$matchesType) {
                return false;
            }
        }

        // Check beds
        if (isset($criteria['beds']) && is_numeric($criteria['beds'])) {
            if ((int)$property['beds'] < (int)$criteria['beds']) {
                return false;
            }
        }

        // Check baths
        if (isset($criteria['attached_bath']) && is_numeric($criteria['attached_bath'])) {
            if ((int)$property['attached_bath'] < (int)$criteria['attached_bath']) {
                return false;
            }
        }

        // Check price range
        if (isset($criteria['min_price']) && (int)$property['price'] < (int)$criteria['min_price']) {
            return false;
        }

        if (isset($criteria['max_price']) && (int)$criteria['max_price'] > 0 &&
            (int)$property['price'] > (int)$criteria['max_price']) {
            return false;
        }

        // Add more criteria checks as needed
        // For example: square_foot_min, square_foot_max, etc.

        // If we've passed all checks, the property matches
        return true;
    }

    public static function propertyMatchesCriteria($property, $criteria)
    {

        $property = $property->toArray();

        // Check category
        if (isset($criteria['category'])) {
            if ($criteria['category'] === 'for_sale' &&
                !in_array($property['category'], ['residential_sale', 'commercial_sale', 'land_sale'])) {
                return false;
            }
            if ($criteria['category'] === 'for_rent' &&
                $property['category'] !== 'residential_rental' && $property['category'] !== 'commercial_rental') {
                return false;
            }
        }

        // Property types
        if (!empty($criteria['property_types'] ?? [])) {
            $propertyType = strtolower($property['type'] ?? '');
            $matchesType = false;
            foreach ($criteria['property_types'] as $type) {
                if (stripos($propertyType, strtolower($type)) !== false) {
                    $matchesType = true;
                    break;
                }
            }
            exit("E");
            if (!$matchesType) return false;
        }

        // Beds
        if (isset($criteria['beds']) && is_numeric($criteria['beds'])) {
            if ((int)($property['beds'] ?? 0) < (int)$criteria['beds']) return false;
        }

        // Attached bath (includes half bath logic if needed)
        if (isset($criteria['attached_bath']) && is_numeric($criteria['attached_bath'])) {
            $baths = (float)($property['attached_bath'] ?? 0) + (float)($property['half_bath'] ?? 0) * 0.5;
            if ($baths < (float)$criteria['attached_bath']) return false;
        }

        $propertyPrice = (float)($property['price'] ?? 0);
        $minPrice = isset($criteria['min_price']) ? (float)str_replace(',', '', $criteria['min_price']) : null;
        $maxPrice = isset($criteria['max_price']) ? (float)str_replace(',', '', $criteria['max_price']) : null;


        if (!is_null($minPrice) && $propertyPrice < $minPrice) return false;
        if (!is_null($maxPrice) && $maxPrice > 0 && $propertyPrice > $maxPrice) return false;

        // Lot size (handle unit conversion if needed)
        if (isset($criteria['min_lot_size'])) {
            $lotSize = $property['lot_size'] ?? 0;
            if (($property['lot_size_unit'] ?? '') === 'acre') {
                $lotSize *= 43560;
            }
            if ($lotSize < (float)$criteria['min_lot_size']) return false;
        }
        if (isset($criteria['max_lot_size'])) {
            $lotSize = $property['lot_size'] ?? 0;
            if (($property['lot_size_unit'] ?? '') === 'acre') {
                $lotSize *= 43560;
            }
            if ($lotSize > (float)$criteria['max_lot_size']) return false;
        }

        // Building size
        if (isset($criteria['min_building_size']) &&
            (float)($property['building_size'] ?? 0) < (float)$criteria['min_building_size']) {
            return false;
        }
        if (isset($criteria['max_building_size']) &&
            (float)($property['building_size'] ?? 0) > (float)$criteria['max_building_size']) {
            return false;
        }

        // Year built
        if (isset($criteria['min_year_built']) &&
            (int)($property['year_built'] ?? 0) < (int)$criteria['min_year_built']) {
            return false;
        }
        if (isset($criteria['max_year_built']) &&
            (int)($property['year_built'] ?? 0) > (int)$criteria['max_year_built']) {
            return false;
        }

        // Pets
        if (!empty($criteria['pets'])) {
            foreach ($criteria['pets'] as $pet) {
                switch ($pet) {
                    case 'dogs':
                        if (($property['dogs'] ?? '') !== 'Dogs Allowed') return false;
                        break;
                    case 'cats':
                        if (($property['cats'] ?? '') !== 'Cats Allowed') return false;
                        break;
                    case 'both':
                        if (
                            ($property['dogs'] ?? '') !== 'Dogs Allowed' &&
                            ($property['cats'] ?? '') !== 'Cats Allowed'
                        ) return false;
                        break;
                    case 'no':
                        if (
                            ($property['dogs'] ?? '') !== 'Dogs NOT Allowed' ||
                            ($property['cats'] ?? '') !== 'Cats NOT Allowed'
                        ) return false;
                        break;
                }
            }
        }

        // Keyword search in description
        if (!empty($criteria['keyword'])) {
            $found = false;
            $keywords = array_map('trim', explode(',', $criteria['keyword']));
            foreach ($keywords as $word) {
                if (stripos($property['description'] ?? '', $word) !== false) {
                    $found = true;
                    break;
                }
            }
            if (!$found) return false;
        }

        // Passed all checks
        return true;
    }

}