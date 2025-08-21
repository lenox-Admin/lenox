@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

@section('main')
    <main class="innerpage innerpage-content">
        <div class="landing-banner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h1 class="top">Find the best <span class="blue-text">open houses</span></h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <h2>What city are you looking in?</h2>
                        <form class="form-inline" action="{{ url('/open-house') }}" method="get">
                            <input type="hidden" name="street_number" id="street_number">
                            <input type="hidden" name="street_name" id="street_name">
                            <input type="hidden" name="street_type" id="street_type">
                            <input type="hidden" name="city" id="city">
                            <input type="hidden" name="state" id="state">
                            <input type="hidden" name="zipcode" id="zipcode">
                            <div class="form-group">
                                <input type="text" id="searchTerms" class="form-control ui-autocomplete-input" name="q"
                                    value="" placeholder="Address, City or Zip" autocomplete="off">
                                <input class="search-icon" type="image" src="{{ asset('assets/img/search.svg') }}" alt="Search Icon">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-8 col-sm-12 col-xs-12">
                        <div><img class="w-100" src="{{ asset('assets/img/open-houses-banner.jpg') }}"
                                alt="Real estate agent banner"></div>
                    </div>
                </div>
            </div>
        </div>

        <section class="landlord-information2">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2 class="text-center">Log into your account to post an open house for free.</h2>
                        <a class="btn btn-secondary text-center " href="{{ url('') }}/login">Post an open house</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="p-y-150 open-house-section3">
            <div class="container">
                <div class="row">
                    {{-- <div class="col-md-12">
                        <h2 class="text-center p-b-60">Rhode island open house</h2>
                    </div> --}}
                </div>
                <div class="row no-result-found">
                    <div class="col-md-12 col-sm-12">
                        <p class="text-center"><b>No open houses found.</b></p>
                        <p class="text-center">We couldn’t find any open houses. Please check back soon!</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection

@section('page-js')
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initAutocomplete"></script>
    <script src="{{ asset('assets/js/gmap-autofill-address.js') }}"></script>
@endsection