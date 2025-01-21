@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection 

@section('main')
    <main class="innerpage sell_buy-property-inner">
        @include('components.sell_buy-property.sell-top-banner')
        @include('components.sell_buy-property.sell-prop-section2')
        @include('components.sell_buy-property.sell-prop-section3')
        @include('components.sell_buy-property.sell-prop-section4')
        @include('components.sell_buy-property.sell-prop-section5')
        @include('components.sell_buy-property.sell-prop-bottom')
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection
