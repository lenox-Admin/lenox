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
                        <h1>Rhode Island <span class="blue-text">Landlord and Tenant laws</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-links-to-local-laws') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-links-to-local-laws') }}">Massachusetts</a>
                                <a class="active" href="{{ url('/co-links-to-local-laws') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/co-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.jud.ct.gov/Publications/hm031.pdf" target="_blank" rel="nofollow">Landlord tenant handbook</a>
                            <a class="btn btn-blue" href="https://ctfairhousing.org/" target="_blank" rel="nofollow">Fair housing</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://ctlawhelp.org/en/tenants-renters-rights-laws" target="_blank" rel="nofollow">Tenant rights</a>
                            <a class="btn btn-blue" href="https://portal.ct.gov/dob/rental-security-deposits/rental-security-deposits/rental-security-deposits" target="_blank" rel="nofollow">Security Deposits</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://ctpoa.com/landlord-responsibilities-in-connecticut/" target="_blank" rel="nofollow">Landlord Responsibilities</a>
                            <a class="btn btn-blue" href="https://portal.ct.gov/doh/doh/programs/section-8-housing-choice-voucher-program" target="_blank" rel="nofollow">Section 8</a>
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
