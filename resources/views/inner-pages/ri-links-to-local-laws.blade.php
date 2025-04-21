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
                                <a class="active" href="{{ url('/ri-links-to-local-laws') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-links-to-local-laws') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-links-to-local-laws') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ri-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.courts.ri.gov/Courts/districtcourt/PDF/Handbook.pdf" target="_blank" rel="nofollow">Landlord Tenant Handbook</a>
                            <a class="btn btn-blue" href="http://www.rils.org/documents/tenant_rights.pdf" target="_blank" rel="nofollow">Tenant Rights</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.hud.gov/states/rhode_island" target="_blank" rel="nofollow">Rhode Island HUD</a>
                            <a class="btn btn-blue" href="https://www.naahq.org/" target="_blank" rel="nofollow">National Apartment Association</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.providenceapartmentassociation.com/" target="_blank" rel="nofollow">Providence Apartment Association</a>
                            <a class="btn btn-blue" href="https://www.propublica.org/article/what-you-need-to-know-about-how-section-8-really-works" target="_blank" rel="nofollow">Section 8 Information</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.justice.gov/crt/fair-housing-act-2" target="_blank" rel="nofollow">Federal Fair Housing Act</a>
                            <a class="btn btn-blue" href="https://en.wikipedia.org/wiki/Civil_Rights_Act_of_1968" target="_blank" rel="nofollow">Civil Rights Act</a>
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
