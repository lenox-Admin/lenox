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
                        <h1>Massachusetts <span class="blue-text">City and Town Information</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-city-and-town-info') }}">Rhode Island</a>
                                <a href="{{ url('/ma-city-and-town-info') }}">Massachusetts</a>
                                <a class="active" href="{{ url('/co-city-and-town-info') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/co-background.jpg') }}" alt="co-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.brooklynct.org/" target="_blank" rel="nofollow">Brooklyn</a>
                            <a class="btn btn-blue" href="https://www.canterburyct.org/" target="_blank" rel="nofollow">Canterbury</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.griswoldct.org/" target="_blank" rel="nofollow">Griswold</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.groton-ct.gov/" target="_blank" rel="nofollow">Groton</a>
                            <a class="btn btn-blue" href="https://www.killinglyct.gov/" target="_blank" rel="nofollow">Killingly</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.ledyardct.org/" target="_blank" rel="nofollow">Ledyard</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://thisismystic.com/" target="_blank" rel="nofollow">Mystic</a>
                            <a class="btn btn-blue" href="https://www.northstoningtonct.gov/" target="_blank" rel="nofollow">North Stonington</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.plainfieldct.org/" target="_blank" rel="nofollow">Plainfield</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.pomfretct.gov/" target="_blank" rel="nofollow">Pomfret</a>
                            <a class="btn btn-blue" href="https://www.preston-ct.org/" target="_blank" rel="nofollow">Preston</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.sterlingct.us/" target="_blank" rel="nofollow">Sterling</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.stonington-ct.gov/" target="_blank" rel="nofollow">Stonington</a>
                            <a class="btn btn-blue" href="https://www.thompsonct.org/" target="_blank" rel="nofollow">Thompson</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.voluntown.govoffice3.com/" target="_blank" rel="nofollow">Voluntown</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.woodstockct.gov/" target="_blank" rel="nofollow">Woodstock</a>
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
