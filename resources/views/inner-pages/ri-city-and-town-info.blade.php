@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection 

@section('main')
    <main class="innerpage innerpage-content">
        <div class="innerpages-top-banner">
            <div class="container">
            <div class="flex-container equal-width gap-100 rhode-island-main">
                    <div class="left">
                        <h1>Rhode Island <span class="blue-text">City and Town Information</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="active" href="{{ url('/ri-city-and-town-info') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-city-and-town-info') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-city-and-town-info') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ri-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/barrington/" target="_blank" rel="nofollow">Barrington </a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/bristol/" target="_blank" rel="nofollow">Bristol</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/burrillville/" target="_blank" rel="nofollow">Burrillville</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/central_falls/" target="_blank" rel="nofollow">Central Falls </a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/charlestown/" target="_blank" rel="nofollow">Charlestown</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/coventry/" target="_blank" rel="nofollow">Coventry</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/cranston/" target="_blank" rel="nofollow">Cranston </a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/cumberland/" target="_blank" rel="nofollow">Cumberland</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/east_greenwich/" target="_blank" rel="nofollow">East Greenwich</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/east_providence/" target="_blank" rel="nofollow">East Providence </a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/exeter/" target="_blank" rel="nofollow">Exeter</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/foster/" target="_blank" rel="nofollow">Foster</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/glocester/" target="_blank" rel="nofollow">Glocester</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/hopkinton/" target="_blank" rel="nofollow">Hopkinton</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/jamestown/" target="_blank" rel="nofollow">Jamestown</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/johnston/" target="_blank" rel="nofollow">Johnston</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/little_compton/" target="_blank" rel="nofollow">Little Compton</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/middletown/" target="_blank" rel="nofollow">Middletown</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/narragansett/" target="_blank" rel="nofollow">Narragansett</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/new_shoreham/" target="_blank" rel="nofollow">New Shoreham</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/newport/" target="_blank" rel="nofollow">Newport</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/north_kingstown/" target="_blank" rel="nofollow">North Kingstown</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/north_providence/" target="_blank" rel="nofollow">North Providence</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/north_smithfield/" target="_blank" rel="nofollow">North Smithfield</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/pawtucket/" target="_blank" rel="nofollow">Pawtucket</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/portsmouth/" target="_blank" rel="nofollow">Portsmouth</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/providence/" target="_blank" rel="nofollow">Providence</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/richmond" target="_blank" rel="nofollow">Richmond</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/scituate/" target="_blank" rel="nofollow">Scituate</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/smithfield/" target="_blank" rel="nofollow">Smithfield</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/south_kingstown/" target="_blank" rel="nofollow">South Kingstown</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/tiverton/" target="_blank" rel="nofollow">Tiverton</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/warren/" target="_blank" rel="nofollow">Warren</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/warwick/" target="_blank" rel="nofollow">Warwick</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/west_greenwich/" target="_blank" rel="nofollow">West Greenwich</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.ri.gov/towns/view/west_warwick/" target="_blank" rel="nofollow">West Warwick</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.ri.gov/towns/view/westerly/" target="_blank" rel="nofollow">Westerly</a>
                            <a class="btn btn-blue" href="http://www.ri.gov/towns/view/woonsocket/" target="_blank" rel="nofollow">Woonsocket</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection
