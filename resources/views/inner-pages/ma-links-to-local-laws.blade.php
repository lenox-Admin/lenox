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
                        <h1>Massachusetts <span class="blue-text">Landlord and Tenant laws</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-links-to-local-laws') }}">Rhode Island</a>
                                <a class="active" href="{{ url('/ma-links-to-local-laws') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-links-to-local-laws') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ma-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.mass.gov/guides/the-attorney-generals-guide-to-landlord-and-tenant-rights" target="_blank" rel="nofollow">Landlord Tenant Guide</a>
                            <a class="btn btn-blue" href="https://www.massfairhousing.org/" target="_blank" rel="nofollow">Fair Housing</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.mass.gov/doc/consumer-guide-to-tenants-rights-and-responsibilities/download" target="_blank" rel="nofollow">Security Deposit Law</a>
                            <a class="btn btn-blue" href="https://www.naahq.org/" target="_blank" rel="nofollow">Tenant Rights</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.mass.gov/guides/landlord-responsibilities" target="_blank" rel="nofollow">Landlord Rights</a>
                            <a class="btn btn-blue" href="https://www.northeastern.edu/offcampus/pdf/Good_Neighbor_Handbook_Mar_2013_Revised_tcm3-36631.pdf" target="_blank" rel="nofollow">Boston Rental Guide</a>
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
