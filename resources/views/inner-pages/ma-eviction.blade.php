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
                        <h1>Massachusetts <span class="blue-text">Eviction Information and Eviction Forms</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-eviction') }}">Rhode Island</a>
                                <a class="active" href="{{ url('/ma-eviction') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-eviction') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ma-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.mass.gov/courts/selfhelp/housing/eviction.html" target="_blank" rel="nofollow">Eviction Process</a>
                            <a class="btn btn-blue" href="http://www.mass.gov/courts/forms/" target="_blank" rel="nofollow">Massachusetts Court System</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.mass.gov/eviction-for-landlords?_gl=1*l9w8vg*_ga*MTY3NjA1NDUyNi4xNzIzMDQxMDky*_ga_MCLPEGW7WM*MTcyMzQ4MjUxMC4xLjEuMTcyMzQ4MzgzMi4wLjAuMA" target="_blank" rel="nofollow">More Information on Evictions</a>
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
