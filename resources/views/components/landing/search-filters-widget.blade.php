<section class="search-filter">
    <div class="dropdown-wrapper">
        <div class="filter-container">
            <form action="{{ request()->url() }}" id="submitFilter">
                <input type="hidden" name="street_number" id="street_number" value="{{ @request()->street_number }}">
                <input type="hidden" name="street_name" id="street_name" value="{{ @request()->street_name }}">
                <input type="hidden" name="street_type" id="street_type" value="{{ @request()->street_type }}">
                <input type="hidden" name="city" id="city" value="{{ @request()->city }}">
                <input type="hidden" name="state" id="state" value="{{ @request()->state }}">
                <input type="hidden" name="zipcode" id="zipcode" value="{{ @request()->zipcode }}">
                <input type="hidden" name="category" id="category" value="{{ @request()->category }}">
                <input type="hidden" name="page" id="page" value="1">
                <input type="hidden" name="sortBy" id="sortBy" value="desc">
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
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Price<span
                        class="custom-caret"></span></div>
                <div class="custom-dropdown-menu Price-dropdown">
                    <form action="" class="priceFilter">
                        <h3 class="dropdown-title">Price range</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min-range">Minimum</label>
                                    <span class="price-sign">$ </span>
                                    <input type="text" class="form-control" data-type='number' name="min_price">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max-range">Maximum</label>
                                    <span class="price-sign">$ </span>
                                    <input type="text" class="form-control" data-type='number' name="max_price">
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="custom-dropdown beds-filter-container">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Beds/Baths<span
                        class="custom-caret"></span></div>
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
                        <label>Bathrooms</label>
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
                            'value' => 'healthcare',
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
                            'value' => 'healthcare',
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
                    $name =
                        $category == 'for_sale' ? 'sale_type' : ($category == 'commercial_sale' ? 'comm_type' : 'type');
                @endphp
                <div class="custom-dropdown hide propertyType-filter-container {{ $category }}">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Property type<span
                            class="custom-caret"></span></div>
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
                                        name="{{ $name }}[]" value="{{ $type['value'] }}">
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


            <div class="custom-dropdown">
                <form action="" class="moreFilters">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">More<span
                            class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu more-filter">
                        <h3 class="dropdown-title">More filters</h3>
                        <div class="form-group">
                            <label for="keyword">Keyword (Comma separated)</label>
                            <input type="text" class="form-control" id="keyword" name="keyword"
                                placeholder="Refine your search by entering keywords such as in-law, pool">
                        </div>
                        <div class="form-group">
                            <div class="checkbox-group first">
                                <input type="checkbox" class="cinput" id="checkbox1">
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
                        <div class="row">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Parking</label></div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox2">
                                        <label for="checkbox2" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Off-street</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox3">
                                        <label for="checkbox3" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Garage</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox4">
                                        <label for="checkbox4" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>No Parking</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Laundry</label></div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox5">
                                        <label for="checkbox5" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>On-site</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox6">
                                        <label for="checkbox6" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>In-unit</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Pets</label></div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox7">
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
                                        <input type="checkbox" class="cinput" id="checkbox8">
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
                                        <input type="checkbox" class="cinput" id="checkbox9">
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
                                        <input type="checkbox" class="cinput" id="checkbox10">
                                        <label for="checkbox10" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Cats and Dogs allowed</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label style="margin-bottom: 5px;">Utilities</label></div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox11">
                                        <label for="checkbox11" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>No utilities included</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox12">
                                        <label for="checkbox12" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Heat included</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox13">
                                        <label for="checkbox13" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Electricity included</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <div class="checkbox-group others">
                                        <input type="checkbox" class="cinput" id="checkbox14">
                                        <label for="checkbox14" class="checkbox-label">
                                            <div class="checkbox-custom"></div>
                                            <span>Heat and Electric included</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label>Square feet</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="min_sqft" placeholder="No Min">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="max_sqft" placeholder="No Max">
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
                        <div class="row">
                            <div class="col-md-12"><label>Year built</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="min_year_built"
                                        placeholder="No Min">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="max_year_built"
                                        placeholder="No Max">
                                </div>
                            </div>
                        </div>
                        <div class="flex-btn">
                            <a href="{{ route('search.results') }}">Reset all filters</a>
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </div>
            </div>
        </div>
    <a href="#" class="blue-button">Save search</a>
    </div>
</section>
