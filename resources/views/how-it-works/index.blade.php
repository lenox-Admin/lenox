@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/cubeportfolio/css/cubeportfolio.min.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    @endsection @section('main')
    <main class="innerpage">
        @include('components.how-it-works.top-banner')

        @include('components.how-it-works.multiple-properties-section')

        @include('components.how-it-works.collection-of-ads-section')

        @include('components.how-it-works.attractive-information-section')

        @include('components.how-it-works.connect-directly-section')

        @include('components.how-it-works.professionals-available-section')

        @include('components.how-it-works.footer-banner')

    </main>
    @endsection @section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

    <!-- load cubeportfolio -->
    <script type="text/javascript" src="{{ asset('assets/cubeportfolio/js/jquery.cubeportfolio.min.js') }}"></script>

    <script>
        if ($('#back-to-top').length) {
            var scrollTrigger = 100, // px
                backToTop = function() {
                    var scrollTop = $(window).scrollTop();
                    if (scrollTop > scrollTrigger) {
                        $('#back-to-top').addClass('show');
                    } else {
                        $('#back-to-top').removeClass('show');
                    }
                };
            backToTop();
            $(window).on('scroll', function() {
                backToTop();
            });
            $('#back-to-top').on('click', function(e) {
                e.preventDefault();
                $('html,body').animate({
                    scrollTop: 0
                }, 700);
            });
        }
    </script>
@endsection
