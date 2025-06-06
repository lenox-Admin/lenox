@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    @endsection @section('main')
    <main>
        @include('components.landing.landing-banner')

        @include('components.landing.landing-section2')

        @include('components.landing.landing-section3')

        @include('components.landing.landing-section4')

        @include('components.landing.landing-section5')

        @include('components.landing.landing-section6')

        @include('components.landing.sign-up-form')
    </main>
    @endsection 
    @section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/gmap-autofill-address.js') }}"></script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initAutocomplete"></script>
@endsection
