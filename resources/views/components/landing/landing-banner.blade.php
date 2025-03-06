<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                <h1 class="top">The Future of <span class="blue-text font-gendy">Real</span><span
                        class="font-gendy">Estate</span> is <span class="red-text">Here</span></h1>
                <h2>Advertise all types of Real Estate for FREE!</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-sm-12 col-xs-12">
                <form class="form-inline" action="{{ route('search.results') }}" method="get">
                    <div class="select-option">
                        <select class="form-control" name="category" id="main-category">
                            <option value="">For sale</option>
                            <option value="">Property Type</option>
                            <option name="residential_sale" id="category_residential_sale" value="residential_sale">
                                Residential for sale</option>
                            <option name="commercial_sale" id="category_commercial_sale" value="commercial_sale">
                                Commercial for sale</option>
                            <option name="residential_rental" id="category_residential" value="residential_rental">
                                Residential for rent</option>
                            <option name="commercial_rental" id="category_commercial" value="commercial_rental">
                                Commercial for rent</option>                            
                            <option name="land_sale" id="category_land_sale" value="land_sale">Land for sale</option>
                        </select>
                    </div>
                    <div class="divider"></div>
                    <div class="form-group">
                        <input class="search-icon" type="image" src="{{ asset('assets/img/search.svg') }}" alt="Search Icon" />
                        <input type="text" id="searchTerms" name="searchTerms" class="form-control" placeholder="Address, City or Zip" />
                    </div>
                    <input type="hidden" name="street_number" id="street_number">
                    <input type="hidden" name="street_name" id="street_name">
                    <input type="hidden" name="street_type" id="street_type">
                    <input type="hidden" name="city" id="city">
                    <input type="hidden" name="state" id="state">
                    <input type="hidden" name="zipcode" id="zipcode">
                </form>
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div><img class="w-100" src="{{ asset('assets/img/landing-banner-right.png') }}" alt="The Future of RealEstate is Here" /></div>
            </div>
        </div>
    </div>
</div>
