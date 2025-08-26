<?php

namespace App\Services;

use App\Ad;
use App\SaveSearch;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SearchService
{
    public static function getSearchResults($request)
    {
        try {
            $currentDate = date("Y-m-d");
            $currentDate = now()->toDateString(); // Ensures correct format (YYYY-MM-DD)
            $ads = Ad::active()
                ->select([
                    "id",
                    "title",
                    "description",
                    "slug",
                    "street_num",
                    "street_name",
                    "street_type",
                    "city_id",
                    "state_id",
                    "zipcode",
                    "user_id",
                    "price",
                    "attached_bath",
                    "beds",
                    "square_unit_space",
                    "sale_type",
                    "openhouse_date",
                    "openhouse_time",
                    "openhouse_finish",
                    "type",
                    "comm_type",
                    "category",
                    "total_units",
                    "lot_size",
                    "lot_size_unit",
                    "price_unit",
                    "lot_frontage",
                    "price_unit",
                    "space_available", // For commercial_rental
                    "building_size", // For commercial_sale
                    "half_bath",
                    \DB::raw("CASE 
WHEN lot_size_unit = 'acre' THEN lot_size * 43560 
ELSE lot_size 
END AS lot_size_in_sqft"), // Alias created
                ])
                ->with([
                    "city:id,city_name",
                    "state:id,state_name",
                    "user",
                    "media_img",
                ])
                ->whereDate("start_date", "<=", $currentDate)
                ->whereDate("end_date", ">=", $currentDate)

                // Use `WHERE` instead of `HAVING`
                ->when(
                    $request->has("min_lot_size") &&
                        !empty($request->min_lot_size),
                    function ($query) use ($request) {
                        return $query->whereRaw(
                            "(CASE
WHEN lot_size_unit = 'acre' THEN lot_size * 43560
ELSE lot_size
END) >= ?",
                            [$request->min_lot_size]
                        );
                    }
                )

                ->when(
                    $request->has("max_lot_size") &&
                        !empty($request->max_lot_size),
                    function ($query) use ($request) {
                        return $query->whereRaw(
                            "(CASE
WHEN lot_size_unit = 'acre' THEN lot_size * 43560
ELSE lot_size
END) <= ?",
                            [$request->max_lot_size]
                        );
                    }
                )

                ->when($request->has("id") && !empty($request->id), function (
                    $query
                ) use ($request) {
                    return $query->where("id", $request->id);
                })
                ->when(
                    $request->has("excludeUserId") &&
                        !empty($request->excludeUserId),
                    function ($query) use ($request) {
                        return $query->where(
                            "user_id",
                            "!=",
                            $request->excludeUserId
                        );
                    }
                )
                ->when(
                    $request->has("last24hrs") && !empty($request->last24hrs),
                    function ($query) {
                        return $query->where(function ($q) {
                            $q->where(
                                "created_at",
                                ">=",
                                Carbon::now()->subDay()
                            )->orWhere(
                                "updated_at",
                                ">=",
                                Carbon::now()->subDay()
                            );
                        });
                    }
                );

            $ads = self::applyFilters($ads, $request);
            // TODO change in DB and then use
            // $ads_per_page = get_option('ads_per_page');
            $sql = $ads->toSql();
            $bindings = $ads->getBindings();
            Log::debug("Search Query:", [
                "sql" => $sql,
                "bindings" => $bindings,
            ]);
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
     * @param mixed $ads The initial Ad query builder instance.
     * @param Request $request The request object containing filter parameters.
     * @return Ad The filtered Ad query builder instance.
     */
    public static function applyFilters($ads, Request $request)
    {
        if (
            $request->street_number ||
            $request->street_name ||
            $request->city ||
            $request->state
        ) {
            $ads = $ads->where(function ($query) use ($request) {
                if ($request->street_number) {
                    $query->where("street_num", $request->street_number);
                }
                if ($request->street_name) {
                    $query->where("street_name", $request->street_name);
                }
                if ($request->city) {
                    $query->whereHas("city", function ($q) use ($request) {
                        $q->where("city_name", $request->city);
                    });
                }

                if ($request->state) {
                    $query->whereHas("state", function ($q) use ($request) {
                        $q->where("state_name", $request->state);
                    });
                }
            });
        }
        // ALWAYS process searchTerms if present (not elseif)
        if ($request->searchTerms) {
            $searchTerms = $request->searchTerms;
            
            // Parse location strings from Google Places (e.g., "Providence, RI, USA")
            $locationParts = array_map('trim', explode(',', $searchTerms));
            
            $ads = $ads->where(function ($query) use ($searchTerms, $locationParts) {
                // Search the original full string
                $query->where("title", "like", "%" . $searchTerms . "%")
                      ->orWhere("description", "like", "%" . $searchTerms . "%")
                      ->orWhere("zipcode", "like", "%" . $searchTerms . "%")
                      ->orWhere("street_num", "like", "%" . $searchTerms . "%")
                      ->orWhere("street_name", "like", "%" . $searchTerms . "%")
                      ->orWhereHas("city", function ($q) use ($searchTerms) {
                          $q->where("city_name", "like", "%" . $searchTerms . "%");
                      });
                
                // Also search individual location parts (city, state, etc.)
                foreach ($locationParts as $part) {
                    if (strlen($part) > 2) { // Only search meaningful parts
                        $query->orWhere("title", "like", "%" . $part . "%")
                              ->orWhere("description", "like", "%" . $part . "%")
                              ->orWhere("zipcode", "like", "%" . $part . "%")
                              ->orWhere("street_num", "like", "%" . $part . "%")
                              ->orWhere("street_name", "like", "%" . $part . "%")
                              ->orWhereHas("city", function ($q) use ($part) {
                                  $q->where("city_name", "like", "%" . $part . "%");
                              })
                              ->orWhereHas("state", function ($q) use ($part) {
                                  $q->where("state_name", "like", "%" . $part . "%");
                              });
                    }
                }
            });
        }

        if (!empty($request->user_type)) {
            $ads = $ads->whereHas("user", function ($query) use ($request) {
                if (is_array($request->user_type)) {
                    $query->whereIn("user_type", $request->user_type);
                } else {
                    $query->where("user_type", $request->user_type);
                }
            });
        }

        // to check whether its studio
        if (isset($request->beds)) {
            if ($request->beds == "0") {
                $ads->where("beds", $request->beds);
            } else {
                $ads->where("beds", ">=", $request->beds);
            }
        }
        // Check Pets
        if (!empty($request->pets)) {
            foreach ($request->pets as $pet) {
                switch ($pet) {
                    case "dogs":
                        $ads->where("dogs", "Dogs Allowed");
                        break;
                    case "cats":
                        $ads->where("cats", "Cats Allowed");
                        break;
                    case "both":
                        $ads->where(function ($subQuery) {
                            $subQuery
                                ->where("dogs", "Dogs Allowed")
                                ->orWhere("cats", "Cats Allowed");
                        });
                        break;
                    case "no":
                        $ads->where("dogs", "Dogs NOT Allowed")->Where(
                            "cats",
                            "Cats NOT Allowed"
                        );
                        break;
                }
            }
        }

        if (!empty($request->openhouse)) {
            $currentDate = date("Y-m-d");
            $ads->where("openhouse_date", ">=", $currentDate);
        }
        // Array of filterable fields and their database column names
        $filterableFields = [
            "type" => "type",
            // sale_type is handled separately below with mapping logic
            "comm_type" => "comm_type",
            "land_type" => "land_type",
            "attached_bath" => "attached_bath", // We'll apply the half bath logic here
            "min_price" => "price",
            "max_price" => "price",
            "minimum_price" => "price",
            "maximum_price" => "price",
            "min_year_built" => "year_built",
            "max_year_built" => "year_built",
            "parking" => "parking",
            "laundry" => "laundry",
            "utilities" => "utilities",
            "min_building_size" => "building_size",
            "max_building_size" => "building_size",
        ];

        if (
            !empty($request->category) &&
            $request->category == "commercial_rental"
        ) {
            $filterableFields += [
                "min_sqft" => "space_available",
                "max_sqft" => "space_available",
            ];
        } else {
            $filterableFields += [
                "min_sqft" => "square_unit_space",
                "max_sqft" => "square_unit_space",
            ];
        }

        foreach ($filterableFields as $requestField => $dbField) {
            if (
                $request->has($requestField) &&
                isNotEmpty($request->$requestField)
            ) {
                $value = $request->$requestField;
                if ($requestField === "attached_bath") {
                    // Apply half bath logic in the query: attached_bath + (half_bath * 0.5)
                    $ads->whereRaw(
                        "(`attached_bath` + `half_bath` * 0.5) >= ?",
                        [$value]
                    );
                } elseif (is_array($value)) {
                    $ads->whereIn($dbField, $value);
                } else {
                    $value = str_replace(",", "", $value);
                    switch ($requestField) {
                        case "min_price":
                        case "minimum_price":
                        case "min_sqft":
                        case "min_building_size":
                            $ads->where($dbField, ">=", (int) $value);
                            break;
                        case "min_year_built":
                            $ads->where($dbField, ">=", $value);
                            break;
                        case "max_price":
                        case "maximum_price":
                        case "max_sqft":
                        case "max_building_size":
                            $ads->where($dbField, "<=", (int) $value);
                            break;
                        case "max_year_built":
                            $ads->where($dbField, "<=", $value);
                            break;
                        default:
                            $ads->where($dbField, $value);
                    }
                }
            }
        }

        if ($request->has("keyword") && isNotEmpty($request->keyword)) {
            $keywords = explode(",", $request->keyword);
            $ads = $ads->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $query->orWhere("description", "like", "%" . trim($keyword) . "%");
                }
            });
        }

        // Handle sale_type filtering with mapping for 'for_sale'
        if ($request->has("sale_type") && isNotEmpty($request->sale_type)) {
            $saleType = $request->sale_type;
            // If sale_type is 'for_sale', map to all sale types that represent selling
            if ($saleType === "for_sale") {
                // Map for_sale to all types that represent properties for sale
                // Based on actual database values found in Columbus, Ohio
                $ads->whereIn("sale_type", [
                    "Multi-Family", // Found in Columbus
                    "Commercial_Sale", // Found in Columbus
                    "land_sale", // Found in Columbus
                    "Single-Family", // Common sale type
                    "Condo", // Common sale type
                    "Townhouse", // Common sale type
                    "Co-op", // Common sale type
                    "Sale", // Generic sale type
                ]);
            } elseif (is_array($saleType)) {
                // Handle case-insensitive matching for sale types
                $normalizedSaleTypes = array_map(function ($type) {
                    return self::normalizeSaleType($type);
                }, $saleType);
                $ads->whereIn("sale_type", $normalizedSaleTypes);
            } else {
                // Handle case-insensitive matching for single sale type
                $normalizedSaleType = self::normalizeSaleType($saleType);
                $ads->where("sale_type", $normalizedSaleType);
            }
        }

        $categoryOrder = [
            "residential_rental",
            "residential_sale",
            "commercial_rental",
            "commercial_sale",
            "land_sale",
        ];
        if ($request->has("category") && isNotEmpty($request->category)) {
            if (in_array($request->category, $categoryOrder)) {
                $ads->where("category", $request->category);
            } else {
                $ads->whereIn("category", [
                    "residential_sale",
                    "commercial_sale",
                    "land_sale",
                ]);
            }
        }

        // Validate and sanitize the sortBy parameter
        $validSortOptions = [
            "desc" => ["activated_at", "desc"], // Newest
            "priceHL" => ["price", "desc"], // Price High to Low
            "priceLH" => ["price", "asc"], // Price Low to High
            "square_unit_space" => ["square_unit_space", "desc"], // Sq. Footage
            "building_size" => ["building_size", "desc"], //building size for commercial rent and sale
        ];

        // Default to 'desc' if sortBy is invalid
        $sortBy = $request->get("sortBy", "desc");
        // Handle lot_size separately due to the alias
        if ($sortBy === "lot_size") {
            $ads = $ads->orderByRaw("(CASE
WHEN lot_size_unit = 'acre' THEN lot_size * 43560
ELSE lot_size
END) DESC");
        } elseif ($sortBy === "building_size") {
            $ads = $ads->orderByRaw("CAST(building_size AS UNSIGNED) DESC");
        } else {
            $orderBy = $validSortOptions[$sortBy] ?? $validSortOptions["desc"];
            $ads = $ads->orderBy($orderBy[0], $orderBy[1]);
        }

        return $ads;
    }

    public static function processNewProperty($propertyId)
    {
        \Log::channel("saveSearchEmails")->info(
            "------ Right Away Email Started ------ " . Carbon::now()
        );

        $savedSearches = collect(); // Initialize as empty collection
        $notifiedUsers = [];
        
        try {
            // Get property
            $property = self::getPropertyDetails($propertyId);
            if (!$property) {
                \Log::channel("saveSearchEmails")->error("Property not found.");
                return ["error" => "Property not found"];
            }

            // Log property details for debugging
            $currentDate = now()->toDateString();
            \Log::channel("saveSearchEmails")->info(
                "Processing property ID {$property->id}:" .
                " | Status: " . (is_array($property->status) ? json_encode($property->status) : $property->status) .
                " | Category: " . (is_array($property->category) ? json_encode($property->category) : $property->category) .
                " | Start Date: {$property->start_date}" .
                " | End Date: {$property->end_date}" .
                " | Current Date: {$currentDate}" .
                " | Owner: User ID {$property->user_id}"
            );

            // Check if property meets basic criteria for search results
            if ($property->status != '1') {
                $statusDisplay = is_array($property->status) ? json_encode($property->status) : $property->status;
                \Log::channel("saveSearchEmails")->warning(
                    "Property ID {$property->id} has inactive status ({$statusDisplay}). No notifications will be sent."
                );
            }
            
            if ($property->start_date && $property->start_date > $currentDate) {
                \Log::channel("saveSearchEmails")->warning(
                    "Property ID {$property->id} start date ({$property->start_date}) is in the future. No notifications will be sent until start date."
                );
            }
            
            if ($property->end_date && $property->end_date < $currentDate) {
                \Log::channel("saveSearchEmails")->warning(
                    "Property ID {$property->id} end date ({$property->end_date}) is in the past. No notifications will be sent."
                );
            }

            // Get saved searches (without converting to array!)
            $savedSearches = self::getAllSavedSearches(); // Collection of SaveSearch models

            \Log::channel("saveSearchEmails")->info(
                "Found " . $savedSearches->count() . " active saved searches with 'rightAway' alerts from verified users"
            );

            foreach ($savedSearches as $saveSearch) {
                $user = $saveSearch->user;
                if (!$user || empty($user->email)) {
                    \Log::channel("saveSearchEmails")->warning(
                        "No valid user or email for saved search ID: " .
                            $saveSearch->id
                    );
                    continue;
                }

                // Additional logging for debugging
                \Log::channel("saveSearchEmails")->debug(
                    "Processing saved search for user: " . $user->email . 
                    " (ID: " . $user->id . 
                    ", Type: " . $user->user_type . 
                    ", Active: " . $user->active_status . 
                    ", Verified: " . ($user->is_email_verified ?? 'null') . ")" .
                    " | Search Name: '{$saveSearch->name}'" .
                    " | Alert Type: {$saveSearch->alert}" .
                    " | Query Param: {$saveSearch->query_param}"
                );

                // Debug: Check if this saved search has property type filters
                $searchCriteriaDebug = [];
                parse_str($saveSearch->query_param, $searchCriteriaDebug);
                $propertyTypeFilters = [];
                if (isset($searchCriteriaDebug['type'])) $propertyTypeFilters['type'] = $searchCriteriaDebug['type'];
                if (isset($searchCriteriaDebug['comm_type'])) $propertyTypeFilters['comm_type'] = $searchCriteriaDebug['comm_type'];
                if (isset($searchCriteriaDebug['sale_type'])) $propertyTypeFilters['sale_type'] = $searchCriteriaDebug['sale_type'];
                if (isset($searchCriteriaDebug['property_types'])) $propertyTypeFilters['property_types'] = $searchCriteriaDebug['property_types'];
                
                if (!empty($propertyTypeFilters)) {
                    \Log::channel("saveSearchEmails")->debug(
                        "Saved search ID {$saveSearch->id} has property type filters: " . json_encode($propertyTypeFilters)
                    );
                } else {
                    \Log::channel("saveSearchEmails")->debug(
                        "Saved search ID {$saveSearch->id} has NO property type filters - category: " . ($searchCriteriaDebug['category'] ?? 'null')
                    );
                }

                // Build request
                $queryParam = $saveSearch->query_param . "&id={$property->id}";
                $request = self::requestFromQueryString($queryParam);
                
                // Debug logging to identify why properties might not match
                \Log::channel("saveSearchEmails")->debug(
                    "Testing property ID {$property->id} against saved search ID {$saveSearch->id}:" .
                    " | Property Status: {$property->status}" .
                    " | Start Date: {$property->start_date}" .
                    " | End Date: {$property->end_date}" .
                    " | Category: {$property->category}" .
                    " | Price: " . ($property->price ?? 'NULL') .
                    " | City: " . ($property->city?->city_name ?? 'NULL') .
                    " | State: " . ($property->state?->state_name ?? 'NULL') .
                    " | Type: " . (is_array($property->type) ? json_encode($property->type) : ($property->type ?? 'NULL')) .
                    " | Sale Type: " . (is_array($property->sale_type) ? json_encode($property->sale_type) : ($property->sale_type ?? 'NULL')) .
                    " | Query: {$queryParam}"
                );
                
                $results = self::getSearchResults($request);

                if (!$results->isEmpty()) {
                    \Log::channel("saveSearchEmails")->info(
                        "✓ Property ID {$property->id} MATCHES saved search ID {$saveSearch->id} for user {$user->email}"
                    );
                    
                    foreach ($results as $ad) {
                        if (in_array($user->email, $notifiedUsers)) {
                            \Log::channel("saveSearchEmails")->info(
                                "Skipped duplicate email to " . $user->email
                            );
                            continue;
                        }

                        \Log::channel("saveSearchEmails")->info(
                            "Sending email to: " . $user->email
                        );
                        \Log::channel("saveSearchEmails")->info(
                            "Property matched: " .
                                json_encode([
                                    "id" => $ad->id,
                                    "slug" => $ad->slug,
                                ])
                        );

                        try {
                            $fromEmail =
                                get_option("email_address") ??
                                "test@example.com";
                            $fromName = get_option("site_name") ?? "Local Site";
                            $town = $ad->city?->city_name ?? "your area";
                            $saleType = in_array($ad->sale_type, [
                                "Rental",
                                "Commercial_Rental",
                            ])
                                ? "for rent"
                                : "for sale";
                            $subject = "New Listing $saleType in $town from 1-800RealEstate.com";

                            \Mail::send(
                                "emails.savesearch_email",
                                compact("ad", "saveSearch", "request"),
                                function ($m) use (
                                    $user,
                                    $fromEmail,
                                    $fromName,
                                    $subject
                                ) {
                                    $m->from($fromEmail, $fromName);
                                    $m->to($user->email)->subject($subject);
                                }
                            );

                            $notifiedUsers[] = $user->email;
                            \Log::channel("saveSearchEmails")->info(
                                "Email sent to " . $user->email
                            );
                        } catch (\Throwable $mailEx) {
                            \Log::channel("saveSearchEmails")->error(
                                "Error sending to " .
                                    $user->email .
                                    ": " .
                                    $mailEx->getMessage()
                            );
                        }
                    }
                } else {
                    // Parse the saved search criteria to show what was expected vs actual
                    $searchCriteria = [];
                    $mismatchReasons = [];
                    
                    try {
                        parse_str($saveSearch->query_param, $searchCriteria);
                    
                    // Check common mismatch reasons - handle both arrays and strings safely
                    if (isset($searchCriteria['category'])) {
                        $propCategory = is_array($property->category) ? json_encode($property->category) : $property->category;
                        if (is_array($searchCriteria['category'])) {
                            if (!in_array($property->category, $searchCriteria['category'])) {
                                $mismatchReasons[] = "Category mismatch (wanted: " . implode('|', $searchCriteria['category']) . ", got: {$propCategory})";
                            }
                        } else {
                            if ($searchCriteria['category'] != $property->category) {
                                $mismatchReasons[] = "Category mismatch (wanted: {$searchCriteria['category']}, got: {$propCategory})";
                            }
                        }
                    }
                    
                    if (isset($searchCriteria['min_price']) && is_numeric($searchCriteria['min_price']) && is_numeric($property->price) && $property->price < $searchCriteria['min_price']) {
                        $mismatchReasons[] = "Price too low (wanted: ≥{$searchCriteria['min_price']}, got: {$property->price})";
                    }
                    
                    if (isset($searchCriteria['max_price']) && is_numeric($searchCriteria['max_price']) && is_numeric($property->price) && $property->price > $searchCriteria['max_price']) {
                        $mismatchReasons[] = "Price too high (wanted: ≤{$searchCriteria['max_price']}, got: {$property->price})";
                    }
                    
                    if (isset($searchCriteria['city'])) {
                        if (is_array($searchCriteria['city'])) {
                            if (!in_array($property->city?->city_name, $searchCriteria['city'])) {
                                $mismatchReasons[] = "City mismatch (wanted: " . implode('|', $searchCriteria['city']) . ", got: " . ($property->city?->city_name ?? 'NULL') . ")";
                            }
                        } else {
                            if ($property->city?->city_name != $searchCriteria['city']) {
                                $mismatchReasons[] = "City mismatch (wanted: {$searchCriteria['city']}, got: " . ($property->city?->city_name ?? 'NULL') . ")";
                            }
                        }
                    }
                    
                    if (isset($searchCriteria['state'])) {
                        if (is_array($searchCriteria['state'])) {
                            if (!in_array($property->state?->state_name, $searchCriteria['state'])) {
                                $mismatchReasons[] = "State mismatch (wanted: " . implode('|', $searchCriteria['state']) . ", got: " . ($property->state?->state_name ?? 'NULL') . ")";
                            }
                        } else {
                            if ($property->state?->state_name != $searchCriteria['state']) {
                                $mismatchReasons[] = "State mismatch (wanted: {$searchCriteria['state']}, got: " . ($property->state?->state_name ?? 'NULL') . ")";
                            }
                        }
                    }
                    
                    if (isset($searchCriteria['type'])) {
                        $propType = is_array($property->type) ? json_encode($property->type) : $property->type;
                        if (is_array($searchCriteria['type'])) {
                            if (!in_array($property->type, $searchCriteria['type'])) {
                                $mismatchReasons[] = "Type mismatch (wanted: " . implode('|', $searchCriteria['type']) . ", got: {$propType})";
                            }
                        } else {
                            if ($property->type != $searchCriteria['type']) {
                                $mismatchReasons[] = "Type mismatch (wanted: {$searchCriteria['type']}, got: {$propType})";
                            }
                        }
                    }
                    
                    if (isset($searchCriteria['sale_type'])) {
                        $propSaleType = is_array($property->sale_type) ? json_encode($property->sale_type) : $property->sale_type;
                        if (is_array($searchCriteria['sale_type'])) {
                            if (!in_array($property->sale_type, $searchCriteria['sale_type'])) {
                                $mismatchReasons[] = "Sale type mismatch (wanted: " . implode('|', $searchCriteria['sale_type']) . ", got: {$propSaleType})";
                            }
                        } else {
                            if ($property->sale_type != $searchCriteria['sale_type']) {
                                $mismatchReasons[] = "Sale type mismatch (wanted: {$searchCriteria['sale_type']}, got: {$propSaleType})";
                            }
                        }
                    }
                    
                    // Check comm_type for commercial properties
                    if (isset($searchCriteria['comm_type'])) {
                        $propCommType = is_array($property->comm_type) ? json_encode($property->comm_type) : $property->comm_type;
                        if (is_array($searchCriteria['comm_type'])) {
                            if (!in_array($property->comm_type, $searchCriteria['comm_type'])) {
                                $mismatchReasons[] = "Commercial type mismatch (wanted: " . implode('|', $searchCriteria['comm_type']) . ", got: {$propCommType})";
                            }
                        } else {
                            if ($property->comm_type != $searchCriteria['comm_type']) {
                                $mismatchReasons[] = "Commercial type mismatch (wanted: {$searchCriteria['comm_type']}, got: {$propCommType})";
                            }
                        }
                    }
                    
                        $reasonsText = empty($mismatchReasons) ? "Advanced search criteria not met" : implode(" | ", $mismatchReasons);
                        
                        \Log::channel("saveSearchEmails")->warning(
                            "✗ Property ID {$property->id} does NOT match saved search ID {$saveSearch->id} for user {$user->email}" .
                            " | Reasons: {$reasonsText}"
                        );
                        
                        // Log the detailed comparison for debugging
                        \Log::channel("saveSearchEmails")->debug(
                            "Saved search criteria breakdown for search ID {$saveSearch->id}: " . json_encode($searchCriteria, JSON_UNESCAPED_SLASHES)
                        );
                        
                    } catch (\Throwable $ex) {
                        \Log::channel("saveSearchEmails")->error(
                            "Error analyzing mismatch for property {$property->id} and saved search {$saveSearch->id}: " . $ex->getMessage()
                        );
                        \Log::channel("saveSearchEmails")->warning(
                            "✗ Property ID {$property->id} does NOT match saved search ID {$saveSearch->id} for user {$user->email}" .
                            " | Reasons: Error in criteria analysis"
                        );
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::channel("saveSearchEmails")->error(
                "General error: " . $e->getMessage()
            );
            \Log::channel("saveSearchEmails")->error($e->getTraceAsString());
        }

        \Log::channel("saveSearchEmails")->info(
            "SUMMARY: Processed " . $savedSearches->count() . " saved searches, " .
            "sent emails to " . count($notifiedUsers) . " unique users: [" . implode(", ", $notifiedUsers) . "]"
        );
        
        \Log::channel("saveSearchEmails")->info(
            "------ Right Away Email End ------ " . \Carbon\Carbon::now()
        );
    }

    public static function processRecentPropertiesEmailOnSaveSearches(
        $saveSearch
    ) {
        \Log::channel("saveSearchEmails")->info(
            "------ Once A Day Email Started ------ " . Carbon::now()
        );
        try {
            if (!$saveSearch && !$saveSearch->query_param) {
                return false;
            }
            $queryParam =
                $saveSearch->query_param .
                "&last24hrs=true&excludeUserId=$saveSearch->user_id";
            \Log::channel("saveSearchEmails")->info(
                "------ Save Search Query Param ------ " . $queryParam
            );

            $request = self::requestFromQueryString($queryParam);
            $ads = self::getSearchResults($request);
            $user = $saveSearch->user;
            $town = $ads->first()->city?->city_name ?? "your area";
            $saleType = in_array($ads->first()->sale_type, [
                "Rental",
                "Commercial_Rental",
            ])
                ? "for rent"
                : "for sale";
            $subject = "New Listing $saleType in $town from 1-800RealEstate.com";

            if (!$ads->isEmpty() && !empty($user) && !empty($user->email)) {
                \Log::channel("saveSearchEmails")->info(
                    "------ User Email ------ " . $user->email
                );
                $mail = Mail::send(
                    "emails.savesearch_email",
                    compact("ads", "saveSearch", "request"),
                    function ($m) use ($user, $subject) {
                        $m->from(
                            get_option("email_address"),
                            get_option("site_name")
                        );
                        $m->to($user->email)->subject($subject);
                    }
                );
                \Log::channel("saveSearchEmails")->info(
                    "------ Property Details ------ " .
                        json_encode($ads->pluck("slug", "id"))
                );
            }
        } catch (Exception $e) {
            \Log::channel("saveSearchEmails")->error($e);
        }
        \Log::channel("saveSearchEmails")->info(
            "------ Once A Day Email Ended ------ " . Carbon::now()
        );
    }

    public static function requestFromQueryString($queryString): Request
    {
        $params = [];

        foreach (explode("&", $queryString) as $pair) {
            [$key, $value] = array_pad(explode("=", $pair, 2), 2, null);
            $key = urldecode($key);
            $value = urldecode($value);

            // Skip undefined and null strings
            if ($value === "undefined" || $value === "null") {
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

    public static function getPropertyDetails(int $propertyId): ?Ad
    {
        return Ad::find($propertyId);
    }

    /**
     * Get all saved searches from the database for email notifications
     * 
     * Only includes searches from:
     * - Active users (active_status = '1')
     * - Email verified users (is_email_verified = '1') 
     * - Users with valid email addresses
     * - Searches with 'rightAway' alert setting
     * - Searches with valid query parameters
     *
     * @param User|null $excludeUser Optional user to exclude from results
     * @return \Illuminate\Database\Eloquent\Collection List of saved searches
     */

    public static function getAllSavedSearches($excludeUser = null)
    {
        return SaveSearch::with("user")
            ->where("alert", "rightAway")
            ->when(!empty($excludeUser?->id), function ($query) use (
                $excludeUser
            ) {
                $query->where("user_id", "!=", $excludeUser->id);
            })
            ->whereNotNull("query_param")
            ->whereHas("user", function ($query) {
                $query->where("active_status", "1")  // Only active users
                      ->where("is_email_verified", "1")  // Only verified email users
                      ->whereNotNull("email");  // Ensure email exists
            })
            ->get();
    }

    /**
     * Debug why a specific user isn't receiving saved search notifications
     * 
     * @param int $userId User ID to debug
     * @param int $propertyId Property ID to test against
     * @return array Debug information
     */
    public static function debugSavedSearchNotifications($userId, $propertyId)
    {
        $results = [
            'user_id' => $userId,
            'property_id' => $propertyId,
            'issues' => [],
            'saved_searches' => [],
            'property_details' => null,
            'user_details' => null
        ];

        // Check user
        $user = User::find($userId);
        if (!$user) {
            $results['issues'][] = "❌ User ID $userId not found";
            return $results;
        }
        
        $results['user_details'] = [
            'id' => $user->id,
            'email' => $user->email,
            'user_type' => $user->user_type,
            'active_status' => $user->active_status,
            'is_email_verified' => $user->is_email_verified ?? 'NULL'
        ];

        // Check user account status
        if ($user->active_status != '1') {
            $results['issues'][] = "❌ User account is not active (status: {$user->active_status})";
        }
        if (!$user->is_email_verified || $user->is_email_verified != '1') {
            $results['issues'][] = "❌ User email is not verified (verified: " . ($user->is_email_verified ?? 'NULL') . ")";
        }
        if (empty($user->email)) {
            $results['issues'][] = "❌ User has no email address";
        }

        // Check property
        $property = self::getPropertyDetails($propertyId);
        if (!$property) {
            $results['issues'][] = "❌ Property ID $propertyId not found";
            return $results;
        }

        $currentDate = now()->toDateString();
        $results['property_details'] = [
            'id' => $property->id,
            'status' => $property->status,
            'category' => $property->category,
            'start_date' => $property->start_date,
            'end_date' => $property->end_date,
            'current_date' => $currentDate,
            'owner_id' => $property->user_id
        ];

        // Check property status
        if ($property->status != '1') {
            $results['issues'][] = "❌ Property is not active (status: {$property->status})";
        }
        if ($property->start_date && $property->start_date > $currentDate) {
            $results['issues'][] = "❌ Property start date ({$property->start_date}) is in the future";
        }
        if ($property->end_date && $property->end_date < $currentDate) {
            $results['issues'][] = "❌ Property end date ({$property->end_date}) is in the past";
        }

        // Check user's saved searches
        $userSavedSearches = SaveSearch::where('user_id', $userId)->get();
        
        foreach ($userSavedSearches as $saveSearch) {
            $searchInfo = [
                'id' => $saveSearch->id,
                'name' => $saveSearch->name,
                'alert' => $saveSearch->alert,
                'query_param' => $saveSearch->query_param,
                'issues' => [],
                'matches_property' => false
            ];

            // Check saved search configuration
            if ($saveSearch->alert != 'rightAway') {
                $searchInfo['issues'][] = "Alert type is '{$saveSearch->alert}' (should be 'rightAway')";
            }
            if (empty($saveSearch->query_param)) {
                $searchInfo['issues'][] = "Query parameter is empty";
            }

            // Test if property matches this saved search
            if (!empty($saveSearch->query_param) && $saveSearch->alert == 'rightAway') {
                try {
                    $queryParam = $saveSearch->query_param . "&id={$property->id}";
                    $request = self::requestFromQueryString($queryParam);
                    $searchResults = self::getSearchResults($request);
                    
                    if (!$searchResults->isEmpty()) {
                        $searchInfo['matches_property'] = true;
                        $searchInfo['match_count'] = $searchResults->count();
                    } else {
                        $searchInfo['issues'][] = "Property doesn't match search criteria";
                        $searchInfo['tested_query'] = $queryParam;
                    }
                } catch (\Exception $e) {
                    $searchInfo['issues'][] = "Error testing search: " . $e->getMessage();
                }
            }

            $results['saved_searches'][] = $searchInfo;
        }

        return $results;
    }

    /**
     * Get user details from the database
     *
     * @param int $userId User ID
     * @return array|null User details or null if not found
     */
    public static function getUserDetails(int $userId): ?array
    {
        $user = User::find($userId);

        return $user ? $user->toArray() : null;
    }

    /**
     * Normalize sale type values for case-insensitive matching
     * Maps common variations to the correct database format
     *
     * @param string $saleType The sale type from user input
     * @return string The normalized sale type for database query
     */
    public static function normalizeSaleType(string $saleType): string
    {
        // Define mapping from lowercase/variations to correct database format
        $saleTypeMap = [
            "multi-family" => "Multi-Family",
            "multifamily" => "Multi-Family",
            "single-family" => "Single-Family",
            "singlefamily" => "Single-Family",
            "commercial_sale" => "Commercial_Sale",
            "commercial-sale" => "Commercial_Sale",
            "land_sale" => "land_sale",
            "land-sale" => "land_sale",
            "condo" => "Condo",
            "townhouse" => "Townhouse",
            "co-op" => "Co-op",
            "coop" => "Co-op",
            "sale" => "Sale",
        ];

        $lowercaseType = strtolower(trim($saleType));
        // Return mapped value if exists, otherwise return original with proper case
        if (isset($saleTypeMap[$lowercaseType])) {
            return $saleTypeMap[$lowercaseType];
        }
        // If no mapping found, return the original value (might be already correct)
        return $saleType;
    }


}
