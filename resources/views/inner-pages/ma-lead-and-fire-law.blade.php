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
                        <h1>Massachusetts <span class="blue-text">lead paint and fire code laws</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-lead-and-fire-law') }}">Rhode Island</a>
                                <a class="active" href="{{ url('/ma-lead-and-fire-law') }}">Massachusetts</a>
                                <a href="{{ url('/co-lead-and-fire-law') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ma-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://portal.ct.gov/das/services-for-agencies-and-municipalities/safety-codes-and-inspections/fire-safety-prevention?language=en_US" target="_blank" rel="nofollow">Fire Safety Code</a>
                            <a class="btn btn-blue" href="https://search.mass.gov/all?q=lead%20paint" target="_blank" rel="nofollow">Lead Paint Laws</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://malegislature.gov/Laws/GeneralLaws/PartI/TitleXX/Chapter148" target="_blank" rel="nofollow">General Laws</a>
                            <a class="btn btn-blue" href="https://malegislature.gov/Laws/GeneralLaws/PartI/TitleXX/Chapter148/Section26F1~2" target="_blank" rel="nofollow">Carbon Monoxide Laws</a>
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
