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
                        <h1>Rhode Island <span class="blue-text">Eviction Information and Eviction Forms</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="active" href="{{ url('/ri-eviction') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-eviction') }}">Massachusetts</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ri-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue"
                                href="https://www.courts.ri.gov/Pages/forms.aspx#Default=%7B%22k%22%3A%22%22%2C%22r%22%3A%5B%7B%22n%22%3A%22RIJFormType%22%2C%22t%22%3A%5B%22%5C%22%C7%82%C7%824576696374696f6e%5C%22%22%5D%2C%22o%22%3A%22OR%22%2C%22k%22%3Afalse%2C%22m%22%3A%7B%22%5C%22%C7%82%C7%824576696374696f6e%5C%22%22%3A%22Eviction%22%7D%7D%5D%2C%22l%22%3A1033%7D"
                                target="_blank" rel="nofollow">RI Eviction Forms</a>
                            <a class="btn btn-blue"
                                href="http://webserver.rilin.state.ri.us/Statutes/title34/34-18.1/index.htm" target="_blank"
                                rel="nofollow">Commercial Leasing in RI</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue"
                                href="https://evictionnotice.com/wp-content/uploads/Rhode-Island-20-Day-Notice-to-Comply-or-Quit.pdf"
                                target="_blank" rel="nofollow">5 Day Demand Notice for Non-Payment of Rent</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue"
                                href="https://www.courts.ri.gov/Forms/Complaint%20for%20Eviction%20for%20Non-payment%20of%20Rent.pdf"
                                target="_blank" rel="nofollow">Complaint for Eviction for Non-Payment of Rent</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue"
                                href="https://www.courts.ri.gov/Forms/Eviction%20-%20Notice%20of%20Termination%20of%20Tenancy.pdf"
                                target="_blank" rel="nofollow">30 Day to Vacate form</a>
                            <a class="btn btn-blue"
                                href="https://www.courts.ri.gov/publicresources/forms/district%20court%20forms/forms/allitems.aspx"
                                target="_blank" rel="nofollow">Court forms</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue"
                                href="https://www.courts.ri.gov/Courts/districtcourt/Pages/Landlord%20Tenant.aspx"
                                target="_blank" rel="nofollow">Helpful definitions in landlord/tenant matters </a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue"
                                href="http://www.helprilaw.org/sites/helprilaw.org/files/Evictions%20for%20Reasons%20Other%20Than%20Non-Payment%20of%20Rent%20Handbook.pdf"
                                target="_blank" rel="nofollow">Eviction Procedures for Reasons Other Thank Non-Payment of
                                Rent</a>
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
