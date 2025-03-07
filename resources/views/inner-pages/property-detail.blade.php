@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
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

                        <div class="col-md-6 col-sm-12 prop-detail-boxes">
                            @if (!empty($ad->neighborhood))
                                <div class="prop-detail-box w-100">Neighborhood: {{ $ad->neighborhood }}</div>
                            @endif
                            @if (!empty($ad->year_built))
                                <div class="prop-detail-box w-50">Built {{ $ad->year_built }}</div>
                            @endif
                            @if (!empty($ad->taxes))
                                <div class="prop-detail-box w-50">Taxes ${{ number_format($ad->year_built) }}/yr</div>
                            @endif
                            @if (!empty($ad->sale_type_text))
                                <div class="prop-detail-box w-50">{{ $ad->sale_type_text }}</div>
                            @endif
                            @if (!empty($ad->lot_size))
                                <div class="prop-detail-box w-50">{{ "$ad->lot_size $ad->lot_size_unit_text" }} Lot</div>
                            @endif
                            @if (!empty($ad->style))
                                <div class="prop-detail-box w-50">{{ $ad->style }}</div>
                            @endif
                        </div>
                    </div>

                    @include('components.detail-page.description')

                    <div class="row">
                        <div class="col-md-12">
                            <img class="w-100" src="{{ asset('assets/img/ma.jpg') }}" alt="map">
                        </div>
                    </div>
                </div>
                @include('components.detail-page.research-team')
            </div>
            
            @include('components.detail-page.additional-attachments')

            @include('components.detail-page.property-details')

            @include('components.detail-page.neighborhood-video')
            
            @include('components.detail-page.mortgage-calculator')
            
            @include('components.detail-page.contact-us')

        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/search-listing.js') }}"></script> --}}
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
        $(document).ready(function() {
            let $bannerSlider = $(".banner-slider");
            let $slides = $(".slide");
            let totalSlides = $slides.length;
            let currentIndex = 0;
            let visibleSlides = calculateVisibleSlides();
            let slideWidth = $(".slide").outerWidth(true);
            let maxIndex = totalSlides - visibleSlides;
            let autoplayInterval;
            let $lightbox = $(".lightbox-custom");
            let $lightboxContent = $(".lightbox-content");
            let lightboxIndex = 0;
            $lightbox.hide();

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
                    $slides.css({
                        width: widthPercentage,
                        flex: `1 1 ${widthPercentage}`
                    });
                    $bannerSlider.css("justify-content", "center");
                } else {
                    $slides.css({
                        width: "",
                        flex: ""
                    });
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

            $(".slide-next").click(() => {
                currentIndex < maxIndex && currentIndex++;
                updateSlider();
                stopAutoplay();
                startAutoplay();
            });
            $(".slide-prev").click(() => {
                currentIndex > 0 && currentIndex--;
                updateSlider();
                stopAutoplay();
                startAutoplay();
            });

            $(".slide-prev").hide();

            function stopVideo() {
                $lightboxContent.find("video").each(function() {
                    this.pause();
                    this.currentTime = 0;
                });
            }

            function updateLightbox() {
                let $currentSlide = $slides.eq(lightboxIndex);
                let $content = $currentSlide.children().clone();

                if ($content.is("video")) {
                    let videoSrc = $content.attr("src");
                    $content.attr("src", videoSrc).attr("controls", "true");
                }

                $lightboxContent.html(`
                    <button class="lightbox-prev">&#10094;</button>
                    `).append($content).append(`
                    <button class="lightbox-next">&#10095;</button>
                `);

                $(".lightbox-prev").toggle(lightboxIndex > 0);
                $(".lightbox-next").toggle(lightboxIndex < totalSlides - 1);
            }

            $(".slide").click(function() {
                lightboxIndex = $(this).index();
                updateLightbox();
                $lightbox.fadeIn();
                stopAutoplay();
            });

            $(".lightbox-close").click(() => {
                $lightbox.fadeOut();
                stopVideo();
                startAutoplay();
            });

            $(document).on("click", ".lightbox-next", () => {
                if (lightboxIndex < totalSlides - 1) {
                    lightboxIndex++;
                    updateLightbox();
                }
            });

            $(document).on("click", ".lightbox-prev", () => {
                if (lightboxIndex > 0) {
                    lightboxIndex--;
                    updateLightbox();
                }
            });

            $(window).resize(() => {
                clearTimeout(this.resizeTimer);
                this.resizeTimer = setTimeout(() => {
                    currentIndex = 0;
                    updateSlider();
                }, 200);
            });

            updateSlider();
            startAutoplay();

            // 🔥 Handle Video Thumbnail & Play Button Overlay
            $(".slide video").each(function() {
                let videoSrc = $(this).attr("src");
                let videoThumb =
                    "https://img.youtube.com/vi/dQw4w9WgXcQ/0.jpg"; // Replace with dynamic thumbnail

                $(this).replaceWith(`
                    <div class="video-thumbnail" data-video="${videoSrc}">
                        <img src="${videoThumb}" alt="Video Thumbnail">
                        <div class="play-button"><img src="{{ asset('assets/img/play-button.svg') }}" alt="play button" /></div>
                    </div>
                `);
            });

            $(document).on("click", ".video-thumbnail", function() {
                let videoSrc = $(this).attr("data-video");
                lightboxIndex = $(".video-thumbnail").index(this);
                stopVideo();
                $lightboxContent.html(`
                    <button class="lightbox-prev">&#10094;</button>
                    <video src="${videoSrc}" controls autoplay></video>
                    <button class="lightbox-next">&#10095;</button>
                `);
                $lightbox.fadeIn();
                stopAutoplay();
            });

            // ✅ Close Lightbox When Clicking Outside Content
            $lightbox.click(function(e) {
                if ($(e.target).is(".lightbox-custom")) {
                    $lightbox.fadeOut();
                    stopVideo();
                    startAutoplay();
                }
            });
        });
    </script>
@endsection
