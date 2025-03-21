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
                <div class="row">
                    <div class="col-md-5 col-sm-12 col-xs-12 left">
                        <h1>Landlord/<br>Tenant <span class="blue-text">Information</span></h1>
                        <p>Whether you are a landlord or a tenant we have loads of information for you!</p>
                    </div>
                    <div class="col-md-7 col-sm-12 col-xs-12 right">
                        <img src="{{ asset('assets/img/landlord-tenant-information-banner.jpg') }}" alt="" class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="sell-buy-prop-section4 landlord-tenant-information-section2">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <a href="{{ url('') }}/landlord-information">
                        <img src="{{ asset('assets/img/landlord-tenant-information1.png') }}" alt="Image" class="w-100" >
                        <h3>Landlord Specific Information</h3>
                        <p>Know more</p>
                        </a>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <a href="{{ url('') }}/tenant-information">
                        <img src="{{ asset('assets/img/landlord-tenant-information2.png') }}" alt="Image" class="w-100" >
                        <h3>Tenant Specific Information</h3>
                        <p>Know more</p>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection
