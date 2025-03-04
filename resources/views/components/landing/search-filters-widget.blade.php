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
            </form>
            <div class="custom-dropdown">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">For sale<span class="custom-caret"></span></div>
                <div class="custom-dropdown-menu filtered">
                    <h3 class="dropdown-title">For sale</h3>
                    <div class="radio-group">
                        <input type="radio" id="sale" name="radio" value="For sale">
                        <label for="sale" class="radio-label">For sale</label>

                        <input type="radio" id="property-type" name="radio" value="Property Type">
                        <label for="property-type" class="radio-label">Property Type</label>

                        <input type="radio" id="Residential-sale" name="radio" value="Residential for sale">
                        <label for="Residential-sale" class="radio-label">
                            Residential for sale</label>

                        <input type="radio" id="Commercial-sale" name="radio" value="Commercial for Sale">
                        <label for="Commercial-sale" class="radio-label">
                            Commercial for sale</label>

                        <input type="radio" id="Residential-rent" name="radio" value="Residential for rent">
                        <label for="Residential-rent" class="radio-label">
                            Residential for rent</label>

                        <input type="radio" id="Commercial-rent" name="radio" value="Commercial for rent">
                        <label for="Commercial-rent" class="radio-label">
                            Commercial for rent</label>

                            <input type="radio" id="land-sale" name="radio" value="Land for sale">
                        <label for="land-sale" class="radio-label">Land for sale</label>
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
                                <input type="number" class="form-control" name="min_price">
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                                <label for="max-range">Maximum</label>
                                <span class="price-sign">$ </span>
                                <input type="number" class="form-control" name="max_price">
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
                            <input type="radio" id="Any" name="beds" value="0">
                            <label for="Any" class="radio-label">Any</label>

                            <input type="radio" id="Studio+" name="beds" value="0">
                            <label for="Studio+" class="radio-label">Studio+</label>
                            @foreach (range(1,4) as $item)    
                                <input type="radio" id="beds-{{ $item }}" name="beds" value="{{ $item }}">
                                <label for="beds-{{ $item }}" class="radio-label">{{ $item }}+</label>
                            @endforeach
                        </div>
                        <label>Bathrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="bath-Any" name="attached_bath" value="0">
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

            @if (in_array(request()->category, ['commercial_sale', 'commercial_rental']))
                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Property type<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu property-type">
                        <h3 class="dropdown-title">Property type</h3>
                        <div class="checkbox-group">
                            <input type="checkbox" id="all" class="cinput">
                            <label for="all" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span>All</span>
                            </label>
                            <input type="checkbox" id="Healthcare" class="cinput">
                            <label for="Healthcare" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/healthcare-icon.svg') }}" alt="Healthcare"></span>
                                <span>Healthcare</span>
                            </label>
                            <input class="cinput" type="checkbox" id="Industrial">
                            <label for="Industrial" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/industrial-icon.svg') }}" alt="Industrial"></span>
                                <span>Industrial</span>
                            </label>
                            <input class="cinput" type="checkbox" id="Office">
                            <label for="Office" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/office-icon.svg') }}" alt="Office"></span>
                                <span>Office</span>
                            </label>
                            <input class="cinput" type="checkbox" id="Restaurant">
                            <label for="Restaurant" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/restaurant-icon.svg') }}" alt="Restaurant"></span>
                                <span>Restaurant</span>
                            </label>
                            <input class="cinput" type="checkbox" id="Retail">
                            <label for="Retail" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/retail-icon.svg') }}" alt="Retail"></span>
                                <span>Retail</span>
                            </label>
                            <input class="cinput" type="checkbox" id="multi-family">
                            <label for="multi-family" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/multi-family.svg') }}" alt="Multi Family"></span>
                                <span>Multi Family</span>
                            </label>
                            <input type="checkbox" id="other" class="cinput">
                            <label for="other" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span>Other</span>
                            </label>
                        </div>
                        <div class=""><a href="#" class="blue-button w-100">Apply</a></div>
                    </div>
                </div>
            @else    
                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Property type<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu property-type">
                        <h3 class="dropdown-title">Property type</h3>
                        <div class="checkbox-group">
                            <input type="checkbox" id="Houses" class="cinput">
                            <label for="Houses" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/houses-icon.svg') }}" alt="Houses"></span>
                                <span>Houses</span>
                            </label>

                            <input class="cinput" type="checkbox" id="Condos">
                            <label for="Condos" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/condos-icon.svg') }}" alt="Condos"></span>
                                <span>Condos</span>
                            </label>

                            <input class="cinput" type="checkbox" id="multi-family">
                            <label for="multi-family" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/multi-family.svg') }}" alt="Multi Family"></span>
                                <span>Multi Family</span>
                            </label>

                            <input class="cinput" type="checkbox" id="Land">
                            <label for="Land" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/land-sale.svg') }}" alt="Land"></span>
                                <span>Land</span>
                            </label>

                            <input class="cinput" type="checkbox" id="Commercial">
                            <label for="Commercial" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/commercial-icon.svg') }}" alt="Commercial"></span>
                                <span>Commercial</span>
                            </label>
                        </div>
                        <div class=""><a href="#" class="blue-button w-100">Apply</a></div>
                    </div>
                </div>
            @endif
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
                                <input type="checkbox" id="all" checked> All
                            </label>
                            <label class="btn selected" id="byAgentBtn">
                                <input type="checkbox" id="byAgent" checked> By Agent
                            </label>
                            <label class="btn selected" id="byOwnerBtn">
                                <input type="checkbox" id="byOwner" checked> By Owner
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
                                <select class="form-control" id="min-range">
                                    <option value="">No Min</option>
                                    <option value="">2000 Sq. Ft</option>
                                    <option value="">4000 Sq. Ft</option>
                                    <option value="">6000 Sq. Ft</option>
                                    <option value="">8000 Sq. Ft</option>
                                    <option value="">0.25 Acre</option>
                                    <option value="">0.5 Acre</option>
                                    <option value="">1 Acre</option>
                                    <option value="">3 Acres</option>
                                    <option value="">5 Acres</option>
                                    <option value="">10 Acres</option>
                                </select>
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                                <select class="form-control" id="max-range">
                                    <option value="">No Max</option>
                                    <option value="">2000 Sq. Ft</option>
                                    <option value="">4000 Sq. Ft</option>
                                    <option value="">6000 Sq. Ft</option>
                                    <option value="">8000 Sq. Ft</option>
                                    <option value="">0.25 Acre</option>
                                    <option value="">0.5 Acre</option>
                                    <option value="">1 Acre</option>
                                    <option value="">3 Acres</option>
                                    <option value="">5 Acres</option>
                                    <option value="">10 Acres</option>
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