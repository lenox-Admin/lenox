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
                        <h1>Rhode Island <span class="blue-text">screening tools for landlords</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="active" href="{{ url('/ri-screening-tools') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-screening-tools') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-screening-tools') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ri-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://publicportal.courts.ri.gov/PublicPortal/Home/Dashboard/29" target="_blank" rel="nofollow">Judiciary Public Portal</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-blue" href="https://paroleboard.ri.gov/sexual-offender-community-notification" target="_blank" rel="nofollow">Parole Board and Sex Offender Community</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue-outline" href="https://www.nsopw.gov/?AspxAutoDetectCookieSupport=1" target="_blank" rel="nofollow">National Sex Offender Search</a>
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
