@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <style>
        #detailPageMap {
            height: 230px;
        }
        .custom-banner-slider-container .slide .property-type-details img {
            width: auto;
            display: inline;
            
        }
        #read-more-text {
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical;
            overflow: hidden;
            position: relative;
            font-size: 20px;
            line-height: 30px;
            color: #000;
            margin: 25px 0 0;
        }
        #readMore {
            cursor: pointer;
            margin-top: 5px;
            border: 2px solid #2A4089;
            padding: 5px;
            border-radius: 8px;
            color: #021A47;
            font-weight: 700;
            font-size: 14px;
            width: auto;
            max-width: fit-content;
            line-height: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        #read-more-text.expanded {
            -webkit-line-clamp: unset;
            overflow: visible;
        }
        .modal-content {
            padding: 20px;
        }
        .modal-title {
            color: #000;
        }
        #read-more-text hr {
            margin: 0;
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
                    @if (in_array($ad->sale_type, ['Condo']))
                        @include('components.detail-page.pets')
                    @endif
                    <div class="row">
                        <div class="col-md-12">
                            <div id="detailPageMap"></div>
                        </div>
                    </div>
                </div>
                @include('components.detail-page.research-team')
            </div>

            @if (in_array($ad->sale_type, ['Condo', 'Multi-Family', 'Single-Family']))
                @include('components.detail-page.additional-attachments')
                @include('components.detail-page.property-details')
                @include('components.detail-page.appliances')
            @else
                @include('components.detail-page.property-details')
            @endif

            @include('components.detail-page.neighborhood-video')
            <div class="row">
                <div class="col-sm-12 col-xs-12">
                    <div class="bottom-flex">
                        @if (!in_array($ad->sale_type, ['Commercial_Rental']))
                            <div class="flex-item mortgage-calculator">
                                @include('components.detail-page.mortgage-calculator')
                            </div>
                        @endif
                        <div class="flex-item">
                            {{-- @if (!in_array($ad->sale_type, ['Condo', 'Multi-Family'])) --}}
                                    @include('components.detail-page.agent-widget', ['fullInfo' => true])
                            {{-- @endif   --}}
                        </div>
                    </div>
                </div>
            </div>

            {{-- @include('components.detail-page.contact-us') --}}
        </div>
    </main>
    @include('components.detail-page.modal')
    @include('components.dashboard.share-property-modal')
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/mortgage-calculator.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

    <script src="{{ asset('assets/js/share-property.js?version=1.0.0') }}"></script>
    <script>
        function initMap() {
            const map = new google.maps.Map(document.getElementById('detailPageMap'), {
                center: { lat: 41.8333491, lng: -71.4409135 },
                zoom: 18
            });

            const geocoder = new google.maps.Geocoder();
            let ads = $('#adsJsonForMap').val();
            if (ads) {
                ads = JSON.parse(ads); // Convert JSON string to an array
                ads.forEach(ad => {
                    const address = `${ad.street_num} ${ad.street_name} ${ad.city?.city_name}, ${ad.state?.state_name}`;
                    geocodeAddress(geocoder, map, ad, address);
                });
            }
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
        document.addEventListener("DOMContentLoaded", function () {
            const textBlock = document.getElementById("read-more-text");
            const readMoreLink = document.getElementById("readMore");

            if (textBlock.scrollHeight > textBlock.clientHeight) {
                readMoreLink.style.display = "block";
            }
        });
        function expandText(event) {
            event.preventDefault();
            let textBlock = document.getElementById("read-more-text");
            let link = document.getElementById("readMore");

            if (textBlock.classList.contains("expanded")) {
                textBlock.classList.remove("expanded");
                link.textContent = "Read more";
            } else {
                textBlock.classList.add("expanded");
                link.textContent = "Read less";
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
                        $('#replyByEmailForm')[0].reset();
                        $('#replyByEmail').modal('hide');
                    } else {
                        toastr.error(data.msg, '@lang('app.error')', toastr_options);
                    }
                }
            });
        });

        $('button#report_ad').click(function () {
            var reason = $('[name="reason"]');
            var email = $('[name="email"]');
            var message = $('[name="message"]');
            var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;

            var error = 0;

            // Validate reason
            if (reason.val().trim().length < 1) {
                $('#reason_info').html('<p class="text-danger">Reason required</p>');
                error++;
            } else {
                $('#reason_info').html('');
            }

            // Validate email
            if (email.val().trim().length < 1) {
                $('#email_info').html('<p class="text-danger">Email required</p>');
                error++;
            } else if (!regex.test(email.val().trim())) {
                $('#email_info').html('<p class="text-danger">Valid email required</p>');
                error++;
            } else {
                $('#email_info').html('');
            }

            // Validate message
            if (message.val().trim().length < 1) {
                $('#message_info').html('<p class="text-danger">Message required</p>');
                error++;
            } else {
                $('#message_info').html('');
            }

            if (error === 0) {
                $('#loadingOverlay').show();
                $.ajax({
                    type: 'POST',
                    url: '{{ route('report_ads_pos') }}',
                    data: {
                        reason: reason.val().trim(),
                        email: email.val().trim(),
                        message: message.val().trim(),
                        slug: '{{ $ad->slug }}',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (data) {
                        if (data.status === 1) {
                            toastr.success(data.msg, '@lang('app.success')', toastr_options);
                        } else {
                            toastr.error(data.msg, '@lang('app.error')', toastr_options);
                        }

                        // Clear form and close modal
                        reason.val('');
                        email.val('');
                        message.val('');
                        $('#reason_info, #email_info, #message_info').html('');
                        $('#reportAdModal').modal('hide');
                    },
                    complete: function () {
                        $('#loadingOverlay').hide();
                    }
                });
            }
        });

        $(document).on('click', ".save_as_favorite", function(){
            var selector = $(this);
            var slug = selector.data('slug');
    
            $.ajax({
                type : 'POST',
                url : '{{ route('save_favorite_ad') }}',
                data : { slug : slug, action: 'add',  _token : '{{ csrf_token() }}' },
                success : function (data) {
                    if (data.status == 1){
                        selector.find('.new-modern-save-indicator').html(data.msg);
                    }else {
                        if (data.redirect_url){
                            location.href= data.redirect_url;
                        }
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
                }, 20000);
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
                let videoThumb = $(this).attr("data-thumb");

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
