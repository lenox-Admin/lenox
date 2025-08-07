<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title>@yield('title') | 1-800RealEstate.com</title>
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-theme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/font-awesome-4.7.0/css/font-awesome.min.css') }}">

    <link href="{{ asset('assets/select2-3.5.3/select2.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/select2-3.5.3/select2-bootstrap.css') }}" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">

    @yield('page-css')

    @if (get_option('additional_css'))
    <style type="text/css">
    {{ get_option('additional_css') }}
    </style>
    @endif

    <script src="{{ asset('assets/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js') }}"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/landing-custom.css?version=1.0.3') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/new-dashboard.css?version=1.0.3') }}" />
</head>

<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" id="menu-toggle" data-toggle="collapse"
                    data-target="#navbar-collapse">
                    <span id="menu-icon">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </span>
                </button>
                <div class="logo-brand navbar-brand">
                    <a href="{{ route('home') }}">
                        <img class="logo-40" src="{{ asset('assets/img/logo-lenox2x.png') }}" alt="Real Estate .com" />
                    </a>
                </div>
            </div>
            @if (request()->routeIs('search.results'))
                <div class="search-box">
                    @php
                        function safeRequestValueHeader($param) {
                            $value = @request()->$param;
                            return is_array($value) ? (count($value) > 0 ? $value[0] : '') : ($value ?? '');
                        }
                    @endphp
                    <input type="text" class="search-input" id="searchTerms" value="{{ safeRequestValueHeader('searchTerms') }}" placeholder="Address, City or Zip">
                    <a href="#" class="search-icon" onclick="applyAndSubmitFilter(1);">
                        <svg viewBox="0 0 24 24">
                            <path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.73.73l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/>
                        </svg>
                    </a>
                </div>
            @endif
            <div id="navbar-collapse" class="navbar-collapse collapse">
                <ul class="nav navbar-nav">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Residential</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>List yourself or Your property</h4>
                                    <p>It is free to post properties for sale or for rent on 1-800RealEstate.com. You
                                        can also post personal pages about your business. We want to help you promote
                                        your listings.</p>
                                    <a class="blue-button" href="{{ route('new-dashboard.property.list') }}">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a
                                                href="{{ url('') }}/search-results?category=residential_sale&q=">
                                                <img src="{{ asset('assets/img/icon-res-for-rent.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Properties for Sale</h5>
                                                    <p>Search through all types of residential real estate for sale</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a
                                                href="{{ url('') }}/search-results?category=residential_rental&q=">
                                                <img src="{{ asset('assets/img/icon-res-for-sale.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Properties for Rent</h5>
                                                    <p>Search through all types of residential property for rent</p>
                                                </div>
                                            </a>
                                        </div>
                                        
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/open-houses">
                                                <img src="{{ asset('assets/img/open_house2.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Open Houses</h5>
                                                    <p>Search for open houses in your area</p>
                                                </div>
                                            </a>
                                        </div>

                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="{{ asset('assets/img/icon-comm-industry-professionals.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals you will need</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-buyer-information">
                                                <img src="{{ asset('assets/img/icon-buyer-education.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Buyer Education</h5>
                                                    <p>Educate yourself about the process of buying residential real
                                                        estate</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-sale-information">
                                                <img src="{{ asset('assets/img/icon-seller-education.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Seller Education</h5>
                                                    <p>Educate yourself about what it takes to sell residential property
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Commercial</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>List yourself or Your property</h4>
                                    <p>It is free to post properties for sale or for rent on 1-800RealEstate.com. You
                                        can also post personal pages about your business. We want to help you promote
                                        your listings.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a
                                                href="{{ url('') }}/search-results?category=commercial_sale&q=">
                                                <img src="{{ asset('assets/img/icon-res-for-rent.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Properties for Sale</h5>
                                                    <p>Search through all types of commercial real estate for sale</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a
                                                href="{{ url('') }}/search-results?category=commercial_rental&q=">
                                                <img src="{{ asset('assets/img/icon-res-for-sale.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Properties for Rent</h5>
                                                    <p>Search through all types of commercial property for rent</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="{{ asset('assets/img/icon-agent-finder.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading Real Estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="{{ asset('assets/img/icon-comm-industry-professionals.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals you will need</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-buyer-information">
                                                <img src="{{ asset('assets/img/icon-buyer-education.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Buyer Education</h5>
                                                    <p>Educate yourself about the process of buying commercial real
                                                        estate
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-sale-information">
                                                <img src="{{ asset('assets/img/icon-seller-education.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Seller Education</h5>
                                                    <p>Educate yourself about what it takes to sell commercial property
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Seller</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>Do you have a plan?</h4>
                                    <p>A goal without a plan is just a wish. If you fail to plan you are planning to
                                        fail.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/login">
                                                <img src="{{ asset('assets/img/icon-list-a-property.png') }}" alt="Icon">
                                                <div>
                                                    <h5>List your Property</h5>
                                                    <p>It is free to post properties for sale or for rent on
                                                        1-800RealEstate.com.</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-sale-information">
                                                <img src="{{ asset('assets/img/icon-seller-education.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Seller Education</h5>
                                                    <p>Educate yourself about what it takes to sell commercial property
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="{{ asset('assets/img/icon-agent-finder.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading real estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="{{ asset('assets/img/icon-comm-industry-professionals.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals you will need</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-selling-tips">
                                                <img src="{{ asset('assets/img/icon-home-selling-tips.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Home Selling Tips</h5>
                                                    <p>Industry professionals have laid out the steps needed to sell
                                                        your property</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/what-is-my-home-worth">
                                                <img src="{{ asset('assets/img/icon-whats-my-property-worth.png') }}" alt="Icon">
                                                <div>
                                                    <h5>What’s my home worth?</h5>
                                                    <p>The most vital part of the sales process is knowing how to price
                                                        your property</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Buyer</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>Do Your Homework</h4>
                                    <p>Researching every step of the process will not assure you definite rewards, but
                                        it assures lesser risk.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-buyer-information">
                                                <img src="{{ asset('assets/img/icon-buyer-education.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Buyer Education</h5>
                                                    <p>Educate yourself about the buying process and put a plan together
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="{{ asset('assets/img/icon-agent-finder.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading real estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="{{ asset('assets/img/icon-comm-industry-professionals.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals who will help you along
                                                        the way</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/open-houses">
                                                <img src="{{ asset('assets/img/icon-open-house.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Open Houses</h5>
                                                    <p>Search for open houses in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('buyer-information') }}">
                                                <img src="{{ asset('assets/img/icon-how-to-buy.png') }}" alt="Icon">
                                                <div>
                                                    <h5>How to buy a home</h5>
                                                    <p>Follow these steps and put a plan together for success</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('/search-results?category=for_sale&q=') }}">
                                                <img src="{{ asset('assets/img/icon-search-properties.png') }}" alt="Icon">
                                                <div>
                                                    <h5>Search Properties</h5>
                                                    <p>Search through properties and connect with the person advertising
                                                        directly</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li><a href="{{ url('') }}/realestateagent">Agents</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Landlord/Tenant</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>Landlord and Tenant Information</h4>
                                    <p>Educate yourself about the process. “If you are not willing to learn, no one can help you. If you are determined to learn, no one can stop you.”—Zig Ziglar</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/landlord-information">
                                                <img src="{{ asset('assets/img/icon-landlord-resources.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Landlord Resources</h5>
                                                    <p>How to advertise, price and manage your apartments</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/login">
                                                <img src="{{ asset('assets/img/icon-list-a-property.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>List your Property</h5>
                                                    <p>It is free to post residential or commercial properties for rent
                                                        on 1-800RealEstate.com.</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('home-improvement') }}">
                                                <img src="{{ asset('assets/img/icon-find-contractors.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Find Contractors</h5>
                                                    <p>If you need work done on your property this is the place to find
                                                        help
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/tenant-information">
                                                <img src="{{ asset('assets/img/icon-tenant-resources.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Tenant Resources</h5>
                                                    <p>Information to help you secure a great place to live</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('/search-results?category=for_sale&q=') }}">
                                                <img src="{{ asset('assets/img/icon-search-properties.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Search Properties</h5>
                                                    <p>Search through all types of listings and find what you are
                                                        looking for</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ route('login') }}">
                                                <img src="{{ asset('assets/img/icon-save-and-share-properties.png') }}"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Save and Share Properties</h5>
                                                    <p>Set up an account so you can have a dashboard to help you
                                                        organize.
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                </ul>
                @if (Auth::check())
                <ul class="nav navbar-nav navbar-right logged-in">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" class="w-auto" data-toggle="dropdown">
                            <span class="profile-icon">
                                <img src="{{ Auth::user()->getWelcomeImg() }}" alt="Icon Profile" id="icon-profile">
                            </span><i class="fa fa-angle-down" aria-hidden="true"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="{{ route('new-dashboard') }}"><span class="menu-icon"><img src="{{ asset('assets/img/icon-home.svg') }}" alt="Icon Dahboard" /></span>Dashboard</a>
                            </li> 
                            <li><a class="text-red" href="{{ route('dashboard.logout') }}">
                                    <span class="menu-icon"><img src="{{ asset('assets/img/icon-log-out-red.svg') }}" alt="Icon Logout" /></span>Logout
                                </a></li>
                        </ul>
                    </li>
                </ul>
                @else
                <ul class="nav navbar-nav navbar-right">
                    @if (Auth::check())
                    <li><a href="{{ route('dashboard.logout') }}">
                            <p class="nav-header">Logout</p>
                        </a>
                    </li>
                    @else
                    <li>
                        <a href="{{ route('login') }}">Login</a>
                    </li>
                    <li><a href="{{ url('') }}/user/create">
                            <p class="nav-header">Sign Up</p>
                        </a></li>
                    @endif
                </ul>
                @endif
            </div>
        </div>
    </nav>