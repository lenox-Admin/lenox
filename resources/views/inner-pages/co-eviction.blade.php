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
                        <h1>Connecticut <span class="blue-text">Eviction Information and Eviction Forms</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-eviction') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-eviction') }}">Massachusetts</a>
                                <a class="active" href="{{ url('/co-eviction') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/co-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.jud.ct.gov/jud2.htm" target="_blank" rel="nofollow">Judiciary Portal</a>
                            <a class="btn btn-blue" href="https://sheriffalerts.com/cap_office_disclaimer.php?office=54567" target="_blank" rel="nofollow">Sex offender Registry</a>
                        </div>
                        
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.nsopw.gov/?AspxAutoDetectCookieSupport=1" target="_blank" rel="nofollow">National Sex offender Registry</a>
                            <a class="btn btn-blue" href="https://www.jud.ct.gov/Publications/hm014.pdf" target="_blank" rel="nofollow">Eviction Process</a>
                        </div>
                            
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.jud.ct.gov/webforms/default.aspx?load_catg=Housing" target="_blank" rel="nofollow">Eviction forms</a>

                            <a class="btn btn-blue" href="https://insideinvestigator.org/evicted-what-cts-changing-evictions-laws-mean-for-renters-and-landlords/" target="_blank" rel="nofollow">Changing Laws</a>
                        </div>

                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://ctlawhelp.org/en/evictions-process-laws-connecticut" target="_blank" rel="nofollow">Understand the process</a>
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
