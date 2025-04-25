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
                        <h1>Connecticut <span class="blue-text">lead paint and fire code laws</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-lead-and-fire-law') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-lead-and-fire-law') }}">Massachusetts</a>
                                <a class="active" href="{{ url('/co-lead-and-fire-law') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/co-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://portal.ct.gov/dph/environmental-health/lead-poisoning-prevention-and-control/statutes-and-regulations" target="_blank" rel="nofollow">CT Lead paint regulations</a>
                            <a class="btn btn-blue" href="https://ctlawhelp.org/en/lead-poisoning" target="_blank" rel="nofollow">Ct Lead Poisoning</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://portal.ct.gov/das/services-for-agencies-and-municipalities/safety-codes-and-inspections/fire-safety-prevention?language=en_US" target="_blank" rel="nofollow">Ct Fire Prevention</a>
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
