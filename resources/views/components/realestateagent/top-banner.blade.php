<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <h1 class="top">Find the best <span class="blue-text font-gendy">Real</span><span
                        class="font-gendy">Estate</span> agents</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-12 col-xs-12">
                <h2>What city are you looking in?</h2>
                <form class="form-inline" action="{{ url('/realestateagentlisting')}}"
                    method="get">
                    <input type="hidden" name="city" />
                    <div class="form-group">
                        <input type="text" id="searchTerms" class="form-control ui-autocomplete-input" name="q"
                            value="" placeholder="Address, City or Zip" autocomplete="off">
                        <input class="search-icon" type="image" src="{{ asset('assets/img/search.svg') }}"
                            alt="Search Icon">
                    </div>
                </form>
            </div>
            <div class="col-md-8 col-sm-12 col-xs-12">
                <div><img class="w-100" src="{{ asset('assets/img/real-estate-agent-banner.jpg') }}"
                        alt="Real estate agent banner"></div>
            </div>
        </div>
    </div>
</div>
