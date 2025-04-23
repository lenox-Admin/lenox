@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <style>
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

        .slide .slide-title {
            color: #2A4089;
            font-size: 32px;
            font-style: normal;
            font-weight: 600;
            line-height: 32px;
            padding: 10px;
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
            right: 0;
            padding: 10px 14px;
            color: #FFF;
        }

        .slide .property-price .prop-address {
            text-align: right;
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

            text-align: right;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 16px;
        }

        .slide .property-price .price {


            text-align: right;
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
            z-index: 200;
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

        .lightbox-custom img,
        .lightbox-custom video {
            width: 100%;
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
                                    $iframe = getIframeOnVideoUrl($user->video);
                                @endphp
                                <div class="video-cover">
                                    <div class="cover-main">
                                        <img src="{{ $user->get_photo() }}" alt="">
                                    </div>
                                    @if ($iframe)
                                        <div class="play-button"><img src="{{ asset('assets/img/play-button.svg') }}"
                                                alt="play button"></div>
                                    @endif
                                </div>
                                {!! $iframe !!}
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
                                        <p>{{ ucwords($user->company) }}</p>
                                        <p>{{ formatPhoneNumber($user->mobile) }}</p>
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
                <p id="read-more-text">{!! $description !!}</p>
                <a href="#" id="readMore" onclick="expandText(event)" style="display: none;">Read more</a>
            </div>
        </div>
        <section class="light-blue-bg mt-100 rating-section">
            <div class ="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>{{ ucwords($user->first_name) }}'s Reviews</h2>
                        <div class="row">
                            <div class="col-md-7 left-pane">
                                <div class="rating-top">
                                    <p>Ratings</p>
                                    <div class="rating-star" style="color:#0DB3C5;">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p><i>2 votes</i></p>
                                </div>
                                <div class="votes-list">
                                    <div class="d-flex votes">
                                        <div class="number">1</div>
                                        <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                            pharetra risus ut sollicitudin interdum.</div>
                                    </div>
                                    <div class="d-flex votes">
                                        <div class="number">2</div>
                                        <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                            pharetra risus ut sollicitudin interdum.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="white-box">
                                    <p>Not logged in.</p>
                                    <p>Please <a href="{{ route('login') }}">login</a> to write a review.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="light-blue-bg mt-100 rating-section">
            <div class ="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>{{ ucwords($user->first_name) }}'s Reviews</h2>
                        <div class="row">
                            <div class="col-md-7 left-pane">
                                <div class="rating-top">
                                    <p>Ratings</p>
                                    <div class="rating-star">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p><i>0 votes</i></p>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="white-box">
                                    <p>Not logged in.</p>
                                    <p>Please <a href="{{ route('login') }}">login</a> to write a review.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="light-blue-bg mt-100 rating-section">
            <div class ="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>{{ ucwords($user->first_name) }}'s Reviews</h2>
                        <div class="row">
                            <div class="col-md-7 left-pane">
                                <div class="rating-top">
                                    <p>Ratings</p>
                                    <div class="rating-star" style="color:#0DB3C5;">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p><i>2 votes</i></p>
                                </div>
                                <div class="votes-list">
                                    <div class="d-flex votes">
                                        <div class="number">1</div>
                                        <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                            pharetra risus ut sollicitudin interdum.</div>
                                    </div>
                                    <div class="d-flex votes">
                                        <div class="number">2</div>
                                        <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                            pharetra risus ut sollicitudin interdum.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="white-box">
                                    <div class="rating-form">
                                        <h3>Leave a review for {{ $user->first_name }}</h3>
                                        <form action="{{ route('set-rating') }}" method="POST">
                                            <p>Your rating:</p>
                                            <fieldset class="rating">
                                                <input type="radio" id="star5" name="rating"
                                                    value="5" /><label class = "full" for="star5"
                                                    title="Awesome - 5 stars"></label>
                                                <input type="radio" id="star4half" name="rating"
                                                    value="4 and a half" /><label class="half" for="star4half"
                                                    title="Pretty good - 4.5 stars"></label>
                                                <input type="radio" id="star4" name="rating"
                                                    value="4" /><label class = "full" for="star4"
                                                    title="Pretty good - 4 stars"></label>
                                                <input type="radio" id="star3half" name="rating"
                                                    value="3 and a half" /><label class="half" for="star3half"
                                                    title="Meh - 3.5 stars"></label>
                                                <input type="radio" id="star3" name="rating"
                                                    value="3" /><label class = "full" for="star3"
                                                    title="Meh - 3 stars"></label>
                                                <input type="radio" id="star2half" name="rating"
                                                    value="2 and a half" /><label class="half" for="star2half"
                                                    title="Kinda bad - 2.5 stars"></label>
                                                <input type="radio" id="star2" name="rating"
                                                    value="2" /><label class = "full" for="star2"
                                                    title="Kinda bad - 2 stars"></label>
                                                <input type="radio" id="star1half" name="rating"
                                                    value="1 and a half" /><label class="half" for="star1half"
                                                    title="Meh - 1.5 stars"></label>
                                                <input type="radio" id="star1" name="rating"
                                                    value="1" /><label class = "full" for="star1"
                                                    title="Sucks big time - 1 star"></label>
                                                <input type="radio" id="starhalf" name="rating"
                                                    value="half" /><label class="half" for="starhalf"
                                                    title="Sucks big time - 0.5 stars"></label>
                                            </fieldset>
                                            <br>
                                            <p class="comment">
                                                Comment (optional):
                                            </p>
                                            <textarea rows="8" name="comment"></textarea>
                                            <input class="btn btn-primary" type="submit" value="Submit" />
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="light-blue-bg mt-100 rating-section">
            <div class ="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>{{ ucwords($user->first_name) }}'s Reviews</h2>
                        <div class="row">
                            <div class="col-md-7 left-pane">
                                <div class="rating-top">
                                    <p>Ratings</p>
                                    <div class="rating-star" style="color:#0DB3C5;">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p><i>2 votes</i></p>
                                </div>
                                <div class="votes-list">
                                    <div class="d-flex votes">
                                        <div class="number">1</div>
                                        <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                            pharetra risus ut sollicitudin interdum.</div>
                                    </div>
                                    <div class="d-flex votes">
                                        <div class="number">2</div>
                                        <div class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                            pharetra risus ut sollicitudin interdum.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="white-box">
                                    <p>Already Voted</p>
                                    <p class="thank-you">Thank You!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade contact-agent w-75" id="replyByEmail" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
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
                    {!! Form::open(['id' => 'replyByEmailForm']) !!}
                    <div class="d-flex rowfirst">
                        <div class="form-group">
                            <label for="name" class="control-label">@lang('app.name'):</label>
                            <input type="text" placeholder="Enter Name" class="form-control" id="name" name="name"
                                data-validation="required">
                        </div>
    
                        <div class="form-group">
                            <label for="email" class="control-label">@lang('app.email'):</label>
                            <input type="text" placeholder="Enter email" class="form-control" id="email" name="email">
                        </div>
    
                        <div class="form-group">
                            <label for="phone_number" class="control-label">@lang('app.phone_number'):</label>
                            <input type="text" placeholder="Enter phone number" class="form-control"
                                id="phone_number" name="phone_number">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message-text" class="control-label">@lang('app.message'):</label>
                        <textarea class="form-control" placeholder="Write message" id="message" name="message"></textarea>
                    </div>

                    <p class="terms">By clicking “Send” below you are agreeing to the 1-800Realestate.com <a
                            href="{{ url('/page/terms-and-conditions') }}"
                            style="color: #2A4089; text-decoration: none;">Terms of Use</a> and <a
                            href="{{ url('/page/privacy-policy') }}" style="color: #2A4089; text-decoration: none;">Privacy
                            Policy</a>. </p>

                    <div>
                        <input type="hidden" name="agent_id" value="{{ $user->id }}" />
                        <button type="submit" class="btn btn-primary" id="reply_by_email_btn">@lang('app.send_email')</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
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

                // ✅ Enhance each slide that contains video
                $slides.each(function() {
                    let $slide = $(this);
                    let videoUrl = $slide.data("video-url");
                    let videoTitle = $slide.data("video-title");
                    if (videoUrl && !$slide.hasClass("video-prepared")) {
                        let thumb = getVideoThumbnail(videoUrl);

                        // Preserve inner content like <h3>
                        let originalContent = $slide.html();
                        $slide
                            .addClass("video-prepared video-slide")
                            .html(`
                    <div class="slide-title">
                        <h3>${videoTitle}</h3>
                    </div>
                    <div class="video-wrapper">
                        <div class="video-thumbnail" data-video-url="${videoUrl}">
                            <img src="${thumb}" alt="Video Thumbnail">
                            <div class="play-button">
                                <img src="{{ asset('assets/img/play-button.svg') }}" alt="Play" />
                            </div>
                        </div>
                    </div>
                `);
                    }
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

                function getIframeOnVideoUrl(videoUrl) {
                    let iframe = "";
                    if (/youtube\.com|youtu\.be/.test(videoUrl)) {
                        let match = videoUrl.match(
                            /(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&"'>]+)/);
                        if (match && match[1]) {
                            iframe =
                                `<iframe width="100%" height="100%" src="https://www.youtube.com/embed/${match[1]}?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
                        }
                    } else if (/vimeo/.test(videoUrl)) {
                        let match = videoUrl.match(/vimeo\.com\/(?:video\/)?(\d+)/);
                        if (match && match[1]) {
                            iframe =
                                `<iframe width="100%" height="100%" src="https://player.vimeo.com/video/${match[1]}?autoplay=1" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>`;
                        }
                    }
                    return iframe;
                }

                function updateLightbox() {
                    let $currentSlide = $slides.eq(lightboxIndex);
                    let videoUrl = $currentSlide.data("video-url") || $currentSlide.find(".video-thumbnail")
                        .data("video-url");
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
        $('#replyByEmailForm').submit(function(e) {
            e.preventDefault();
            var reply_email_form_data = $(this).serialize();

            $('#loadingOverlay').show();
            $.ajax({
                type: 'POST',
                url: '{{ route('reply_by_email_post') }}',
                data: reply_email_form_data,
                success: function(data) {
                    if (data.status == 1) {
                        toastr.success(data.msg, '@lang('app.success')', toastr_options);
                    } else {
                        toastr.error(data.msg, '@lang('app.error')', toastr_options);
                    }
                    $('#replyByEmail').modal('hide');
                    $('#loadingOverlay').hide();
                }
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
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
    </script>
@endsection
