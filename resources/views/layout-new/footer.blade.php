<!-- begin:footer -->
@if (!request()->is('new-dashboard') && !request()->is('new-dashboard/*'))
<footer id="footer" class="footer footer-standard pt10 pb10">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-12">
                <img class="footer-logo" src="<?php echo e(asset('assets/img/footer-logo.svg')); ?>" height="80" />
            </div>
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 footer-menu">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="title">RESIDENTIAL</div>
                        <ul>
                            <li><a href="{{ url('') }}/realestateagent">Real Estate Agents</a></li>
                            <li><a href="{{ url('') }}/buyer-information">Buyer Information</a></li>
                            <li><a href="{{ url('') }}/home-sale-information">Seller Information</a></li>
                            <li><a href="{{ url('') }}/open-houses">Open house</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="title">COMMERCIAL</div>
                        <ul>
                            <li><a href="{{ url('') }}/search-results?category=commercial_sale&city=">Buy
                                    and sell properties</a></li>
                            <li><a href="{{ url('') }}/search-results?category=commercial_rental&city=">Find
                                    or Lease Properties</a></li>
                            <li><a href="{{ url('') }}/user/create">List your property</a></li>
                            <li><a href="{{ url('') }}/real-estate-professionals">Pick your team</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="title">BUY, RENT, SELL</div>
                        <ul>
                            <li><a href="{{ url('') }}/how-it-works">How It Works</a></li>
                            <li><a href="{{ url('') }}/landlord-all-you-need-to-know">Landlord Information</a>
                            </li>
                            <li><a href="{{ url('') }}/tenant-all-you-need-to-know">Tenant Information</a></li>
                            <li><a href="{{ url('') }}/contact-us">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-dropdown-menu-box">
        <div class="container">
            <nav class="navbar navbar-custom">
                <ul class="nav navbar-nav">
                    <!-- Homes -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#homes-menu">Homes <span
                                class="caret"></span></a>
                        <div id="homes-menu" class="dropdown-menu-custom">
                            <ul>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=barrington">Barrington
                                        Homes</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=bristol">Bristol
                                        real estate</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=burrillville">Burrillville
                                        real estate</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=central falls">Central
                                        Falls real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=charlestown">Charlestown
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=coventry">Coventry
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=cranston">Cranston
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=cumberland">Cumberland
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=east greenwich">East
                                        Greenwich real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=east providence">East
                                        Providence real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=exeter">Exeter
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=hopkinton">Hopkinton
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=jamestown">Jametown
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=johnston">Johnston
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=lincoln">Lincoln
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=little compton">Little
                                        Compton real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=narragansett">Narragansett
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=newport">Newport
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=north kingstown">North
                                        Kingstown real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=north providence">North
                                        Providence real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=north smithfield">North
                                        Smithfield real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=pawtucket">Pawtucket
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=portsmouth">Portsmouth
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=providence">Providence
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=Richmond">Richmond
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=scituate">Scituate
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=smithfield">Smithfield
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=south kingstown">South
                                        Kingstown real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=tiverton">Tiverton
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=warren">Warren
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=warwick">Warwick
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=west warwick">West
                                        Warwick real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=westerly">Westerly
                                        real estate
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_sale&city=woonsocket">Woonsocket
                                        real estate
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <!-- Apartments -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#apartments-menu">Apartments <span
                                class="caret"></span></a>
                        <div id="apartments-menu" class="dropdown-menu-custom">
                            <ul>
                                <li>
                                    <a
                                        href="{{ url('/search-results') }}?category=residential_rental&amp;city=barrington">Barrington
                                        apartments for rent</a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&amp;city=bristol">Bristol
                                        apartments for rent</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&amp;city=burrillville">Burrillville
                                        apartments for rent</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=central falls">Central
                                        Falls apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=charlestown">Charlestown
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=coventry">Coventry
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=cranston">Cranston
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=cumberland">Cumberland
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=east greenwich">East
                                        Greenwich apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=east providence">East
                                        Providence apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=exeter">Exeter
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=hopkinton">Hopkinton
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=jamestown">Jametown
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=johnston">Johnston
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=lincoln">Lincoln
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=little compton">Little
                                        Compton apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=narragansett">Narragansett
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=newport">Newport
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=north kingstown">North
                                        Kingstown apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=north providence">North
                                        Providence apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=north smithfield">North
                                        Smithfield apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=pawtucket">Pawtucket
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=portsmouth">Portsmouth
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=providence">Providence
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=Richmond">Richmond
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=scituate">Scituate
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=smithfield">Smithfield
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=south kingstown">South
                                        Kingstown apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=tiverton">Tiverton
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=warren">Warren
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=warwick">Warwick
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=west warwick">West
                                        Warwick apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=westerly">Westerly
                                        apartments for rent
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=residential_rental&city=woonsocket">Woonsocket
                                        apartments for rent
                                    </a>
                                </li>
                            </ul>
                            </a>
                        </div>
                    </li>
                    <!-- Commercial -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#commercial-menu">Commercial <span
                                class="caret"></span></a>
                        <div id="commercial-menu" class="dropdown-menu-custom">
                            <ul>
                                <li>
                                    <a
                                        href="{{ url('/search-results') }}?category=commercial_sale&amp;city=barrington">Barrington
                                        commercial</a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&amp;city=bristol">Bristol
                                        commercial</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&amp;city=burrillville">Burrillville
                                        commercial</a></li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=central falls">Central
                                        Falls commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=charlestown">Charlestown
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=coventry">Coventry
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=cranston">Cranston
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=cumberland">Cumberland
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=east greenwich">East
                                        Greenwich commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=east providence">East
                                        Providence commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=exeter">Exeter
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=hopkinton">Hopkinton
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=jamestown">Jametown
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=johnston">Johnston
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=lincoln">Lincoln
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=little compton">Little
                                        Compton commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=narragansett">Narragansett
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=newport">Newport
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=north kingstown">North
                                        Kingstown commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=north providence">North
                                        Providence commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=north smithfield">North
                                        Smithfield commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=pawtucket">Pawtucket
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=portsmouth">Portsmouth
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=providence">Providence
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=Richmond">Richmond
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=scituate">Scituate
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=smithfield">Smithfield
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=south kingstown">South
                                        Kingstown commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=tiverton">Tiverton
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=warren">Warren
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=warwick">Warwick
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=west warwick">West
                                        Warwick commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=westerly">Westerly
                                        commercial
                                    </a>
                                </li>
                                <li><a
                                        href="{{ url('/search-results') }}?category=commercial_sale&city=woonsocket">Woonsocket
                                        commercial
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- Professionals -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#professionals-menu">Professionals <span
                                class="caret"></span></a>
                        <div id="professionals-menu" class="dropdown-menu-custom">
                            <ul>
                                <li>
                                    <a href="{{ url('') }}/open-houses">Rhode Island open houses</a>
                                </li>
                                <li><a href="{{ url('') }}/brokers">Rhode Island mortgage pros</a></li>
                                <li><a href="{{ url('') }}/photographers">Rhode Island photographers</a></li>
                                <li><a href="{{ url('') }}/videographers">
                                        Rhode Island videographers
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/real-estate-attorneys">
                                        Rhode Island real estate attorneys
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-inspection-companies">
                                        Rhode Island home inspectors
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement">
                                        Rhode Island home improvement pros
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/insurance-agent">
                                        Rhode Island insurance agents
                                    </a>
                                </li>

                                <li><a href="{{ url('') }}/home-improvement/alarm-companies">
                                        Rhode Island alarm companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/appliance-repair">
                                        Rhode Island appliance repair
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/carpet-install-cleaning">
                                        Rhode Island carpet companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/driveway-paving-sealing">
                                        Rhode Island driveway companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/electrical-contractors">
                                        Rhode Island electrical contractors
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/fencing-companies">
                                        Rhode Island fencing companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/garage-door-companies">
                                        Rhode Island garage door companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/general-contractors">
                                        Rhode Island general contractors
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/gutter-install-cleaning">
                                        Rhode Island gutter companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/handyman">
                                        Rhode Island handymen
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/home-theater">
                                        Rhode Island home theatre companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/hvac-specialists">
                                        Rhode Island HVAC specialists
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/landscaping-tree-service">
                                        Rhode Island landscaping companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/moving-companies">
                                        Rhode Island moving companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/painting-companies">
                                        Rhode Island painting companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/pest-control">
                                        Rhode Island pest control
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/plumbing-companies">
                                        Rhode Island plumbing companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/pool-companies">
                                        Rhode Island pool companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/roofing-companies">
                                        Rhode Island roofing companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/septic-services">
                                        Rhode Island septic services
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/siding-companies">
                                        Rhode Island siding companies
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/tile-contractors">
                                        Rhode Island tile contractors
                                    </a>
                                </li>
                                <li><a href="{{ url('') }}/home-improvement/window-contractors">
                                        Rhode Island window contractors
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <div class="footer-custom">
        <div class="container">
            <ul class="list-inline">
                <li><a href="{{ url('') }}/about-us">About</a></li>
                <li><a href="{{ url('') }}/page/terms-and-conditions">Terms & Conditions</a></li>
                <li><a href="{{ url('') }}/page/privacy-policy">Privacy Policy</a></li>
                <li><a href="{{ url('') }}/page/listing-terms-conditions">Listing Terms & Conditions</a></li>
                <li><a href="{{ url('/page/fair-housing') }}">Fair Housing</a></li>
            </ul>
            <hr />
            <a class="fair-housing-logo" href="{{ url('https://www.hud.gov/program_offices/fair_housing_equal_opp') }}" target="_blank" rel="noopener nofollow"><img src="{{ asset('assets/img/bottom-logo.png') }}" alt="Logo - Equal Housing Opportunity"></a><br>
            <a href="{{ url('') }}/page/do-not-sell-my-personal-information" class="button">Do Not Sell My
                Personal Information</a>
        </div>
    </div>
    <div class="container footer-bottom-row">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                <div class="copyright-text">
                    <p>&copy;2025. 1-800 Real Estate.com. All rights reserved.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <ul class="list-inline social-links">
                    <li><a href="#" class="icon-facebook" rel="tooltip" title=""
                            data-placement="bottom" data-original-title="Facebook" target="_blank"><i
                                class="fa fa-facebook"></i></a></li>
                    <li><a href="#" class="icon-instagram" rel="tooltip" title=""
                            data-placement="bottom" data-original-title="instagram" target="_blank"><i
                                class="fa fa-instagram"></i></a></li>
                    <li><a href="#" class="icon-twitter" rel="tooltip" title=""
                            data-placement="bottom" data-original-title="Twitter" target="_blank"><i
                                class="fa fa-twitter"></i></a></li>
                    <li><a href="#" class="icon-gplus" rel="tooltip" title="" data-placement="bottom"
                            data-original-title="Linkedin" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer><!--/footer-->
@endif

<script src="{{ asset('assets/js/vendor/jquery-1.11.2.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/select2-3.5.3/select2.min.js') }}"></script>
<!-- Instagram Embed Script -->
<script async src="https://www.instagram.com/embed.js"></script>
<script>
    if (window.instgrm && typeof instgrm.Embeds.process === 'function') {
        instgrm.Embeds.process();
    }

    if (window.tiktok && typeof window.tiktok.load === 'function') {
        window.tiktok.load();
    }
</script>

<script>
    var toastr_options = {
        closeButton: true
    };
    @if(session('success'))
        toastr.success('{{ session('success') }}', '{{ trans('app.success') }}', toastr_options);
    @endif
    @if(session('error'))
        toastr.error('{{ session('error') }}', '{{ trans('app.error') }}', toastr_options);
    @endif
</script>
@yield('page-js')
@stack('page-js')
@if(get_option('additional_js')) {!! get_option('additional_js') !!} @endif
<script>
    $(document).ready(function() {
        // Menu Toggle Icon Logic (on button click)
        $('#menu-toggle').on('click', function() {
            var icon = $('#menu-icon');
            var target = $('#navbar-collapse');

            // Bootstrap handles the collapse, so no need for slideToggle here
            // But we will change the icon based on whether the menu is open or closed
            if (target.hasClass('show')) {
                // If the menu is open (has 'show' class), set the hamburger icon
                icon.html(`
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                `);
            } else {
                // If the menu is closed, set the close (×) icon
                icon.html('&times;');
            }
        });

        // Reset icon when the menu is fully collapsed (Bootstrap's event)
        $('#navbar-collapse').on('hidden.bs.collapse', function() {
            $('#menu-icon').html(`
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            `);
        });

        // Change icon to close (×) when the menu is expanded (Bootstrap's event)
        $('#navbar-collapse').on('shown.bs.collapse', function() {
            $('#menu-icon').html('&times;');
        });

    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<!-- Optional: Custom JS for sliding behavior -->
<script>
    $(document).ready(function () {
        $('.property-slider').slick({
                infinite: true, // Enable infinite loop
                slidesToShow: 2.5, // Show 2.5 slides (left full, right half)
                slidesToScroll: 1, // Scroll one slide at a time
                autoplay: true, // Enable auto sliding
                autoplaySpeed: 3000, // Speed of auto sliding in milliseconds
                dots: false, // Hide navigation dots
                arrows: false, // Show navigation arrows
                centerMode: true, // Enable centering of the active slide
                centerPadding: '10px', // Adds some padding around the center slide for balance
                speed: 500, // Transition speed
                responsive: [
                    {
                        breakpoint: 992, // For smaller screens
                        settings: {
                            slidesToShow: 2.5,
                            centerMode: true,
                            centerPadding: '10px', // Adds some padding around the center slide
                        }
                    },
                    {
                        breakpoint: 767, // For mobile screens
                        settings: {
                            slidesToShow: 1,
                            centerMode: false,
                            centerPadding: '0', // Remove padding on mobile
                        }
                    }
                ]
            });

        $(".toggle-menu").on("click", function (e) {
            e.preventDefault();
            var target = $(this).data("target");
            var parentLi = $(this).parent(); // Get parent <li>

            // Toggle dropdown visibility
            $(target).slideToggle(function() {
                if ($(this).is(":visible")) {
                    parentLi.addClass("open"); // Add 'open' class if visible
                } else {
                    parentLi.removeClass("open"); // Remove 'open' class if hidden
                }
            });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tabContainer = document.querySelector(".tabs");
        const contentItems = document.querySelectorAll(".tab-content .content");

        let autoChangeInterval;
        let tabChangeIntervalTime = 20000; // 20 seconds in milliseconds
        let isMobileView = window.innerWidth <= 767;
        let resizeTimeout;
        let lastActiveTabIndex = 0;
        let lastSwitchTime = Date.now(); // Track last switch time

        if (!tabContainer || contentItems.length === 0) return;

        function setupTabsAndAccordions() {
            tabContainer.innerHTML = "";

            contentItems.forEach((content, index) => {
                const formattedIndex = index < 9 ? `0${index + 1}` : `${index + 1}`;

                // Create Tab Button (Desktop)
                const tab = document.createElement("button");
                tab.textContent = formattedIndex;
                tab.setAttribute("data-index", index);

                tab.addEventListener("click", function() {
                    lastActiveTabIndex = index;
                    lastSwitchTime = Date.now(); // Update last switch time
                    activateTab(index);
                });

                // ✅ Stop auto-change on tab hover
                tab.addEventListener("mouseenter", stopAutoChange);
                tab.addEventListener("mouseleave", resumeAutoChange);

                tabContainer.appendChild(tab);

                // Create Accordion Title (Mobile)
                const accordionTitle = document.createElement("div");
                accordionTitle.classList.add("accordion-title");
                accordionTitle.textContent = `Section ${formattedIndex}`;
                accordionTitle.addEventListener("click", function() {
                    toggleAccordion(content);
                });

                content.insertBefore(accordionTitle, content.firstChild);

                // ✅ Stop auto-change on content hover
                content.addEventListener("mouseenter", stopAutoChange);
                content.addEventListener("mouseleave", resumeAutoChange);
            });

            updateViewMode();
        }

        function activateTab(index) {
            if (!isMobileView) {
                lastActiveTabIndex = index;

                document.querySelectorAll(".tabs button").forEach((tab, i) => {
                    tab.classList.toggle("active", i === index);
                });

                contentItems.forEach((content, i) => {
                    content.classList.toggle("active", i === index);
                });
            }
        }

        function toggleAccordion(selectedContent) {
            if (isMobileView) {
                contentItems.forEach((content) => {
                    if (content !== selectedContent) content.classList.remove("active");
                });
                selectedContent.classList.toggle("active");
            }
        }

        function startAutoChange() {
            if (!isMobileView) {
                stopAutoChange(); // Ensure no duplicate intervals
                autoChangeInterval = setInterval(() => {
                    let elapsedTime = Date.now() - lastSwitchTime;

                    if (elapsedTime >= tabChangeIntervalTime) {
                        lastActiveTabIndex = (lastActiveTabIndex + 1) % contentItems.length;
                        lastSwitchTime = Date.now(); // Update last switch time
                        activateTab(lastActiveTabIndex);
                    }
                }, 100); // Check every 100ms without resetting interval
            }
        }

        function stopAutoChange() {
            clearInterval(autoChangeInterval);
        }

        function resumeAutoChange() {
            lastSwitchTime = Date.now(); // Resume from current state
            startAutoChange();
        }

        function updateViewMode() {
            isMobileView = window.innerWidth <= 767;

            if (isMobileView) {
                stopAutoChange();
                contentItems[0].classList.add("active");
            } else {
                activateTab(lastActiveTabIndex); // Keep last active tab
                startAutoChange(); // Continue without resetting counter
            }
        }

        function handleResize() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(updateViewMode, 200);
        }

        setupTabsAndAccordions();
        window.addEventListener("resize", handleResize);
    });

    function applyEqualHeight() {
        let $elements = $(".equal-height");

        if ($elements.length === 0) return; // Exit if no elements exist on the page

        if ($(window).width() >= 992) {
            let maxHeight = 0;

            // Reset height before recalculating (to handle shrinkage on resize)
            $elements.css("height", "auto");

            // Find the max height for the current page
            $elements.each(function() {
                maxHeight = Math.max(maxHeight, $(this).outerHeight());
            });

            // Apply the max height to all elements
            $elements.css("height", maxHeight + "px");
        } else {
            // Reset height if viewport width is below 768px
            $elements.css("height", "auto");
        }
    }

    // Run on DOM load and resize event
    $(document).ready(applyEqualHeight);
    $(window).on("resize", applyEqualHeight);
    document.addEventListener('input', function (e) {
        if (e.target.type === 'number') {
            const value = e.target.value;
            if (value < 0) {
                e.target.value = Math.abs(value);
            }
        }
    });
    document.addEventListener("wheel", function(event){
        if(document.activeElement.type === "number"){
            document.activeElement.blur();
        }
    });

    // Format number with commas while typing
    $(document).on('input', "input[data-type='number']", function() {
        const value = $(this).val().replace(/,/g, ''); // Remove existing commas
        if (!isNaN(value)) {
            $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
        } else {
            $(this).val(0);
        }
    });

    /*$(document).on('input', "input[data-type='price-number']", function () {
        const raw = $(this).val().replace(/,/g, '').trim();
        if (raw === '') {
            $(this).val(''); // Keep it empty if input is empty
            return;
        }
        if (!isNaN(raw)) {
            $(this).val(new Intl.NumberFormat('en-US').format(raw));
        }
    });*/

    $(document).on('input', "input[data-type='price-number']", function () {
        // Keep only digits from the input
        const numericOnly = $(this).val().replace(/[^\d]/g, '');

        // Format the number with commas (if not empty)
        if (numericOnly !== '') {
            $(this).val(new Intl.NumberFormat('en-US').format(numericOnly));
        } else {
            $(this).val('');
        }
    });


    $("input[data-type='number']").each(function() {
        const rawValue = $(this).val().trim().replace(/,/g, ''); // Trim and remove commas
        if (rawValue.length && !isNaN(rawValue) && rawValue !== '0') {
            $(this).val(new Intl.NumberFormat('en-US').format(rawValue)); // Add commas
        } else {
            $(this).val(''); // Clear the input if empty or zero
        }
    });

</script>

<script>
$(document).ready(function() {
    // Initialize all inputs with class "mobile"
    $('.mobile').each(function() {
        initMobileInput($(this));
    });

    // Validate form submission
    $('form').on('submit', function(e) {
        $(this).find('.mobile').each(function() {
            let phoneNum = $(this).val().replace(/\D/g, '');
            if (phoneNum.length !== 11) {
                e.preventDefault();
                $(this).closest('.form-group').find('.phone-error').remove();
                $(this).closest('.form-group').append('<p class="help-block phone-error" style="color: #a94442;">Please enter a valid phone number</p>');
                // Only focus if input is required
                if ($(this).prop('required')) {
                    $(this).focus();
                }
                return false; // stop validation
            }
        });
    });
});

function initMobileInput($input) {
    let initialVal = $input.val().replace(/\D/g, '');

    if (initialVal.length === 0) {
        $input.val('1-');
    } else {
        // Reformat existing value on load
        if (initialVal.startsWith('1')) {
            initialVal = initialVal.substring(1);
        }

        let formatted = '1-';
        if (initialVal.length > 0) {
            formatted += initialVal.slice(0, 3);
        }
        if (initialVal.length >= 4) {
            formatted += '-' + initialVal.slice(3, 6);
        }
        if (initialVal.length >= 7) {
            formatted += '-' + initialVal.slice(6, 10);
        }

        $input.val(formatted);
    }

    $input.on('input', function() {
        let input = $(this).val().replace(/\D/g, '');

        if (input.startsWith('1')) {
            input = input.substring(1);
        }

        let formatted = '1-';
        if (input.length > 0) {
            formatted += input.slice(0, 3);
        }
        if (input.length >= 4) {
            formatted += '-' + input.slice(3, 6);
        }
        if (input.length >= 7) {
            formatted += '-' + input.slice(6, 10);
        }

        $(this).val(formatted);
    });

    $input.on('keydown', function(e) {
        const cursorPos = this.selectionStart;
        if (cursorPos <= 2 && (e.key === 'Backspace' || e.key === 'Delete')) {
            e.preventDefault();
        }
    });
}

function initMobileInput($input) {
    function formatNumber(raw) {
        raw = raw.replace(/\D/g, '');

        if (raw.startsWith('1')) {
            raw = raw.substring(1);
        }

        let formatted = '1-';
        if (raw.length > 0) formatted += raw.slice(0, 3);
        if (raw.length > 3) formatted += '-' + raw.slice(3, 6);
        if (raw.length > 6) formatted += '-' + raw.slice(6, 10);

        return formatted;
    }

    // Initial formatting
    let initial = $input.val();
    $input.val(initial.length ? formatNumber(initial) : '1-');

    // Format on input
    $input.on('input', function () {
        const raw = $(this).val();
        $(this).val(formatNumber(raw));
    });

    // Prevent deleting the "1-"
    $input.on('keydown', function (e) {
        const cursor = this.selectionStart;
        const blockedKeys = ['Backspace', 'Delete'];
        if (cursor <= 2 && blockedKeys.includes(e.key)) {
            e.preventDefault();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type="radio"]').forEach(function(radio) {
        radio.addEventListener('dblclick', function(e) {
            this.checked = false;
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
  const isiPad = /iPad|Macintosh/.test(navigator.userAgent) && 'ontouchend' in document;

  if (isiPad) {
    console.log("test1");
    document.querySelectorAll('img[src$=".svg"]').forEach(img => {
      const tester = new Image();

      tester.onload = function () {
        // Check if the image is invisible (0x0) or not rendered
        if (tester.naturalWidth === 0 || tester.naturalHeight === 0) {
          console.warn('Fallback triggered (onload but empty):', img.src);
          fallback();
        }
      };

      tester.onerror = function () {
        console.warn('Fallback triggered (onerror):', img.src);
        fallback();
      };

      tester.src = img.src;

      function fallback() {
        const fallbackSrc = img.getAttribute('data-fallback') || img.src.replace('.svg', '.png');
        console.log('Replacing with fallback:', fallbackSrc);
        img.src = fallbackSrc;
      }
    });
  }
});

</script>
</body>
</html>
