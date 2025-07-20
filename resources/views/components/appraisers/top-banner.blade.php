<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <h1 class="top">Find the best <span class="blue-text">Appraisers</span></h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-12 col-xs-12">
                <h2>What city are you looking in?</h2>
                <!-- <form class="form-inline" action="{{ url('/appraiserlisting') }}" method="get">
                    <input type="hidden" name="city" />

                    <div class="form-group">
                        <input type="text" id="searchTerms" class="form-control ui-autocomplete-input" name="q"
                            value="" placeholder="Address, City or Zip" autocomplete="off">
                        <input class="search-icon" type="image" src="{{ asset('assets/img/search.svg') }}" alt="Search Icon">
                    </div>
                </form> -->
                <form class="form-inline" action="{{ route('users.listing', 'appraiserlisting') }}"
                    method="get">
                    <input type="hidden" name="street_number" id="street_number">
                    <input type="hidden" name="street_name" id="street_name">
                    <input type="hidden" name="street_type" id="street_type">
                    <input type="hidden" name="city" id="city">
                    <input type="hidden" name="state" id="state">
                    <input type="hidden" name="zipcode" id="zipcode">
                    <input type="hidden" name="category" id="category" value="appraiser">
                    <div class="form-group">
                        <input type="text" id="searchTerms" class="form-control ui-autocomplete-input" name="q" 
                            placeholder="Address, City or Zip" autocomplete="off">
                        <input class="search-icon" type="image" src="{{ asset('assets/img/search.svg') }}"
                            alt="Search Icon">
                    </div>
                </form>
            </div>
            <div class="col-md-8 col-sm-12 col-xs-12">
                <div><img class="w-100" src="{{ asset('assets/img/appraisers-banner.jpg') }}"
                        alt="Real estate agent banner"></div>
            </div>
        </div>
    </div>
</div>