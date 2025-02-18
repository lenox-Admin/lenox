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
                <input type="hidden" name="page" id="page" value="1">
                <input type="hidden" name="min_price" id="minPrice" value="">
                <input type="hidden" name="max_price" id="maxPrice" value="">
                <input type="hidden" name="beds" id="beds" value="0">
                <input type="hidden" name="attached_bath" id="attached_bath" value="0">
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
                                <input type="number" class="form-control" name="minPrice">
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                                <label for="max-range">Maximum</label>
                                <input type="number" class="form-control" name="maxPrice">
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
                            <input type="radio" id="Any" name="radio" value="Any">
                            <label for="Any" class="radio-label" name="beds" value="0">Any</label>

                            <input type="radio" id="Studio+" name="radio" value="Studio+">
                            <label for="Studio+" class="radio-label" name="beds" value="0">Studio+</label>

                            <input type="radio" id="1+" name="radio" value="1+">
                            <label for="1+" class="radio-label" name="beds" value="1">1+</label>

                            <input type="radio" id="2+" name="radio" value="2+">
                            <label for="2+" class="radio-label" name="beds" value="2">2+</label>

                            <input type="radio" id="3+" name="radio" value="3+">
                            <label for="3+" class="radio-label" name="beds" value="3">3+</label>

                            <input type="radio" id="4+" name="radio" value="4+">
                            <label for="4+" class="radio-label" name="beds" value="4">4+</label>
                        </div>
                        <label>Bathrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="bath-Any" name="radio" value="Any">
                            <label for="bath-Any" class="radio-label" name="attached_bath" value="0">Any</label>

                            <input type="radio" id="bath-1+" name="radio" value="1+">
                            <label for="bath-1+" class="radio-label" name="attached_bath" value="1">1+</label>

                            <input type="radio" id="bath-2+" name="radio" value="2+">
                            <label for="bath-2+" class="radio-label" name="attached_bath" value="2">2+</label>

                            <input type="radio" id="bath-3+" name="radio" value="3+">
                            <label for="bath-3+" class="radio-label" name="attached_bath" value="3">3+</label>

                            <input type="radio" id="bath-4+" name="radio" value="4+">
                            <label for="bath-4+" class="radio-label" name="attached_bath" value="4">4+</label>

                            <input type="radio" id="bath-5+" name="radio" value="5+">
                            <label for="bath-5+" class="radio-label" name="attached_bath" value="5">5+</label>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="blue-button">Apply</button>
                        </div>
                    </div>
                </form>
            </div>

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
            <div class="custom-dropdown">
                <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">More<span class="custom-caret"></span></div>
                <div class="custom-dropdown-menu more-filter">
                    <h3 class="dropdown-title">More filters</h3>
                    <div class="form-group">
                        <label for="keyword">Keyword (Comma separated)</label>
                        <input type="text" class="form-control" id="keyword" placeholder="Refine your search by entering keywords such as in-law, pool">
                    </div>
                    <div class="form-group">
                        <label for="keyword">Listing type</label>
                        <div class="radio-group">
                            <input type="radio" id="All" name="radio" value="All">
                            <label for="All" class="radio-label">All</label>

                            <input type="radio" id="agent" name="radio" value="By Agent">
                            <label for="agent" class="radio-label">By Agent</label>

                            <input type="radio" id="Owner" name="radio" value="By Owner">
                            <label for="Owner" class="radio-label">By Owner</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12"><label>Square feet</label></div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="No Min">
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="No Max">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12"><label>Lot size</label></div>
                        <div class="col-md-6">
                            <div class="form-group">
                            <select class="form-control" id="min-range">
                                <option>No Min</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                            <select class="form-control" id="min-range">
                                <option>No Max</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12"><label>Year built</label></div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="No Min">
                            </div>
                        </div><div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="No Max">
                            </div>
                        </div>
                    </div>
                    <div class="flex-btn"><a href="#">Reset all filters</a> <a href="#" class="blue-button">Apply</a></div>
                </div>
            </div>
        </div>
        <a href="#" class="blue-button">Save search</a>
    </div>
</section>