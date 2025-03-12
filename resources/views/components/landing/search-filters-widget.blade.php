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
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">For Sale<span class="custom-caret"></span></div>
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
                                'land_sale' => 'Land for sale'
                            ];

                            $selectedCategory = request()->category;
                        @endphp

                        @foreach($options as $value => $label)
                            <input type="radio" id="{{ $value }}" name="sale_type" id="saleType" value="{{ $value }}" 
                                {{ ($loop->first || $selectedCategory == $value) ? 'checked' : '' }}>
                            <label for="{{ $value }}" class="radio-label">{{ $label }}</label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="custom-dropdown">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Price<span class="custom-caret"></span></div>
                <div class="custom-dropdown-menu Price-dropdown">
                <form action="" id="priceFilter">
                    <h3 class="dropdown-title">Price range</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="min-range">Minimum</label>
                                <span class="price-sign">$ </span>
                                <input type="text" class="form-control" data-type='number' name="min_price">
                            </div>
                        </div><div class="col-md-6">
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

            <div class="custom-dropdown">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Beds/Baths<span class="custom-caret"></span></div>
                <form action="" id="bedsNBathFilter">
                    <div class="custom-dropdown-menu bed-bath">
                        <h3 class="dropdown-title">Bedrooms & Bathrooms</h3>
                        <label>Bedrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="Any" name="beds" value="">
                            <label for="Any" class="radio-label">Any</label>

                            <input type="radio" id="Studio+" name="beds" value="0">
                            <label for="Studio+" class="radio-label">Studio</label>
                            @foreach (range(1,4) as $item)    
                                <input type="radio" id="beds-{{ $item }}" name="beds" value="{{ $item }}">
                                <label for="beds-{{ $item }}" class="radio-label">{{ $item }}+</label>
                            @endforeach
                        </div>
                        <label>Bathrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="bath-Any" name="attached_bath" value="">
                            <label for="bath-Any" class="radio-label">Any</label>
                            @foreach (range(1,5) as $item)    
                                <input type="radio" id="baths-{{ $item }}" name="attached_bath" value="{{ $item }}">
                                <label for="baths-{{ $item }}" class="radio-label">{{ $item }}+</label>
                            @endforeach
                        </div>
                        <div class="text-right">
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="custom-dropdown">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Property type<span class="custom-caret"></span></div>
                <form action="" id="propertyTypeFilter">
                    <div class="custom-dropdown-menu property-type">
                        <h3 class="dropdown-title">Property type</h3>
                
                        <!-- Commercial Property Types -->
                        <div class="checkbox-group commercial-options" style="display: none;">
                            <input type="checkbox" id="all" class="cinput">
                            <label for="all" class="checkbox-label"><div class="checkbox-custom"></div><span>All</span></label>
                
                            <input class="cinput" type="checkbox" name="comm_type[]" value="healthcare" id="Healthcare">
                            <label for="Healthcare" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/healthcare-icon.svg') }}" alt="Healthcare"></span>
                                <span>Healthcare</span>
                            </label>
                
                            <input class="cinput" type="checkbox" name="comm_type[]" value="industrial" id="Industrial">
                            <label for="Industrial" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/industrial-icon.svg') }}" alt="Industrial"></span>
                                <span>Industrial</span>
                            </label>
                
                            <input class="cinput" type="checkbox" name="comm_type[]" value="office" id="Office">
                            <label for="Office" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/office-icon.svg') }}" alt="Office"></span>
                                <span>Office</span>
                            </label>
                
                            <input class="cinput" type="checkbox" name="comm_type[]" value="restaurant" id="Restaurant">
                            <label for="Restaurant" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/restaurant-icon.svg') }}" alt="Restaurant"></span>
                                <span>Restaurant</span>
                            </label>
                
                            <input class="cinput" type="checkbox" name="comm_type[]" value="retail" id="Retail">
                            <label for="Retail" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/retail-icon.svg') }}" alt="Retail"></span>
                                <span>Retail</span>
                            </label>
                
                            <input class="cinput" type="checkbox" name="comm_type[]" value="multi-family" id="multi-family">
                            <label for="multi-family" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/multi-family.svg') }}" alt="Multi Family"></span>
                                <span>Multi Family</span>
                            </label>
                
                            <input type="checkbox" id="other" class="cinput">
                            <label for="other" class="checkbox-label"><div class="checkbox-custom"></div><span>Other</span></label>
                        </div>
                
                        <!-- Residential Property Types -->
                        <div class="checkbox-group residential-options" style="display: none;">
                            <input type="checkbox" class="cinput" id="Houses" name="property_type[]" value="houses">
                            <label for="Houses" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/houses-icon.svg') }}" alt="Houses"></span>
                                <span>Houses</span>
                            </label>
                
                            <input class="cinput" type="checkbox" id="Condos" name="property_type[]" value="condos">
                            <label for="Condos" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/condos-icon.svg') }}" alt="Condos"></span>
                                <span>Condos</span>
                            </label>
                
                            <input class="cinput" type="checkbox" id="multi-family-1" name="property_type[]" value="multi-family">
                            <label for="multi-family-1" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/multi-family.svg') }}" alt="Multi Family"></span>
                                <span>Multi Family</span>
                            </label>
                
                            <input class="cinput" type="checkbox" id="Land" name="property_type[]" value="land">
                            <label for="Land" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/land-sale.svg') }}" alt="Land"></span>
                                <span>Land</span>
                            </label>
                
                            <input class="cinput" type="checkbox" id="Commercial" name="property_type[]" value="commercial">
                            <label for="Commercial" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/commercial-icon.svg') }}" alt="Commercial"></span>
                                <span>Commercial</span>
                            </label>
                        </div>
                
                        <div class="text-right">
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="custom-dropdown">
                <form action="" id="moreFilters">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">More<span class="custom-caret"></span></div>
                <div class="custom-dropdown-menu more-filter">
                    <h3 class="dropdown-title">More filters</h3>
                    <div class="form-group">
                        <label for="keyword">Keyword (Comma separated)</label>
                        <input type="text" class="form-control" id="keyword" name="keyword" placeholder="Refine your search by entering keywords such as in-law, pool">
                    </div>
                    <div class="form-group">
                        <label for="keyword">Listing type</label>
                        <div class="btn-group">
                            <label class="btn selected" id="allBtn">
                                <input type="checkbox" id="allUser" checked> All
                            </label>
                            <label class="btn selected" id="byAgentBtn">
                                <input type="checkbox" name="user_type[]" value="agent" id="byAgent" checked> By Agent
                            </label>
                            <label class="btn selected" id="byOwnerBtn">
                                <input type="checkbox" name="user_type[]" value="landlord" id="byOwner" checked> By Owner
                            </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12"><label>Square feet</label></div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="number" class="form-control" name="min_sqft" placeholder="No Min">
                            </div>
                        </div><div class="col-md-6">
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
                        </div><div class="col-md-6">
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
                                <input type="number" class="form-control" name="min_year_built" placeholder="No Min">
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                                <input type="number" class="form-control" name="max_year_built" placeholder="No Max">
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