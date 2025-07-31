@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <style>

        /* 🔐 Keep .agent-modal and its icon fully clickable */
        .agent-modal,
        .agent-modal * {
            pointer-events: auto !important;
        }

        .agent-icons div:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }

        .agent-icons div{
            position: relative;
        }

        .agent-icons {
            display: flex;
            gap: 14px;
        }

        /* --- Banner Slider --- */
        .custom-banner-slider-container {
            position: relative;
        }

        .banner-slider-wrapper {
            position: relative;
            width: 100%;
            margin: 50px auto;
            overflow: hidden;
        }

        .banner-slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .slide {
            flex: 0 0 calc(100% / 3);
            margin: 1.5px;
            overflow: hidden;
            cursor: pointer;
            background: #ffffff;
            transition: transform 0.3s ease;
            position: relative;
        }
        /* 
        .slide .slide-title {
            color: #2A4089;
            font-size: 32px;
            font-style: normal;
            font-weight: 600;
            line-height: 32px;
            padding: 10px;
        } */

        /* Default title styling (used when at least one video has title) */
        /* Default style */
        .slide .slide-title {
            display: block;
            margin: 0;
            text-align: left;
        }

        /* When any title exists globally */
        .banner-slider.has-any-title .slide .slide-title {
            min-height: 76px;
            padding: 10px;
            color: #2A4089;
            font-size: 32px;
            font-style: normal;
            font-weight: 600;
            line-height: 32px;
        }

        /* When no title exists globally */
        .banner-slider.no-title .slide .slide-title {
            min-height: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .banner-slider.no-title .slide .slide-title h3 {
            margin: 0;
            font-size: 0 !important;
            line-height: 0 !important;
            visibility: hidden;
        }

        .custom-banner-slider-container .slide .sold {
            position: absolute;
            top: 16px;
            left: 13px;
            width: 90px;
            max-height: inherit;
            height: auto;
        }

        .slide .property-price {
            position: absolute;
            /* width: 240px; */
            bottom: 0;
            left: 0;
            padding: 10px 14px;
            color: #FFF;
        }

        .slide .property-price .prop-address {
            text-align: left;
            font-size: 20px;
            font-style: normal;
            font-weight: 400;
            line-height: 24px;
            border-bottom: 2px solid #ffffff;
            margin-bottom: 8px;
            width: 240px;
            float: right;
        }

        .slide .property-price p {

            text-align: left;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 16px;
        }

        .slide .property-price .price {


            text-align: left;
            font-size: 36px;
            font-style: normal;
            font-weight: 600;
            line-height: 36px
        }

        .slide img,
        .slide video {
            width: 100%;
            height: auto;
            display: block;
        }

        /* --- Play Button Overlay --- */
        .video-thumbnail {
            position: relative;
            cursor: pointer;
        }

        .video-thumbnail img {
            width: 100%;
            display: block;
        }

        .video-thumbnail .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* --- Lightbox Popup --- */
        .lightbox-custom {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(17, 17, 17, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999999;
        }

        .lightbox-custom .lightbox-content {
            position: relative;
            width: 900px;
            min-height: 600px;
            height: 600px;
            max-height: 80%;
            background: #000;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lightbox-content.instagram-wrapper:after, .lightbox-content .facebook-thumb:after {
            content: "";
            background: url("{{ asset('assets/img/play-button.svg') }}");
            height: 138px;
            width: 138px;
            z-index: 1;
            left: 0;
            position: absolute;
            right: 0;
            margin: 0 auto;
            pointer-events: none;
        }
        .lightbox-content .facebook-thumb:after {
            content: "";
            background: url("{{ asset('assets/img/play-button.svg') }}");
            height: 138px;
            width: 138px;
            z-index: 1;
            left: 0;
            position: absolute;
            right: 0;
            margin: auto;
            pointer-events: none;
            top:0;
            bottom:0;

        }
        .lightbox-custom video {
            width: 100%;
            max-height: 100%;
            border-radius: 8px;
        }
        .lightbox-custom img{
            max-width: 100%;
            max-height: 100%;
            border-radius: 8px;
        }

        .lightbox-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.7);
            padding: 5px 10px;
            cursor: pointer;
            font-size: 18px;
            border-radius: 50%;
            height: 32px;
    width: 32px;
    z-index: 999;
        }
        .lightbox-close span{
            display: block;
    margin-top: -4px;
        }

        .lightbox-prev,
        .lightbox-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(217, 217, 217, 0.8);
            height: 40px;
            width: 40px;
            cursor: pointer;
            font-size: 18px;
            border-radius: 10%;
            border: none;
            z-index: 9999;
        }

        .lightbox-prev {
            left: 15px;
        }

        .lightbox-next {
            right: 15px;
        }

        .lightbox-custom .video-thumbnail {
            width: 100%;
        }

        /* --- Navigation Buttons --- */
        .slide-prev,
        .slide-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            height: 30px;
            width: 30px;
            background: rgba(217, 217, 217, 0.8);
            color: white;
            border: none;
            cursor: pointer;
            font-size: 20px;
            z-index: 100;
            border-radius: 10px;
        }

        .slide-prev {
            left: 10px;
        }

        .slide-next {
            right: 10px;
        }

        .html5-video-player .video-stream {
            width: 100% !important;
            height: 100% !important;
        }

        /* --- Responsive Styles --- */
        @media (max-width: 1024px) {
            .slide {
                flex: 0 0 calc(100% / 2);
            }
        }

        @media (max-width: 768px) {
            .slide {
                flex: 0 0 100%;
            }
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

        #read-more-text hr {
            margin: 0;
        }

        .mt-100 {
            margin-top: 100px
        }
        .play-button-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            cursor: pointer;
            z-index: 10;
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
        }
        .facebook-thumb+.play-button-overlay img{
            width: 138px;
            height: 138px;
        }

        .agent-owner-desc p {
            font-size: 20px;
            line-height: 30px;
            color: #000;
        }
    </style>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

@section('main')
    @php
        $hasSold =
            !empty($user->agent_addy) ||
            !empty($user->agent_addy2) ||
            !empty($user->agent_addy3) ||
            !empty($user->agent_addy4) ||
            !empty($user->agent_addy5) ||
            !empty($user->agent_addy6) ||
            !empty($user->agent_addy7) ||
            !empty($user->agent_addy8) ||
            !empty($user->agent_addy9) ||
            (!empty($userImages->img1) ||
                !empty($userImages->img2) ||
                !empty($userImages->img3) ||
                !empty($userImages->img4) ||
                !empty($userImages->img5) ||
                !empty($userImages->img6) ||
                !empty($userImages->img7) ||
                !empty($userImages->img8) ||
                !empty($userImages->img9));
        $hasHelpfulVideos = !empty($user->video2) || !empty($user->video3) || !empty($user->video4);
        $hasSpeciality =
            !empty($user->education) ||
            !empty($user->education2) ||
            !empty($user->education3) ||
            !empty($user->asp) ||
            !empty($user->asp2) ||
            !empty($user->asp3) ||
            !empty($user->asp4) ||
            !empty($user->asp5) ||
            !empty($user->tsa) ||
            !empty($user->tsa1) ||
            !empty($user->tsa2) ||
            !empty($user->tsa3) ||
            !empty($user->tsa4) ||
            !empty($user->tsa5) ||
            !empty($user->tsa6) ||
            !empty($user->tsa7) ||
            !empty($user->tsa8) ||
            !empty($user->tsa9) ||
            !empty($user->tsa10);
    @endphp
    <main class="innerpage innerpage-content">
        <div class="professional-tab-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <a href="" class="back-to-main">
                            <img src="{{ asset('assets/img/arrow-narrow-left.svg') }}" alt="left arrow"> Back
                        </a>
                    </div>
                    <div class="col-md-5">
                        <div class="tabs-main">
                            <ul class="tabs">
                                @if ($hasSold)
                                    <li><a class="tabs-list" data-target=".tab-content1" href="#">Sold Listings</a>
                                    </li>
                                @endif
                                @if ($hasHelpfulVideos)
                                    <li><a class="tabs-list" data-target=".tab-content2" href="#">Helpful Videos</a>
                                    </li>
                                @endif
                                @if ($hasSpeciality)
                                    <li><a class="tabs-list" data-target=".tab-content3" href="#">Specialties</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content-wrapper">
                <div class="main-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-7 text-center agent-video-container">
                                @php
                                    $iframe = getIframeOnVideoUrl($user->video, false);
                                @endphp
                                <div class="video-cover">
                                    <div class="cover-main">
                                        <img src="{{ $user->get_photo() }}" alt="">
                                    </div>
                                @if (strpos($user->video, 'facebook.com') !== false ||
                                        strpos($user->video, 'tiktok.com') !== false ||
                                        strpos($user->video, 'instagram.com') !== false)
                                        <div class="play-button" onclick='window.open("{{ $user->video }}", "_blank")'>
                                            <img src="{{ asset('assets/img/play-button.svg') }}" alt="play button">
                                        </div>
                                    </div>
                                @elseif ($iframe)
                                        <div class="play-button">
                                            <img src="{{ asset('assets/img/play-button.svg') }}"
                                            alt="play button">
                                        </div>
                                    </div>
                                        {!! $iframe !!}
                                @else
                                    </div>
                                @endif
                            </div>
                            @include('components.agent-detail-page.agent-top-widget')
                        </div>
                    </div>
                </div>
                @if ($hasSold)
                    @include('components.agent-detail-page.sold-listing')
                @endif
                @if ($hasHelpfulVideos)
                    @include('components.agent-detail-page.helpfull-videos')
                @endif
                @if ($hasSpeciality)
                    @include('components.agent-detail-page.specialities')
                @endif
            </div>
        </div>
        <div class="professional-bottom-section">
            <div class="container">
                <div class="row">
                    <div class="agent-details">
                        <div class="col-md-7 d-flex">
                            <div class="img-container">
                                <div class="owner-image">
                                    <img src="{{ $user->get_photo() }}" alt="user image">
                                </div>
                                <div class="owner-company">
                                    <img src="{{ $user->get_agent_logo() }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-section-container">
                                <div class="agent-section w-100">
                                    <div class="dflex">
                                        <h4>{{ !empty($user->full_name) ? $user->full_name : $user->name }}</h4>
                                        <p style="font-size: 20px; margin: 0px;">{{ ucwords($user->title) }}</p>
                                        <p>{{ ucwords($user->company) }}</p>
                                        <p>{{ formatPhoneNumber($user->mobile) }}</p>
                                        
                                        <div class="agent-icons">
                                            <div class="fav">
                                                <a href="javascript:;" class="save_as_favorite" data-id="{{ $user->id }}" data-slug="commercial-real-estate-fvvvfgfgffscscsac">
                                                    <span class="new-modern-save-indicator">
                                                        @if (!$user->is_my_favorite())
                                                            <img src="{{ asset('assets/img/heart-outline-red.svg') }}" alt="heart icon">
                                                        @else
                                                            <img src="{{ asset('assets/img/heart-filled-red.svg') }}" alt="heart icon">
                                                        @endif
                                                    </span>
                                                    <span class="tooltiptext">Save as Favorite</span>
                                                </a>
                                            </div>
                                            <div class="share">
                                                <a href="javascript:;" data-target="#shareAgentModal" class="agent-modal" data-id="{{ $user->id }}">
                                                    <span class="new-modern-save-indicator">
                                                        <img src="{{ asset('assets/img/icon-prop-share.svg') }}" alt="Share icon">
                                                    </span>
                                                    <span class="tooltiptext">Share Agent</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="prop-detail-boxes">
                                @if ($user->license_number)
                                    <div class="prop-detail-box w-100">
                                        License # {{ $user->license_number }}
                                    </div>
                                @endif
                                @if (!empty($user->years_bus))
                                    <div class="prop-detail-box w-100">{{ $user->years_bus }}
                                        @if ($user->years_bus == 1)
                                            Year Experience
                                        @else
                                            Years Experience
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @php
                    $description = trim($user->description);
                @endphp
                <div class="agent-owner-desc">
                    <p id="read-more-text">{!! $description !!}</p>
                </div>
            </div>
        </div>
        @include('inner-pages.ratings')
    </main>
    <div class="modal fade" id="shareAgentModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel">
        <div class="modal-dialog modal-800" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="shareModalLabel">Share this Agent</h4>
                </div>
                <div class="modal-body" id="agentModalContent">

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade contact-agent w-75" id="replyByEmail" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h2 class="modal-title">Contact Agent</h2>
                </div>

                <div class="modal-body">
                    <div class="agent-details-popup">
                        <div class="row">
                            <div class="col-md-3 col-sm-12">
                                <div class="img-container">
                                    <div class="owner-image">
                                        <img class="w-100" src="{{ $user->get_photo() }}" alt="user image">
                                    </div>
                                    <div class="owner-company">
                                        <img class="w-100" src="{{ $user->get_agent_logo() }}" alt="logo">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9 col-sm-12">
                                <h3 style="font-weight: 600; color: #2A4089; font-size: 24px">Contact
                                    {{ !empty($user->full_name) ? $user->full_name : $user->name }}</h3>
                            </div>
                        </div>
                    </div>

                    <form id="replyByEmailForm" method="POST">
                        @csrf
                        <div class="d-flex rowfirst">
                            <div class="form-group">
                                <label for="name" class="control-label">@lang('app.name'):</label>
                                <input type="text" placeholder="Enter Name" class="form-control" id="name" name="name">
                                <div class="invalid-feedback" style="display: none;">Please enter your name.</div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="control-label">@lang('app.email'):</label>
                                <input type="text" placeholder="Enter email" class="form-control" id="email" name="email">
                                <div class="invalid-feedback" style="display: none;">Please enter a valid email.</div>
                            </div>

                            
                        </div>
                        <div class="form-group">
                            <label for="phone_number" class="control-label">@lang('app.phone_number'):</label>
                            <input type="text" placeholder="Enter phone number" class="form-control" id="phone_number" name="phone_number">
                            <div class="invalid-feedback" style="display: none;">Please enter a valid phone number.</div>
                        </div>

                        <div class="form-group">
                            <label for="message-text" class="control-label">@lang('app.message'):</label>
                            <textarea class="form-control" placeholder="Write message" id="message" name="message"></textarea>
                            <div class="invalid-feedback" style="display: none;">Please enter your message.</div>
                        </div>


                        <p class="terms">
                            By clicking “Send” below you are agreeing to the 1-800Realestate.com
                            <a class="fw-500" href="{{ url('/page/terms-and-conditions') }}" style="color: #2A4089;">Terms of Use</a>
                            and
                            <a class="fw-500" href="{{ url('/page/privacy-policy') }}" style="color: #2A4089;">Privacy Policy</a>.
                        </p>

                        <div>
                            <input type="hidden" name="agent_id" value="{{ $user->id }}" />
                            <button type="submit" class="btn btn-primary" id="reply_by_email_btn">@lang('app.send_email')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('page-js')

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

    <script>
        console.log("jQuery version (inside modal):", $.fn.jquery);
        console.log("Validate plugin available?", typeof $.fn.validate);
        console.log("Validator object?", typeof $.validator);
    </script>

    <script>
        $(function(){
            $(".save_as_favorite").click(function(){
                var selector = $(this);
                var id = selector.data('id');

                $.ajax({
                    type: 'POST',
                    url: '{{ route('save_user_as_favorite') }}',
                    data: {
                        id: id,
                        action: 'add',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            selector.html(data.msg);
                        } else {
                            if (data.redirect_url) {
                                location.href = data.redirect_url;
                            }
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 419) {
                            // CSRF token mismatch or session expired
                            window.location.href = '{{ route('login') }}';
                        }
                    }
                });
            });
        });
    </script>

    <script>
        function ensureValidatorAndShowModal(scripts, callback) {
            if (typeof $.validator !== 'undefined' && typeof $.validator.addMethod === 'function') {
                callback(scripts);
            } else {
                $.getScript("https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js")
                    .done(function () {
                        console.log("✅ Validator reloaded");
                        callback(scripts);
                    })
                    .fail(function () {
                        console.error("❌ Failed to load jQuery Validate");
                    });
            }
        }

        $(document).ready(function () {
            $('.agent-modal').click(function () {
                const id = $(this).data('id');

                $.ajax({
                    url: '/shareagent/' + id,
                    type: 'GET',
                    success: function (response) {
                        // 🔹 Extract scripts from response
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = response;
                        const scriptTags = tempDiv.querySelectorAll('script');
                        const scriptContents = [];
                        scriptTags.forEach(script => {
                            if (script.innerText.trim()) {
                                scriptContents.push(script.innerText);
                            }
                        });

                        // 🔹 Remove scripts from response before injecting HTML
                        const htmlOnly = response.replace(/<script[\s\S]*?<\/script>/gi, '');

                        // 🔹 Inject content
                        $('#agentModalContent').html(htmlOnly);

                        // 🔹 Ensure validator is ready and then run modal scripts
                        ensureValidatorAndShowModal(scriptContents, function (scripts) {
                            // Run modal's inline script
                            scripts.forEach(function (code) {
                                try {
                                    new Function(code)();
                                } catch (e) {
                                    console.error("❌ Modal inline script error:", e);
                                }
                            });

                            // Finally, show the modal
                            $('#shareAgentModal').modal('show');
                            $('#shareAgentModal').addClass('in show').css('display', 'block');
                        });
                    },
                    error: function (xhr) {
                        console.error('❌ AJAX error loading modal:', xhr.responseText);
                    }
                });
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

                    if (!videoUrl || $slide.hasClass("video-prepared")) return;

                    $slide.addClass("video-prepared video-slide");

                    let contentHtml = '';
                    if (/youtube\.com|youtu\.be/.test(videoUrl)) {
                        // For YouTube: Use thumbnail
                        const thumb = getVideoThumbnail(videoUrl);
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
                       // For others: Direct iframe
                       const iframe = getIframeOnVideoUrl(videoUrl);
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
                        // For others: Direct iframe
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
                    
                    const titleClass = videoTitle ? 'has-video-title' : 'no-video-title';

                    $slide.html(`
                        <div class="slide-title ${titleClass}">
                            <h3>${videoTitle || ''}</h3>
                        </div>
                        <div class="slide-content">
                            ${contentHtml}
                        </div>
                    `);
                });

                $(document).on('click', '.video-thumbnail, .play-button-overlay', function () {
                    const videoUrl = $(this).data('video-url');
                    if (!videoUrl) return;
                    if (/facebook\.com/.test(videoUrl) || /tiktok\.com/.test(videoUrl) || /instagram\.com/.test(videoUrl)) return;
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
                    }, 3000);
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

                function getIframeOnVideoUrl(videoUrl, autoplay = true) {
                    let iframe = "";
                    const autoplayParam = autoplay ? "1" : "0";

                    if (/youtube\.com|youtu\.be/.test(videoUrl)) {
                        let match = videoUrl.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&"'>]+)/);
                        if (match && match[1]) {
                            iframe = `<iframe width="100%" height="100%" src="https://www.youtube.com/embed/${match[1]}?autoplay=${autoplayParam}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
                        }
                    } else if (/vimeo/.test(videoUrl)) {
                        let match = videoUrl.match(/vimeo\.com\/(?:video\/)?(\d+)/);
                        if (match && match[1]) {
                            iframe = `<iframe width="100%" height="100%" src="https://player.vimeo.com/video/${match[1]}" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>`;
                        }
                    } else if (/instagram\.com/.test(videoUrl)) {
                        // Show a thumbnail with play icon, open video URL in new tab
                        iframe = `
                            <div class="facebook-thumb" onclick="window.open('${videoUrl}', '_blank')" style="cursor: pointer; position: relative; width: 100%; height: 100%; padding-top: 56.25%; background-color: #000;">
                                <img src="{{ asset('assets/img/instagram-thumb.jpg') }}" alt="Tiktok Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;"> 
                            </div>
                        `;
                    } else if (/tiktok\.com/.test(videoUrl)) {
                        // Show a thumbnail with play icon, open video URL in new tab
                        iframe = `
                            <div class="facebook-thumb" onclick="window.open('${videoUrl}', '_blank')" style="cursor: pointer; position: relative; width: 100%; height: 100%; padding-top: 56.25%; background-color: #000;">
                                <img src="{{ asset('assets/img/tiktok-thumb.jpg') }}" alt="Tiktok Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;"> 
                            </div>
                        `;
                    } else if (/facebook\.com/.test(videoUrl)) {
                        // Show a thumbnail with play icon, open video URL in new tab
                        iframe = `
                            <div class="facebook-thumb" onclick="window.open('${videoUrl}', '_blank')" style="cursor: pointer; position: relative; width: 100%; height: 100%; padding-top: 56.25%; background-color: #000;">
                                <img src="{{ asset('assets/img/facebook-thumb.jpg') }}" alt="Facebook Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;"> 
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
                    $("body").addClass("no-scroll");
                    stopAutoplay();
                });

                // Optional: if image slides should open too
                $slides.not(".video-slide").click(function() {
                    lightboxIndex = $(this).index();
                    updateLightbox();
                    $lightbox.fadeIn();
                    $("body").addClass("no-scroll");
                    stopAutoplay();
                });

                $lightbox.find(".lightbox-close").click(() => {
                    $lightbox.fadeOut();
                    $("body").removeClass("no-scroll");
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
                        $("body").removeClass("no-scroll");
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


    <script>
        $(document).ready(function() {
            $(".main-content").addClass("active"); // Show main content by default

            $(".tabs-list").click(function(e) {
                e.preventDefault();

                $(".tab-content-wrapper > div").removeClass("active"); // Hide all contents
                $(".tabs li").removeClass("opened");

                var target = $(this).data("target"); // Get target class
                $(target).addClass("active"); // Show selected content
                $(this).parent("li").addClass("opened");
                $(".back-to-main").removeClass('hide');
                applyEqualHeight();
            });

            // Handle "back-to-main" click
            $(".back-to-main").click(function(e) {
                e.preventDefault();

                $(".tab-content-wrapper > div").removeClass("active"); // Hide all contents
                $(".tabs li").removeClass("opened"); // Remove opened class from tabs
                $(".main-content").addClass("active"); // Activate main content
                $(".back-to-main").addClass('hide');
                applyEqualHeight();
            });

            // Also trigger it on window resize for responsiveness
            $(window).on("resize", function() {
                applyEqualHeight();
            });

            // Initial height adjustment
            applyEqualHeight();
        });
    </script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

    <script>
        // Auto-format phone number on input: 1-888-888-8888
        $('#phone_number').on('input', function () {
            let input = $(this).val().replace(/\D/g, ''); // Remove non-digits

            // Ensure '1' prefix
            if (!input.startsWith('1')) {
                input = '1' + input;
            }

            // Limit to 11 digits (1 + 10-digit number)
            input = input.substring(0, 11);

            let formatted = input;

            if (input.length > 1) {
                formatted = input.substring(0, 1); // '1'
            }
            if (input.length > 4) {
                formatted += '-' + input.substring(1, 4);
            } else if (input.length > 1) {
                formatted += '-' + input.substring(1);
            }

            if (input.length > 7) {
                formatted += '-' + input.substring(4, 7);
            } else if (input.length > 4) {
                formatted += '-' + input.substring(4);
            }

            if (input.length > 10) {
                formatted += '-' + input.substring(7, 11);
            } else if (input.length > 7) {
                formatted += '-' + input.substring(7);
            }

            $(this).val(formatted);
        });

        // Recommended safer way to bind modal open
        $(document).on('click', '#reply_by_email_btn', function () {
            alert(1);
            $('#replyByEmail').modal('show');
        });

        // Form submission with validation
        $('#replyByEmailForm').submit(function (e) {
            e.preventDefault();

            const form = $(this);
            form.find('.form-control').removeClass('is-invalid');
            form.find('.invalid-feedback').hide();

            let isValid = true;

            const name = $('#name').val().trim();
            const email = $('#email').val().trim();
            const phone = $('#phone_number').val().trim();
            const message = $('#message').val().trim();

            const phoneRegex = /^1-\d{3}-\d{3}-\d{4}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!name) {
                $('#name').addClass('is-invalid').next('.invalid-feedback').show();
                isValid = false;
            }

            if (!email || !emailRegex.test(email)) {
                $('#email').addClass('is-invalid').next('.invalid-feedback').show();
                isValid = false;
            }

            if (!phone || !phoneRegex.test(phone)) {
                $('#phone_number').addClass('is-invalid').next('.invalid-feedback').show();
                isValid = false;
            }

            if (!message) {
                $('#message').addClass('is-invalid').next('.invalid-feedback').show();
                isValid = false;
            }

            if (!isValid) return;

            $('#loadingOverlay').show();

            $.ajax({
                type: 'POST',
                url: '{{ route('reply_by_email_post') }}',
                data: form.serialize(),
                success: function (data) {
                    $('#loadingOverlay').hide();
                    if (data.status == 1) {
                        toastr.success(data.msg, '@lang('app.success')', toastr_options);
                        form[0].reset();
                        $('#replyByEmail').modal('hide');
                    } else {
                        toastr.error(data.msg, '@lang('app.error')', toastr_options);
                    }
                },
                error: function (xhr) {
                    $('#loadingOverlay').hide();
                    if (xhr.status === 419) {
                        toastr.error('@lang('app.session_expired')', '@lang('app.error')', toastr_options);
                    } else if (xhr.status === 401) {
                        toastr.error('@lang('app.unauthorized_action')', '@lang('app.error')', toastr_options);
                    } else {
                        toastr.error('@lang('app.something_went_wrong')', '@lang('app.error')', toastr_options);
                    }
                    $('#replyByEmail').modal('hide');
                }
            });
        });

        // Reset modal on show/hide
        $('#replyByEmail').on('show.bs.modal', function () {
            const form = $('#replyByEmailForm');
            form[0].reset();
            form.find('.form-control').removeClass('is-invalid');
            form.find('.invalid-feedback').hide();
        });

        // $('#replyByEmail').on('hidden.bs.modal', function () {
        //     $(this).removeData('bs.modal');
        // });

        // Read More toggle visibility
        document.addEventListener("DOMContentLoaded", function () {
            const textBlock = document.getElementById("read-more-text");
            const readMoreLink = document.getElementById("readMore");
            if (textBlock && textBlock.scrollHeight > textBlock.clientHeight) {
                readMoreLink.style.display = "block";
            }
        });

        // Toggle Read More text
        function expandText(event) {
            event.preventDefault();
            const textBlock = document.getElementById("read-more-text");
            const link = document.getElementById("readMore");

            textBlock.classList.toggle("expanded");
            link.textContent = textBlock.classList.contains("expanded") ? "Read less" : "Read more";
        }
    </script>



    <script>
        $(document).ready(function() {
            $('.agent-video-container a[target="_blank"]').each(function() {
                const href = $(this).attr('href');
                if (href && (href.includes('tiktok.com') || href.includes('instagram.com'))) {
                    $(this).addClass('other-videos');
                }
            });
        });
        $('.agent-video-container .video-cover').on('click', function() {
            const $cover = $(this);
            const $container = $cover.closest('.agent-video-container');
            const $iframe = $container.find('iframe');
            const $link = $container.find('a[target="_blank"]'); // for IG/TikTok fallback links

            if ($iframe.length) {
                const currentSrc = $iframe.attr('src');
                let newSrc = currentSrc;

                if (currentSrc.includes('youtube.com') || currentSrc.includes('youtu.be')) {
                    const match = currentSrc.match(/embed\/([^?&]+)/);
                    const videoId = match ? match[1] : null;

                    if (videoId) {
                        newSrc = `https://www.youtube.com/embed/${videoId}?autoplay=1&enablejsapi=1`;
                        $iframe.attr('src', newSrc).show();
                    }
                } else if (currentSrc.includes('vimeo.com')) {
                    newSrc = currentSrc.includes('?') ? `${currentSrc}&autoplay=1` : `${currentSrc}?autoplay=1`;
                    $iframe.attr('src', newSrc).show();
                }

                $cover.hide();
            } else if ($link.length) {
                // For TikTok or Instagram
                $link.addClass('other-videos'); // add the class to the link
                window.open($link.attr('href'), '_blank'); // open in new tab
            }
        });

        $('#ratingForm').on('submit', function(e) {
            var isRatingSelected = $('input[name="rating"]:checked').length > 0;
            var title = $('input[name="title"]').val().trim();
            var hasError = false;

            if (!isRatingSelected) {
                $('#ratingError').text('Please select a rating.');
                hasError = true;
            } else {
                $('#ratingError').text('');
            }

            if (title === '') {
                $('#titleError').text('Please enter a title.');
                hasError = true;
            } else {
                $('#titleError').text('');
            }

            if (hasError) {
                e.preventDefault(); // Prevent submission if there are errors
            }
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#loadMore').on('click', function () {
                let $btn = $(this);
                let offset = $btn.attr('data-offset');
                let userId = $btn.attr('data-user');
    
                $.ajax({
                    url: '/load-more-ratings',
                    type: 'GET',
                    data: { offset: offset, user_id: userId },
                    success: function (response) {
                        $('#ratings-container').append(response.html);
    
                        if (response.hasMore) {
                            $btn.attr('data-offset', response.nextOffset);
                        } else {
                            $btn.css('visibility', 'hidden');
                        }
                    }
                });
            });
        });
        $(document).ready(function () {
            function markLightboxIfInstagram(node) {
                const $node = $(node);
                const src = $node.attr('src') || '';
                if (src.includes('instagram.com')) {
                    const $lightbox = $node.closest('.lightbox-content');
                    if ($lightbox.length && !$lightbox.hasClass('instagram-wrapper')) {
                        $lightbox.addClass('instagram-wrapper');
                        console.log('✅ .instagram-wrapper added to .lightbox-content');
                    }
                }
            }

            const observer = new MutationObserver((mutationsList) => {
                mutationsList.forEach((mutation) => {
                    mutation.addedNodes.forEach((node) => {
                        if (node.nodeType === 1) {
                            
                            if (node.tagName === 'IFRAME') {
                                markLightboxIfInstagram(node);
                            }

                            const iframes = node.querySelectorAll?.('iframe') || [];
                            iframes.forEach((iframe) => {
                                markLightboxIfInstagram(iframe);
                            });
                        }
                    });
                });
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true,
            });
        });
    </script>
@endsection
