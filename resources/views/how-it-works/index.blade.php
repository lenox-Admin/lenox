@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/cubeportfolio/css/cubeportfolio.min.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    @endsection @section('main')
    <main>
        @include('components.landing-banner')

        @include('components.landing-section2')

        @include('components.landing-section3')

        @include('components.landing-section4')

        @include('components.landing-section5')

        @include('components.landing-section6')

        @include('components.sign-up-form')
    </main>
    @endsection @section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script>
        $("#searchTerms").autocomplete({
            source: ["providence",
                "cranston",
                "central falls",
                "newport",
                "barrington",
                "bristol",
                "burrillville",
                "charlestown",
                "coventry",
                "cumberland",
                "east greenwich",
                "east providence",
                "attleboro",
                "exeter",
                "hopkinton",
                "jamestown",
                "johnston",
                "lincoln",
                "little compton",
                "narragansett",
                "north kingstown",
                "pawtucket",
                "north providence",
                "north smithfield",
                "portsmouth",
                "Richmond",
                "scituate",
                "smithfield",
                "south kingstown",
                "tiverton",
                "warren",
                "warwick",
                "west warwick",
                "westerly",
                "woonsocket",
                "taunton",
                "abington",
                "webster",
                "whitinsville",
                "grafton",
                "fall river",
                "swansea",
                "westport",
                "dartmouth",
                "new bedford",
                "freetown",
                "seekonk",
                "Rehoboth",
                "Raynham",
                "lakeville",
                "middleborough",
                "norton",
                "plainville",
                "wrentham",
                "foxboro",
                "bridgewater",
                "east bridgewater",
                "west bridgewater",
                "brockton",
                "whitman",
                "easton",
                "hanson",
                "halifax",
                "oxford",
                "southbridge",
                "millbury",
                "medfield",
                "medway",
                "millis",
                "walpole",
                "canton",
                "stoughton",
                "Randolph",
                "holbrook",
                "avon",
                "Rockland",
                "hanover",
                "plympton",
                "plymouth",
                "carver",
                "Rochester",
                "fairhaven",
                "marion",
                "mattapoisett",
                "norwood",
                "bellingham",
                "milford",
                "hopedale",
                "mendon",
                "uxbridge",
                "upton",
                "hopkinton",
                "holliston",
                "dover",
                "north attleboro",
                "millville",
                "blackstone",
                "wakefield",
                "quincy",
                "braintree",
                "boston",
                "mansfield",
                "cambridge",
                "south boston",
                "somerville",
                "dorchester",
                "brookline",
                "jamaica plain",
                "newton",
                "chestnut hill",
                "waltham",
                "watertown",
                "belmont",
                "weymouth",
                "needham",
                "wellesley",
                "dedham",
                "somerset",
                "salem",
                "marblehead",
                "beverly",
                "swampscott",
                "franklin",
                "brimfield",
                "middletown",
                "lowell",
                "south dartmouth",
                "foster",
                "gloucester",
                "melrose"
            ]
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".themeqx_new_regular_ads_wrap").owlCarousel({
                loop: true,
                autoplay: true,
                autoplayTimeout: 2000,
                margin: 10,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 1,
                        nav: true,
                        loop: true
                    },
                    600: {
                        items: 3,
                        nav: false,
                        loop: true
                    },
                    1000: {
                        items: 4,
                        nav: true,
                        loop: true
                    }
                },
                navText: ['<i class="fa fa-arrow-circle-o-left"></i>',
                    '<i class="fa fa-arrow-circle-o-right"></i>'
                ]
            });
        });
        $(document).ready(function() {
            $(".home-latest-blog").owlCarousel({
                loop: true,
                autoplay: true,
                autoplayTimeout: 3000,
                margin: 10,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 1,
                        nav: true,
                        loop: true
                    },
                    600: {
                        items: 3,
                        nav: false,
                        loop: true
                    },
                    1000: {
                        items: 4,
                        nav: true,
                        loop: true
                    }
                },
                navText: ['<i class="fa fa-arrow-circle-o-left"></i>',
                    '<i class="fa fa-arrow-circle-o-right"></i>'
                ]
            });
        });
    </script>
    <script>
        function generate_option_from_json(jsonData, fromLoad) {
            //Load Category Json Data To Brand Select
            if (fromLoad === 'country_to_state') {
                var option = '';
                if (jsonData.length > 0) {
                    option += '<option value="" selected> @lang('app.select_state') </option>';
                    for (i in jsonData) {
                        option += '<option value="' + jsonData[i].id + '"> ' + jsonData[i].state_name + ' </option>';
                    }
                    $('#state_select').html(option);
                    $('#state_select').select2();
                } else {
                    $('#state_select').html('<option value="" selected> @lang('app.select_state') </option>');
                    $('#state_select').select2();
                }
                $('#loaderListingIcon').hide('slow');
            }
        }

        $(document).ready(function() {
            $('[name="country"]').change(function() {
                var country_id = $(this).val();
                $('#loaderListingIcon').show();
                $.ajax({
                    type: 'POST',
                    url: '{{ route('get_state_by_country') }}',
                    data: {
                        country_id: country_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        generate_option_from_json(data, 'country_to_state');
                    }
                });
            });

            $('#save_as_favorite').click(function() {
                var selector = $(this);
                var slug = selector.data('slug');

                $.ajax({
                    type: 'POST',
                    url: '{{ route('save_ad_as_favorite') }}',
                    data: {
                        slug: slug,
                        action: 'add',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        if (data.status == 1) {
                            selector.html(data.msg);
                        } else {
                            if (data.redirect_url) {
                                location.href = data.redirect_url;
                            }
                        }
                    }
                });
            });
        });
    </script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

    <!-- load cubeportfolio -->
    <script type="text/javascript" src="{{ asset('assets/cubeportfolio/js/jquery.cubeportfolio.min.js') }}"></script>
    <script>
        //testimonials
        (function($, window, document, undefined) {
            'use strict';

            // init cubeportfolio
            $('#js-grid-slider-testimonials').cubeportfolio({
                layoutMode: 'slider',
                drag: true,
                auto: false,
                autoTimeout: 5000,
                autoPauseOnHover: true,
                showNavigation: true,
                showPagination: true,
                rewindNav: true,
                scrollByPage: false,
                gridAdjustment: 'responsive',
                mediaQueries: [{
                    width: 0,
                    cols: 1
                }],
                gapHorizontal: 0,
                gapVertical: 0,
                caption: '',
                displayType: 'default'
            });
        })(jQuery, window, document);
        //thumbnail slider
        (function($, window, document, undefined) {
            'use strict';

            // init cubeportfolio
            $('#js-grid-slider-thumbnail').cubeportfolio({
                layoutMode: 'slider',
                drag: true,
                auto: false,
                autoTimeout: 5000,
                autoPauseOnHover: true,
                showNavigation: false,
                showPagination: false,
                rewindNav: true,
                scrollByPage: true,
                gridAdjustment: 'responsive',
                mediaQueries: [{
                    width: 0,
                    cols: 1
                }],
                gapHorizontal: 0,
                gapVertical: 0,
                caption: '',
                displayType: 'fadeIn',
                displayTypeSpeed: 400,
                plugins: {
                    slider: {
                        pagination: '#js-pagination-slider',
                        paginationClass: 'cbp-pagination-active'
                    }
                }
            });
        })(jQuery, window, document);
    </script>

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
