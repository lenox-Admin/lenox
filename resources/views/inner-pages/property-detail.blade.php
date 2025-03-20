@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <style>
        #detailPageMap {
            height: 50vh;
        }
        .custom-banner-slider-container .slide .property-type-details img {
            width: auto;
            display: inline;
            
        }
    </style>
@endsection

@section('main')
    <main class="innerpage innerpage-content property-details">
        @include('components.detail-page.banner')
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-12 col-xs-12">
                   @include('components.detail-page.price-section')

                    <div class="row">
                        
                        @include('components.detail-page.agent-widget')

                        @include('components.detail-page.top-property-details')

                    </div>

                    @include('components.detail-page.description')

                    <div class="row">
                        <div class="col-md-12">
                            {{-- <img class="w-100" src="{{ asset('assets/img/ma.jpg') }}" alt="map"> --}}
                            <div id="detailPageMap"></div>
                        </div>
                    </div>
                </div>
                @include('components.detail-page.research-team')
            </div>
            
            @include('components.detail-page.additional-attachments')
            
            @if ($ad->sale_type != 'land_sale')
                @include('components.detail-page.property-details')
            @endif
            
            <div class="row unit-info">
                <div class="col-md-12">
                    <h3>Unit Information</h3>
                </div>
                <div class="col-md-3">
                    <div class="unit-box">
                        <h3>Unit 2</h3>
                        <p>5 bed, 2 bath, 2000 sq. ft.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="unit-box">
                        <h3>Unit 2</h3>
                        <p>5 bed, 2 bath, 2000 sq. ft.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="unit-box">
                        <h3>Unit 3</h3>
                        <p>5 bed, 2 bath, 2000 sq. ft.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="unit-box">
                        <h3>Unit 4</h3>
                        <p>5 bed, 2 bath, 2000 sq. ft.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="unit-box">
                        <h3>Unit 5</h3>
                        <p>5 bed, 2 bath, 2000 sq. ft.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="unit-box">
                        <h3>Unit 6</h3>
                        <p>5 bed, 2 bath, 2000 sq. ft.</p>
                    </div>
                </div>
            </div>

            <div class="row m-b-50 included-appliances">
                <div class="col-lg-3 col-md-4 col-sm-12">
                    <h3>Included Appliances</h3>
                </div>
                <div class="col-lg-9 col-md-8 col-sm-12">
                    <p>Oven, Microwave, Washer, Dryer, Fridge, Solar Panels</p>
                </div>
            </div>

            <div class="row m-b-50">
                <div class="col-md-6 col-sm-12">
                    <div class="user-details">
                        <div class="img-container">
                            <div class="owner-image">
                                <img src="{{ $ad->user->get_photo() }}"
                                    alt="user image">
                            </div>
                            <div class="owner-company">
                                @if (!empty($ad->user->agent_logo))
                                    <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo">
                                @else
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                @endif
                            </div>
                        </div>
                        <div class="agent-section">
                            @php
                                $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
                            @endphp
                            <p>{{ $ad->rent_or_sale_by_text }}</p>
                            <h4>{{ ucwords(@$ad->user->name) }}</h4>
                            <p>{{ ucwords(@$ad->user->company) }}</p>
                            <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>
                            <a href="#replyByEmailForm" class="btn btn-small btn-primary-bordered">Contact {{ $userType }}</a>
                        </div>
                    </div>
                </div>
            </div>

            @include('components.detail-page.neighborhood-video')
            
            @if ($ad->sale_type != 'Rental')
                @include('components.detail-page.mortgage-calculator')
            @endif

            @include('components.detail-page.contact-us')

        </div>
    </main>

    @include('components.detail-page.modal')
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/search-listing.js') }}"></script> --}}
    <script>
        function initMap() {
            var map = new google.maps.Map(document.getElementById('detailPageMap'), {
                zoom: 18
            });
            var geocoder = new google.maps.Geocoder();
            geocodeAddress(geocoder, map);
        }

        function geocodeAddress(geocoder, resultsMap) {
            var address =
                '{{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }} {{ $ad->new_state }} {{ $ad->new_city }}';
            geocoder.geocode({
                'address': address
            }, function(results, status) {
                resultsMap.setCenter(results[0].geometry.location);
                var marker = new google.maps.Marker({
                    map: resultsMap,
                    position: results[0].geometry.location
                });
            });
        }
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZX8lkx1Dx4cZxNPicTYfZBNKAxkLhaZM&callback=initMap"></script>
    <script>
        function expandText(event) {
            event.preventDefault();
            let moreText = document.getElementById("moreText");
            let dots = document.getElementById("dots");
            let link = document.getElementById("readMore");

            if (moreText.classList.contains("hidden")) {
                moreText.classList.remove("hidden");
                dots.style.display = "none";
                link.textContent = "Read less";
            } else {
                moreText.classList.add("hidden");
                dots.style.display = "inline";
                link.textContent = "Read more";
            }
        }
    </script>
    <script>
        $('#replyByEmailForm').submit(function(e) {
            e.preventDefault();
            var reply_email_form_data = $(this).serialize();
            
            $.ajax({
                type: 'POST',
                url: '{{ route('reply_by_email_post') }}',
                data: reply_email_form_data,
                success: function(data) {
                    if (data.status == 1) {
                        toastr.success(data.msg, '@lang('app.success')', toastr_options);
                        $('#replyByEmailForm')[0].reset();  // Reset the form on success
                    } else {
                        toastr.error(data.msg, '@lang('app.error')', toastr_options);
                    }
                }
            });
        });

        $(document).ready(function () {
            let $bannerSlider = $(".banner-slider");
            let $slides = $(".slide");
            let totalSlides = $slides.length;
            let currentIndex = 0;
            let visibleSlides = calculateVisibleSlides();
            let slideWidth = $(".slide").outerWidth(true);
            let maxIndex = totalSlides - visibleSlides;
            let autoplayInterval;

            function calculateVisibleSlides() {
                let windowWidth = $(window).width();
                return totalSlides < 3 ? totalSlides : windowWidth > 1024 ? 3 : windowWidth > 768 ? 2 : 1;
            }

            function updateSlider() {
                visibleSlides = calculateVisibleSlides();
                slideWidth = $(".slide").outerWidth(true);
                maxIndex = Math.max(totalSlides - visibleSlides, 0);

                if (totalSlides < 3) {
                let widthPercentage = 100 / totalSlides + "%";
                $slides.css({ width: widthPercentage, flex: `1 1 ${widthPercentage}` });
                $bannerSlider.css("justify-content", "center");
                } else {
                $slides.css({ width: "", flex: "" });
                $bannerSlider.css("justify-content", "flex-start");
                }

                $bannerSlider.css("transform", `translateX(-${currentIndex * slideWidth}px)`);
                $(".slide-prev").toggle(currentIndex > 0);
                $(".slide-next").toggle(currentIndex < maxIndex);
            }

            function startAutoplay() {
                autoplayInterval = setInterval(() => {
                currentIndex = currentIndex < maxIndex ? currentIndex + 1 : 0;
                updateSlider();
                }, 3000);
            }

            function stopAutoplay() {
                clearInterval(autoplayInterval);
            }

            $(".slide-next").click(() => { currentIndex < maxIndex && currentIndex++; updateSlider(); stopAutoplay(); startAutoplay(); });
            $(".slide-prev").click(() => { currentIndex > 0 && currentIndex--; updateSlider(); stopAutoplay(); startAutoplay(); });

            $(".slide-prev").hide();

            // Lightbox Functionality
            let $lightbox = $(".lightbox-custom");
            let $lightboxContent = $(".lightbox-content");
            let lightboxIndex = 0;
            $lightbox.hide();

            function stopVideo() {
                $lightboxContent.find("iframe").remove(); // Completely removes the YouTube iframe
            }

            function updateLightbox() {
                let $currentSlide = $slides.eq(lightboxIndex);
                let contentHtml = "";

                if ($currentSlide.hasClass("video-slide")) {
                // YouTube Video Handling
                let youtubeId = $currentSlide.attr("data-youtube-id");
                let autoplaySrc = `https://www.youtube.com/embed/${youtubeId}?autoplay=1`;

                contentHtml = `<iframe width="100%" height="100%" src="${autoplaySrc}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
                } else {
                // Image Handling
                let imgSrc = $currentSlide.find("img").attr("src");
                contentHtml = `<img src="${imgSrc}" alt="Lightbox Image">`;
                }

                $lightboxContent.html(`
            <button class="lightbox-prev">&#10094;</button>
            ${contentHtml}
            <button class="lightbox-next">&#10095;</button>
            `);

                $(".lightbox-prev").toggle(lightboxIndex > 0);
                $(".lightbox-next").toggle(lightboxIndex < totalSlides - 1);
            }

            $(".slide").click(function () {
                lightboxIndex = $(this).index();
                updateLightbox();
                $lightbox.fadeIn();
                stopAutoplay();
            });

            $(".lightbox-close").click(() => {
                $lightbox.fadeOut();
                stopVideo(); // 🚀 Stops YouTube Video when Popup Closes
                startAutoplay();
            });

            $(document).on("click", ".lightbox-next", () => {
                if (lightboxIndex < totalSlides - 1) { lightboxIndex++; updateLightbox(); }
            });

            $(document).on("click", ".lightbox-prev", () => {
                if (lightboxIndex > 0) { lightboxIndex--; updateLightbox(); }
            });

            $(window).resize(() => {
                clearTimeout(this.resizeTimer);
                this.resizeTimer = setTimeout(() => { currentIndex = 0; updateSlider(); }, 200);
            });

            updateSlider();
            startAutoplay();

            // Handle YouTube Thumbnail
            $(".slide iframe").each(function () {
                let videoSrc = $(this).attr("src");
                let youtubeId = getYouTubeId(videoSrc);
                let videoThumb = `https://img.youtube.com/vi/${youtubeId}/0.jpg`;

                $(this).closest(".slide").addClass("video-slide").attr("data-youtube-id", youtubeId).html(`
            <div class="video-thumbnail" data-youtube-id="${youtubeId}">
                <img src="${videoThumb}" alt="YouTube Video Thumbnail">
                <div class="play-button"><img src="{{ asset('assets/img/play-button.svg') }}" alt="play button" /></div>
            </div>
            `);
            });

            $(document).on("click", ".video-thumbnail", function () {
                let youtubeId = $(this).attr("data-youtube-id");
                lightboxIndex = $(".video-thumbnail").index(this);
                stopVideo(); // 🚀 Stops YouTube Video when another opens

                let autoplaySrc = `https://www.youtube.com/embed/${youtubeId}?autoplay=1`;

                $lightboxContent.html(`
            <button class="lightbox-prev">&#10094;</button>
            <iframe width="100%" height="100%" src="${autoplaySrc}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
            <button class="lightbox-next">&#10095;</button>
            `);

                $lightbox.fadeIn();
                stopAutoplay();
            });

            // Close Lightbox When Clicking Outside Content
            $lightbox.click(function (e) {
                if ($(e.target).is(".lightbox-custom")) {
                $lightbox.fadeOut();
                stopVideo(); // 🚀 Stops YouTube Video when clicking outside
                startAutoplay();
                }
            });

            //  Extract YouTube Video ID
            function getYouTubeId(url) {
                let match = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
                return match ? match[1] : null;
            }
            });
    </script>
@endsection
