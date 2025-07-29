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
        .slide-content, .video-wrapper {
            position: relative;
            height: 100%;
        }
        .facebook-thumb+.play-button-overlay {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 0;
        }
        .facebook-thumb+.play-button-overlay img{
            width: 138px;
            height: 138px;
        }
        .iframe-video iframe {
            height: 478px;
        }
        .facebook-video {
            padding-top: 76.25% !important; 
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
                    @if (in_array($ad->sale_type, ['Condo', 'Multi-Family', 'Single-Family']))
                        @include('components.detail-page.appliances')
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
                {{-- @include('components.detail-page.appliances') --}}
            @else
                @include('components.detail-page.additional-attachments')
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
            const lat = parseFloat('{{ $ad->latitude }}');
            const lng = parseFloat('{{ $ad->longitude }}');
            const hasLatLng = !isNaN(lat) && !isNaN(lng);

            const map = new google.maps.Map(document.getElementById('detailPageMap'), {
                zoom: 18
            });

            if (hasLatLng) {
                const position = { lat: lat, lng: lng };
                map.setCenter(position);

                new google.maps.Marker({
                    map: map,
                    position: position
                });
            } else {
                // Fallback: Geocode full address if lat/lng are missing
                const geocoder = new google.maps.Geocoder();

                const address = '{{ trim($ad->street_num . " " . $ad->street_name . " " . $ad->street_type . " " . $ad->new_city . " " . $ad->new_state) }}';

                geocoder.geocode({ address: address }, function(results, status) {
                    if (status === 'OK' && results[0]) {
                        map.setCenter(results[0].geometry.location);

                        new google.maps.Marker({
                            map: map,
                            position: results[0].geometry.location
                        });
                    } else {
                        console.error('Geocoding failed:', status);
                    }
                });
            }
        }
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap"></script>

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
</script>
<script>
    $(document).ready(function() {
        $(".banner-slider").each(function() {
            let $bannerSlider = $(this);
            let sliderId = $bannerSlider.attr("id");
            let $slides = $bannerSlider.find(".slide");
            let totalSlides = $slides.length;
            let currentIndex = 0;
            let visibleSlides = calculateVisibleSlides();
            let slideWidth = $slides.outerWidth(true);
            let maxIndex = totalSlides - visibleSlides;
            let autoplayInterval;

            let $wrapper = $bannerSlider.closest(".custom-banner-slider-container");
            let $lightbox = $wrapper.next(".lightbox-custom");
            let $lightboxContent = $lightbox.find(".lightbox-content");
            let lightboxIndex = 0;

            $lightbox.hide();

            $slides.each(function () {
                let $slide = $(this);
                let videoUrl = $slide.data("video-url");
                let videoTitle = $slide.data("video-title");
                let thumb = $slide.data("video-thumb") || $slide.find('img').attr('src') || '{{ asset("uploads/placeholder.png") }}';

                if (!videoUrl || $slide.hasClass("video-prepared")) return;

                $slide.addClass("video-prepared video-slide");

                let contentHtml = '';

                if (/youtube\.com|youtu\.be/.test(videoUrl) || /vimeo/.test(videoUrl)) {
                    // Use Blade-provided thumbnail
                    contentHtml = `
                        <div class="video-wrapper">
                            <div class="video-thumbnail" data-video-url="${videoUrl}">
                                <img src="${thumb}" alt="Video Thumbnail">
                                <div class="play-button">
                                    <img src="{{ asset('assets/img/play-button.svg') }}" alt="Play" />
                                </div>
                            </div>
                        </div>
                    `;
                } else if (/facebook\.com/.test(videoUrl) || /tiktok\.com/.test(videoUrl) || /instagram\.com/.test(videoUrl)) {
                    const iframe = getIframeOnVideoUrl(videoUrl, thumb);
                    contentHtml = `
                        <div class="video-wrapper">
                            <div class="video-thumbnail">
                                ${iframe}
                                <div class="play-button-overlay" onclick="window.open('${videoUrl}', '_blank')">
                                    <img src="{{ asset('assets/img/play-button.svg') }}" alt="Play" />
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    const iframe = getIframeOnVideoUrl(videoUrl);
                    contentHtml = `
                        <div class="video-wrapper">
                            <div class="video-thumbnail" data-video-url="${videoUrl}">
                                ${iframe}
                                <div class="play-button-overlay" data-video-url="${videoUrl}">
                                    <img src="{{ asset('assets/img/play-button.svg') }}" alt="Play" />
                                </div>
                            </div>
                        </div>
                    `;
                }

                $slide.html(`<div class="slide-content">${contentHtml}</div>`);
            });


            $(document).on('click', '.video-thumbnail, .play-button-overlay', function () {
                const videoUrl = $(this).data('video-url');
                if (!videoUrl) return;
                if (/facebook\.com/.test(videoUrl) || /tiktok\.com/.test(videoUrl)) return;
                updateLightbox();
            });

            function calculateVisibleSlides() {
                let windowWidth = $(window).width();
                return totalSlides < 3 ? totalSlides : windowWidth > 1024 ? 3 : windowWidth > 768 ? 2 :
                    1;
            }

            function updateSlider() {
                visibleSlides = calculateVisibleSlides();
                slideWidth = $slides.outerWidth(true);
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
                $wrapper.find(".slide-prev").toggle(currentIndex > 0);
                $wrapper.find(".slide-next").toggle(currentIndex < maxIndex);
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

            function stopVideo() {
                $lightboxContent.find("iframe").remove();
            }

            function getVideoThumbnail(videoUrl) {
                if (/youtube\.com|youtu\.be/.test(videoUrl)) {
                    let match = videoUrl.match(
                        /(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&"'>]+)/);
                    return match && match[1] ? `https://img.youtube.com/vi/${match[1]}/0.jpg` :
                        "/default-thumb.jpg";
                } else if (/vimeo/.test(videoUrl)) {
                    return "/default-vimeo-thumb.jpg"; // Optional: fetch real Vimeo thumbnail
                }
                return "/default-thumb.jpg";
            }

            function getIframeOnVideoUrl(videoUrl, thumb = '') {
                let iframe = "";
                // const autoplayParam = autoplay ? "1" : "0";

                if (/youtube\.com|youtu\.be/.test(videoUrl)) {
                    let match = videoUrl.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&"'>]+)/);
                    if (match && match[1]) {
                        iframe = `<iframe width="100%" height="100%" src="https://www.youtube.com/embed/${match[1]}?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
                    }
                } else if (/vimeo/.test(videoUrl)) {
                    let match = videoUrl.match(/vimeo\.com\/(?:video\/)?(\d+)/);
                    if (match && match[1]) {
                        iframe = `<iframe width="100%" height="100%" src="https://player.vimeo.com/video/${match[1]}" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>`;
                    }
                } else if (/facebook\.com/.test(videoUrl)|| /tiktok\.com/.test(videoUrl) || /instagram\.com/.test(videoUrl)) {
                    // Show a thumbnail with play icon, open video URL in new tab
                    iframe = `
                        <div class="facebook-thumb" onclick="window.open('${videoUrl}', '_blank')" style="cursor: pointer; position: relative; width: 100%; height: 100%; padding-top: 94.25%; background-color: #000;">
                            <img src="${thumb}" alt="Tiktok Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;"> 
                        </div>
                    `;
                }

                return iframe;
            }


            function updateLightbox() {
                let $currentSlide = $slides.eq(lightboxIndex);
                
                let videoUrl = $currentSlide.data("video-url") || $currentSlide.find(".video-thumbnail").data("video-url");

                let contentHtml = videoUrl ? getIframeOnVideoUrl(videoUrl) :
                    `<img src="${$currentSlide.find("img").attr("src")}" alt="Slide Image">`;

                $lightboxContent.html(`
                    <button class="lightbox-prev">&#10094;</button>
                    ${contentHtml}
                    <button class="lightbox-next">&#10095;</button>
                `);

                $lightbox.find(".lightbox-prev").toggle(lightboxIndex > 0);
                $lightbox.find(".lightbox-next").toggle(lightboxIndex < totalSlides - 1);
            }

            // ✅ Open lightbox for video or image
            $wrapper.on("click", ".video-thumbnail", function() {
                const videoUrl = $(this).data("video-url");
                if (!videoUrl) return;
                let $clickedSlide = $(this).closest(".slide");
                lightboxIndex = $clickedSlide.index();
                updateLightbox();
                $lightbox.fadeIn();
                stopAutoplay();
            });

            // Optional: if image slides should open too
            $slides.not(".video-slide").click(function() {
                lightboxIndex = $(this).index();
                updateLightbox();
                $lightbox.fadeIn();
                stopAutoplay();
            });

            $lightbox.find(".lightbox-close").click(() => {
                $lightbox.fadeOut();
                stopVideo();
                startAutoplay();
            });

            $lightbox.on("click", ".lightbox-next", () => {
                if (lightboxIndex < totalSlides - 1) {
                    lightboxIndex++;
                    updateLightbox();
                }
            });

            $lightbox.on("click", ".lightbox-prev", () => {
                if (lightboxIndex > 0) {
                    lightboxIndex--;
                    updateLightbox();
                }
            });
            // ✅ Close lightbox when clicking outside the content area
            $lightbox.on("click", function(e) {
                if ($(e.target).is($lightbox)) {
                    $lightbox.fadeOut();
                    stopVideo();
                    startAutoplay();
                }
            });

            $wrapper.find(".slide-next").click(() => {
                currentIndex < maxIndex && currentIndex++;
                updateSlider();
                stopAutoplay();
                startAutoplay();
            });

            $wrapper.find(".slide-prev").click(() => {
                currentIndex > 0 && currentIndex--;
                updateSlider();
                stopAutoplay();
                startAutoplay();
            });

            $wrapper.find(".slide-prev").hide();

            $(window).on("resize." + sliderId, function() {
                clearTimeout(this.resizeTimer);
                this.resizeTimer = setTimeout(() => {
                    currentIndex = 0;
                    updateSlider();
                }, 200);
            });

            updateSlider();
            startAutoplay();
        });

    });
</script>
@endsection