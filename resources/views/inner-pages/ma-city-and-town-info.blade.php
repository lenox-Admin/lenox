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
                                <a class="active" href="{{ url('/ma-city-and-town-info') }}">Massachusetts</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ma-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.cityofattleboro.us/%C2%A0" target="_blank" rel="nofollow">Attleboro</a>
                            <a class="btn btn-blue" href="http://www.brockton.ma.us/%C2%A0" target="_blank" rel="nofollow">Brockton</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.town.dartmouth.ma.us/%C2%A0" target="_blank" rel="nofollow">Dartmouth</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://fairhaven-ma.gov/pages/fairhavenma_webdocs/about%C2%A0" target="_blank" rel="nofollow">Fairhaven</a>
                            <a class="btn btn-blue" href="http://www.fallriverma.org/" target="_blank" rel="nofollow">Fall River</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.middleboroughma.gov/" target="_blank" rel="nofollow">Middleborough</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.newbedford-ma.gov/%C2%A0" target="_blank" rel="nofollow">New Bedford</a>
                            <a class="btn btn-blue" href="http://www.nattleboro.com/%C2%A0" target="_blank" rel="nofollow">North Attleboro</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.townofsomerset.org/%C2%A0" target="_blank" rel="nofollow">Somerset</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.taunton-ma.gov/%C2%A0" target="_blank" rel="nofollow">Taunton</a>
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
