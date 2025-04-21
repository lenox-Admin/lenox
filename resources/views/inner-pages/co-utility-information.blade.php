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
                        <h1>Rhode Island utility company <span class="blue-text">information for tenants moving</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-utility-information') }}">Rhode Island</a>
                                <a class="" href="{{ url('/ma-utility-information') }}">Massachusetts</a>
                                <a class="active" href="{{ url('/co-utility-information') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/co-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.eversource.com/content/residential" target="_blank" rel="nofollow">Electric</a>
                            <a class="btn btn-blue" href="https://www.cngcorp.com/" target="_blank" rel="nofollow">Gas</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.att.com/local/connecticut" target="_blank" rel="nofollow">Phone</a>
                            <a class="btn btn-blue" href="https://www.xfinity.com/overview" target="_blank" rel="nofollow">Internet</a>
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
