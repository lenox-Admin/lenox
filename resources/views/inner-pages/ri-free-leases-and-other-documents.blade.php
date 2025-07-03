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
                        <h1 style="font-size: 60px; line-height: 70px;">Free leases, applications and forms <span
                                style="font-size: 60px; line-height: 70px;" class="blue-text">for apartment rentals which
                                you can download</span></h1>
                        {{-- <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="active" href="{{ url('/ri-free-leases-and-other-documents') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-free-leases-and-other-documents') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-free-leases-and-other-documents') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ri-background.jpg') }}" alt="ri-image">
                        </div> --}}
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="{{ url('') }}/assets/documents/free-rental-lease.pdf"
                                target="_blank" rel="nofollow">Free Rental Lease </a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-blue" href="{{ url('') }}/assets/documents/free-rental-application.pdf"
                                target="_blank" rel="nofollow">Free Rental Application </a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue-outline"
                                href="{{ url('') }}/assets/documents/free-move-in.pdf" target="_blank"
                                rel="nofollow">Free Move In Inspection Report</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="{{ url('') }}/assets/documents/free-pet-addendum.pdf"
                                target="_blank" rel="nofollow">Free Pet Addendum </a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-blue" href="{{ url('') }}/assets/documents/free-lead-disclosure.pdf"
                                target="_blank" rel="nofollow">Free Lead Disclosure</a>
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
