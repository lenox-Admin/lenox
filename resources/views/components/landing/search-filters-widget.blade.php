<section class="search-filter">
    <div class="dropdown-wrapper">
        <div class="filter-container">
            <form action="{{ request()->url() }}" id="submitFilter">
                @php
                    // Helper function to safely get request parameter(handle both arrays and strings)
                    function safeRequestValue($param)
                    {
                        $value = @request()->$param;
                        if (is_array($value)) {
                            return count($value) > 0 ? $value[0] : '';
                        }
                        return $value ?? '';
                    }
                @endphp
                <input type="hidden" name="street_number" class="keep-values" id="street_number"
                    value="{{ safeRequestValue('street_number') }}">
                <input type="hidden" name="street_name" class="keep-values" id="street_name"
                    value="{{ safeRequestValue('street_name') }}">
                <input type="hidden" name="street_type" class="keep-values" id="street_type"
                    value="{{ safeRequestValue('street_type') }}">
                <input type="hidden" name="city" class="keep-values" id="city"
                    value="{{ safeRequestValue('city') }}">
                <input type="hidden" name="state" class="keep-values" id="state"
                    value="{{ safeRequestValue('state') }}">
                <input type="hidden" name="zipcode" class="keep-values" id="zipcode"
                    value="{{ safeRequestValue('zipcode') }}">
                <input type="hidden" name="category" class="keep-values" id="category"
                    value="{{ safeRequestValue('category') }}">
                <input type="hidden" name="minimum_price" class="keep-values" id="minimum_price"
                    value="{{ safeRequestValue('min_price') }}">
                <input type="hidden" name="maximum_price" class="keep-values" id="minimum_price"
                    value="{{ safeRequestValue('max_price') }}">
                {{-- <input type="hidden" name="page" id="page" value="1">
<input type="hidden" name="sortBy" id="sortBy" value="desc"> --}}
                <input type="hidden" name="sortBy" id="sortBy" value="{{ request()->get('sortBy', 'desc') }}">
                <input type="hidden" name="page" id="page" value="{{ request()->get('page', 1) }}">
                <input type="hidden" name="sale_type" id="sale_type" value="{{ safeRequestValue('sale_type') }}">
            </form>
            <div class="custom-dropdown sale-or-rent-dropdown">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">For Sale<span
                        class="custom-caret"></span></div>
                <div class="custom-dropdown-menu filtered">
                    <h3 class="dropdown-title">For Sale</h3>
                    <div class="radio-group">
                        @php
                            $options = [
                                'for_sale' => 'For sale',
                                'residential_sale' => 'Residential for sale',
                                'commercial_sale' => 'Commercial for sale',
                                'residential_rental' => 'Residential for rent',
                                'commercial_rental' => 'Commercial for rent',
                                'land_sale' => 'Land for sale',
                            ];

                            $selectedCategory = request()->category;
                        @endphp

                        @foreach ($options as $value => $label)
                            <input type="radio" id="{{ $value }}" name="sale_type" id="saleType"
                                value="{{ $value }}"
                                {{ $loop->first || $selectedCategory == $value ? 'checked' : '' }}>
                            <label for="{{ $value }}" class="radio-label">{{ $label }}</label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="custom-dropdown price-filter-container">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">
                    <span class="price-filter-label">Price</span><span class="custom-caret"></span>
                </div>
                <div class="custom-dropdown-menu Price-dropdown">
                    <form action="" class="priceFilter">
                        <h3 class="dropdown-title">Price range</h3>
                        <label style="display:none" id="filter-price-info">
                            <span>Users enter price per sq ft as well as monthly total rent.</span>
                        </label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min-range">Minimum</label>
                                    <span class="price-sign">$ </span>
                                    <input type="text" class="form-control" data-type='price-number' name="min_price"
                                        id="min_price" value="{{ safeRequestValue('min_price') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max-range">Maximum</label>
                                    <span class="price-sign">$ </span>
                                    <input type="text" class="form-control" data-type='price-number'
                                        name="max_price" id="max_price" value="{{ safeRequestValue('max_price') }}">
                                </div>
                            </div>
                        </div>
                        <div class="flex-btn">
                            <a href="#" id="reset-price">Reset all filters</a>
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="custom-dropdown beds-filter-container">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)"><span
                        class="bads-baths-filter-label">Beds/Baths</span><span class="custom-caret"></span></div>
                <form action="" class="bedsNBathFilter">
                    <div class="custom-dropdown-menu bed-bath">
                        <h3 class="dropdown-title">Bedrooms & Bathrooms</h3>
                        <label>Bedrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="Any" name="beds" value="">
                            <label for="Any" class="radio-label">Any</label>

                            <input type="radio" id="Studio+" name="beds" value="0">
                            <label for="Studio+" class="radio-label">Studio</label>
                            @foreach (range(1, 4) as $item)
                                <input type="radio" id="beds-{{ $item }}" name="beds"
                                    value="{{ $item }}">
                                <label for="beds-{{ $item }}"
                                    class="radio-label">{{ $item }}+</label>
                            @endforeach
                        </div>
                        <label>Full Baths</label>
                        <div class="radio-group">
                            <input type="radio" id="bath-Any" name="attached_bath" value="">
                            <label for="bath-Any" class="radio-label">Any</label>
                            @foreach (range(1, 5) as $item)
                                <input type="radio" id="baths-{{ $item }}" name="attached_bath"
                                    value="{{ $item }}">
                                <label for="baths-{{ $item }}"
                                    class="radio-label">{{ $item }}+</label>
                            @endforeach
                        </div>
                        <div class="text-right">
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </div>
                </form>
            </div>
            @php
                $propertyTypes = [
                    'for_sale' => [
                        [
                            'id' => 'Houses',
                            'value' => 'Single-Family',
                            'icon' => 'houses-icon.svg',
                            'label' => 'Houses',
                        ],
                        ['id' => 'Condos', 'value' => 'Condo', 'icon' => 'condos-icon.svg', 'label' => 'Condos'],
                        [
                            'id' => 'multi-family-1',
                            'value' => 'Multi-Family',
                            'icon' => 'multi-family.svg',
                            'label' => 'Multi Family',
                        ],
                        ['id' => 'Land', 'value' => 'land_sale', 'icon' => 'land-sale.svg', 'label' => 'Land'],
                        [
                            'id' => 'Commercial',
                            'value' => 'Commercial_Sale',
                            'icon' => 'commercial-icon.svg',
                            'label' => 'Commercial',
                        ],
                    ],
                    'residential_sale' => [
                        [
                            'id' => 'SingleFamily',
                            'value' => 'single-family',
                            'icon' => 'houses-icon.svg',
                            'label' => 'Single Family',
                        ],
                        ['id' => 'Condos-1', 'value' => 'condo', 'icon' => 'condos-icon.svg', 'label' => 'Condo'],
                        [
                            'id' => 'multi-family-2',
                            'value' => 'multi-family',
                            'icon' => 'multi-family.svg',
                            'label' => 'Multi Family',
                        ],
                    ],
                    'residential_rental' => [
                        [
                            'id' => 'apartment',
                            'value' => 'apartment',
                            'icon' => 'apartments-icon.png',
                            'label' => 'Apartment',
                        ],
                        ['id' => 'Condos-2', 'value' => 'condo', 'icon' => 'condos-icon.svg', 'label' => 'Condo'],
                        ['id' => 'loft', 'value' => 'loft', 'icon' => 'houses-icon.svg', 'label' => 'Loft'],
                        [
                            'id' => 'single-family-3',
                            'value' => 'single-family',
                            'icon' => 'houses-icon.svg',
                            'label' => 'Single Family',
                        ],
                        [
                            'id' => 'townhouse',
                            'value' => 'townhouse',
                            'icon' => 'multi-family.svg',
                            'label' => 'Townhouse',
                        ],
                    ],
                    'commercial_sale' => [
                        [
                            'id' => 'Industrial',
                            'value' => 'industrial',
                            'icon' => 'industrial-icon.svg',
                            'label' => 'Industrial',
                        ],
                        [
                            'id' => 'Healthcare',
                            'value' => 'health',
                            'icon' => 'healthcare-icon.svg',
                            'label' => 'Healthcare',
                        ],
                        [
                            'id' => 'Restaurant',
                            'value' => 'restaurant',
                            'icon' => 'restaurant-icon.svg',
                            'label' => 'Restaurant',
                        ],
                        [
                            'id' => 'multi-family-4',
                            'value' => 'multi-family',
                            'icon' => 'multi-family.svg',
                            'label' => 'Multi Family',
                        ],
                        ['id' => 'Office', 'value' => 'office', 'icon' => 'office-icon.svg', 'label' => 'Office'],
                        ['id' => 'Retail', 'value' => 'retail', 'icon' => 'retail-icon.svg', 'label' => 'Retail'],
                        ['id' => 'Other', 'value' => 'other', 'label' => 'Other'],
                    ],
                    'commercial_rental' => [
                        [
                            'id' => 'Industrial-1',
                            'value' => 'industrial',
                            'icon' => 'industrial-icon.svg',
                            'label' => 'Industrial',
                        ],
                        [
                            'id' => 'Healthcare-1',
                            'value' => 'health',
                            'icon' => 'healthcare-icon.svg',
                            'label' => 'Healthcare',
                        ],
                        [
                            'id' => 'Restaurant-1',
                            'value' => 'restaurant',
                            'icon' => 'restaurant-icon.svg',
                            'label' => 'Restaurant',
                        ],
                        ['id' => 'Office-1', 'value' => 'office', 'icon' => 'office-icon.svg', 'label' => 'Office'],
                        ['id' => 'Retail-1', 'value' => 'retail', 'icon' => 'retail-icon.svg', 'label' => 'Retail'],
                        ['id' => 'Other-1', 'value' => 'other', 'label' => 'Other'],
                    ],
                ];
            @endphp

            @foreach ($propertyTypes as $category => $types)
                @php
                    $name = in_array($category, ['for_sale', 'residential_sale'])
                        ? 'sale_type'
                        : ($category == 'commercial_sale'
                            ? 'comm_type'
                            : 'type');
                @endphp
                <div class="custom-dropdown hide propertyType-filter-container {{ $category }}">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">
                        Property type<span class="custom-caret"></span></div>
                    <form action="" class="propertyTypeFilter">
                        <div class="custom-dropdown-menu property-type">
                            <h3 class="dropdown-title">Property type</h3>
                            <div class="checkbox-group">
                                <input type="checkbox" class="cinput" name="allBtn" value="all"
                                    id="{{ $category . '-all' }}">
                                <label for="{{ $category . '-all' }}" class="checkbox-label">
                                    <div class="checkbox-custom"></div>
                                    <span>All</span>
                                </label>
                                @foreach ($types as $type)
                                    <input type="checkbox" class="cinput" id="{{ $type['id'] }}"
                                        name="{{ $name }}[]" data-label="{{ $type['label'] }}"
                                        value="{{ $type['value'] }}" @if (request()->has('sale_type') && in_array($type['value'], (array) request()->sale_type)) checked @endif>
                                    <label for="{{ $type['id'] }}" class="checkbox-label">
                                        <div class="checkbox-custom"></div>
                                        @if (isset($type['icon']))
                                            <span class="checkbox-icon"><img
                                                    src="{{ asset('assets/img/' . $type['icon']) }}"
                                                    alt="{{ $type['label'] }}"></span>
                                        @endif
                                        <span>{{ $type['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="text-right">
                                <button type="submit" class="blue-button">Apply</button>
                            </div>
                        </div>
                    </form>
                </div>
            @endforeach

            <div class="custom-dropdown" id="moreFiltersContainer">
                <form action="" class="moreFilters">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">
                        <span class="more-filter-label">More</span><span class="custom-caret"></span>
                    </div>
                    <div class="custom-dropdown-menu more-filter">
                        <h3 class="dropdown-title">More filters</h3>
                        <div class="form-group">
                            <label for="keyword">Keyword</label>
                            <input type="text" class="form-control" id="keyword" name="keyword"
                                placeholder="luxury, pool, garage"
                                title="Enter keywords separated by commas">
                        </div>
                        

                        <div class="form-group residentialSaleMoreFilters hide">
                            <div class="checkbox-group first">
                                <input type="checkbox" class="cinput" id="checkbox1" name="openhouse"
                                    value="true">
                                <label for="checkbox1" class="checkbox-label">
                                    <div class="checkbox-custom"></div>
                                    <span>Show only properties with Open Houses</span>
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="keyword">Listing type</label>
                            <div class="btn-group">
                                <label class="btn selected" id="allBtn">
                                    <input type="checkbox" id="allUser" checked> All
                                </label>
                                <label class="btn selected" id="byAgentBtn">
                                    <input type="checkbox" name="user_type[]" value="agent" id="byAgent" checked>
                                    By Agent
                                </label>
                                <label class="btn selected" id="byOwnerBtn">
                                    <input type="checkbox" name="user_type[]" value="landlord" id="byOwner"
                                        checked> By Owner
                                </label>
                            </div>
                        </div>

                        <div class="row residentialMoreFilters hide">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Parking</label></div>
                            @foreach (\App\Constants::PARKING as $key => $value)
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <div class="checkbox-group others">
                                            <input type="checkbox" class="cinput" name="parking[]"
                                                id='{{ "parkingCheckbox-$loop->index" }}'
                                                value="{{ $key }}">
                                            <label for='{{ "parkingCheckbox-$loop->index" }}' class="checkbox-label">
                                                <div class="checkbox-custom"></div>
                                                <span>{{ $value }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row residentialMoreFilters hide">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Laundry</label></div>
                            @foreach (\App\Constants::LAUNDRY as $key => $value)
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <div class="checkbox-group others">
                                            <input type="checkbox" class="cinput" name="laundry[]"
                                                id='{{ "laundryCheckbox-$loop->index" }}'
                                                value="{{ $key }}">
                                            <label for='{{ "laundryCheckbox-$loop->index" }}' class="checkbox-label">
                                                <div class="checkbox-custom"></div>
                                                <span>{{ $value }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row residentialMoreFilters hide">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Pets</label></div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput pets-checkbox" id="checkbox7"
                                            name="pets[]" value="no">
                                        <label for="checkbox7" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>No pets</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput pets-checkbox" id="checkbox8"
                                            name="pets[]" value="dogs">
                                        <label for="checkbox8" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Dogs allowed</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput pets-checkbox" id="checkbox9"
                                            name="pets[]" value="cats">
                                        <label for="checkbox9" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Cats allowed</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput pets-checkbox" id="checkbox10"
                                            name="pets[]" value="both">
                                        <label for="checkbox10" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Cats and Dogs allowed</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row residentialMoreFilters hide">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Utilities</label></div>
                            @foreach (\App\Constants::UTILITIES as $key => $value)
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <div class="checkbox-group others">
                                            <input type="checkbox" class="cinput utilities" name="utilities[]"
                                                id='{{ "utilitiesCheckbox-$loop->index" }}'
                                                value="{{ $key }}">
                                            <label for='{{ "utilitiesCheckbox-$loop->index" }}'
                                                class="checkbox-label">
                                                <div class="checkbox-custom"></div>
                                                <span>{{ $value }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row" id="sqFtFilter">
                            <div class="col-md-12"><label>Square footage</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="min_sqft" placeholder="No Min"
                                        id="min_sqft" data-type="price-number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="max_sqft" placeholder="No Max"
                                        id="max_sqft" data-type="price-number">
                                </div>
                            </div>
                        </div>
                        <div class="row" id="lotSizeFilter">
                            <div class="col-md-12"><label>Lot size</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control" name="min_lot_size" id="min_lot_size">
                                        <option value="">No Min</option>
                                        <option value="2000">2000 Sq. Ft</option>
                                        <option value="4000">4000 Sq. Ft</option>
                                        <option value="6000">6000 Sq. Ft</option>
                                        <option value="8000">8000 Sq. Ft</option>
                                        <option value="10890">0.25 Acre</option> <!-- 1 acre = 43,560 sq. ft -->
                                        <option value="21780">0.5 Acre</option>
                                        <option value="43560">1 Acre</option>
                                        <option value="130680">3 Acres</option>
                                        <option value="217800">5 Acres</option>
                                        <option value="435600">10 Acres</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control" name="max_lot_size" id="max_lot_size">
                                        <option value="">No Max</option>
                                        <option value="2000">2000 Sq. Ft</option>
                                        <option value="4000">4000 Sq. Ft</option>
                                        <option value="6000">6000 Sq. Ft</option>
                                        <option value="8000">8000 Sq. Ft</option>
                                        <option value="10890">0.25 Acre</option> <!-- 1 acre = 43,560 sq. ft -->
                                        <option value="21780">0.5 Acre</option>
                                        <option value="43560">1 Acre</option>
                                        <option value="130680">3 Acres</option>
                                        <option value="217800">5 Acres</option>
                                        <option value="435600">10 Acres</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="yearBuiltFilter">
                            <div class="col-md-12"><label>Year built</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="min_year_built"
                                        placeholder="No Min" id="min_year_built">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="max_year_built"
                                        placeholder="No Max" id="max_year_built">
                                </div>
                            </div>
                        </div>
                        <div class="flex-btn">
                            <a href="#" id="reset-filters">Reset all filters</a>
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </div>
            </div>

            <div class="custom-dropdown saveSearchContainer">
                <div id="saveSearchToggle" class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Save Search
                    <span class="custom-caret"></span>
                </div>

                <div class="custom-dropdown-menu more-filter">
                    <div class="criteria-saved-msg"
                        style="padding-bottom:10px;font-size:16px;font-weight: bold; lign-items: center;display: none;">
                        Criteria Saved!
                    </div>
                    <div class="form-group">
                        <label for="searchkeyword">Name your search below</label>
                        <input type="text" class="form-control" id="searchkeyword" name="searchkeyword"
                            placeholder="e.g.,Providence, RI">
                    </div>
                    <div class="dropdown-title search-criteria-summary"></div>

                    <input type="hidden" class="form-control" id="search-query-param" name="search-query-param">
                    <div class="row" id="alert">
                        <div class="col-md-12"><label>How often do you want alerts?</label></div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <select class="form-control" name="alert_notification" id="alert_notification">
                                    <option value="rightAway">Right Away</option>
                                    <option value="daily">Once a Day</option>
                                    <option value="no">No email notification please</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="button" class="blue-button" id="saveSearchSubmit">Submit</button>
                    </div>
                </div>

            </div>
        </div>
</section>