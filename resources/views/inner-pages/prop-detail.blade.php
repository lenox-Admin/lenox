@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
@endsection

@section('main')
    <main class="innerpage innerpage-content property-details">
        <div class="custom-banner-slider-container">
            <button class="slide-prev">&#10094;</button>
            <div class="banner-slider-wrapper">
                <div class="banner-slider">
                    <div class="slide"><img src="https://picsum.photos/300/200?random=1" alt="Image 1">
                        <div class="slider-bottom">
                            <div class="property-type-details">
                                <div class="open-house">Open House: 2/12, 12-2pm</div>
                            </div>
                        </div>
                    </div>
                    <div class="slide"><img src="https://picsum.photos/300/200?random=2" alt="Image 2"></div>
                    <div class="slide"><video src="https://www.w3schools.com/html/mov_bbb.mp4" controls></video></div>
                    <div class="slide"><img src="https://picsum.photos/300/200?random=3" alt="Image 3"></div>
                    <div class="slide"><video src="https://www.w3schools.com/html/mov_bbb.mp4" controls></video></div>
                    <div class="slide"><img src="https://picsum.photos/300/200?random=4" alt="Image 4"></div>
                </div>
            </div>
            <button class="slide-next">&#10095;</button>
        </div>

        <!-- Lightbox Popup -->
        <div class="lightbox-custom">
            <span class="lightbox-close">&times;</span>

            <div class="lightbox-content">

            </div>

        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="inline-property-details">
                                <div class="property-info-left">
                                    <h3 class="property-price">
                                        $1,150,000
                                    </h3>
                                    <p class="additional-info address-info">380 Broadway, Providence, RI 02903</p>
                                </div>
                                <div class="property-info">
                                    <div class="additional-info">
                                        <div class="info-value">5</div>
                                        <p>bed</p>
                                    </div>
                                    <div class="additional-info">
                                        <div class="info-value">2</div>
                                        <p>bath</p>
                                    </div>
                                    <div class="additional-info">
                                        <div class="info-value">2000</div>
                                        <p>sq.ft.</p>
                                    </div>
                                </div>
                                <div class="prop-right-icons">
                                    <div class="folder">
                                        <img src="{{ asset('assets/img/icon-prop-folder.svg') }}" alt="Icon"
                                            class="tooltip" />
                                        <span class="tooltiptext">Save your work</span>
                                    </div>
                                    <div class="fav"><img src="{{ asset('assets/img/icon-prop-favorite.svg') }}"
                                            alt="Icon" class="tooltip" /><span class="tooltiptext">Save your
                                            favorite</span></div>
                                    <div class="location"><img src="{{ asset('assets/img/icon-prop-location_on.svg') }}"
                                            alt="Icon" class="tooltip" /><span class="tooltiptext">Save your
                                            location</span></div>
                                    <div class="share"><img src="{{ asset('assets/img/icon-prop-share.svg') }}"
                                            alt="Icon" class="tooltip" /><span class="tooltiptext">Share</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="user-details">
                                <div class="img-container">
                                    <div class="owner-image">
                                        <img src="{{ asset('assets/img/user-img.svg') }}" alt="user image">
                                    </div>
                                    <div class="owner-company">
                                        <img src="{{ asset('assets/img/logo-user.svg') }}" alt="logo">
                                    </div>
                                </div>
                                <div class="agent-section">
                                    <p>For Sale By Owner</p>
                                    <h4>Omar Valerio</h4>
                                    <p>Premier Sotheby’s</p>
                                    <p>781-974-4117</p>
                                    <button class="btn btn-small btn-primary-bordered">Contact Owner</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 prop-detail-boxes">
                            <div class="prop-detail-box w-100">Neighborhood: Federal Hill/ West Side</div>
                            <div class="prop-detail-box w-50">Built 1870</div>
                            <div class="prop-detail-box w-50"></div>
                            <div class="prop-detail-box w-50">Taxes $25,000/yr</div>
                            <div class="prop-detail-box w-50">Single Family</div>
                            <div class="prop-detail-box w-50">.6 Acres Lot</div>
                            <div class="prop-detail-box w-50">Colonial</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <p id="read-more-text">
                                Built and completed in 2017 by Horan Building Company, this stunning stone and shingled home
                                is located in a private, gated estate of Ocean Lawn, originally part of the historic and
                                exclusive Firestone Estate. Offering exceptional details in its design and millwork, Ocean
                                Lawn boasts luxurious living spaces, capturing a classic New England style with modern
                                elegance. The open floor plan lends itself to easy family living and an abundance of natural
                                light with southern exposure. A chef’s kitchen includes Rhino marble
                                <span id="dots">...</span>
                                <span id="moreText" class="hidden">Built and completed in 2017 by Horan Building Company,
                                    this stunning stone and shingled home is located in a private, gated estate of Ocean
                                    Lawn, originally part of the historic and exclusive Firestone Estate. Offering
                                    exceptional details in its design and millwork, Ocean Lawn boasts luxurious living
                                    spaces, capturing a classic New England style with modern elegance. The open floor plan
                                    lends itself to easy family living and an abundance of natural light with southern
                                    exposure. A chef’s kitchen includes Rhino marble</span>
                                <a href="#" id="readMore" onclick="expandText(event)">Read more</a>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <img class="w-100" src="{{ asset('assets/img/ma.jpg') }}" alt="map">
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-md-12 right-pane">
                            <h3>Research Your Team</h3>
                            <p class="prof-services"><a href="../brokers"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/mortgage.png" height="35px"
                                        width="35px" />&nbsp; Mortgage Professionals </a></p>
                            <p class="prof-services"><a
                                    href="https://1-800.lenoxproperty.com/home-improvement/moving-companies"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/moving-companies.png"
                                        height="35px" width="35px" />&nbsp; MOVING COMPANIES</a></p>
                            <p class="prof-services"><a href="../home-inspection-companies"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/inspectors.png" height="35px"
                                        width="35px" />&nbsp; HOME INSPECTORS</a></p>
                            <p class="prof-services"><a href="../real-estate-attorneys"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/attorneys.png" height="35px"
                                        width="35px" />&nbsp; REAL ESTATE ATTORNEYS</a></p>
                            <p class="prof-services"><a href="../home-improvement"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/contractors.png" height="35px"
                                        width="35px" />&nbsp; HOME IMPROVEMENT PROS</a></p>
                            <p class="prof-services"><a href="../insurance-agent"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/agents.png" height="35px"
                                        width="35px" />&nbsp; INSURANCE AGENTS</a></p>
                            <p class="prof-services"><a href="../open-houses"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/openhouse.png" height="35px"
                                        width="35px" />&nbsp; Property Management </a></p>
                            <p class="prof-services"><a
                                    href="https://1-800.lenoxproperty.com/real-estate-professionals"><img
                                        src="https://1-800.lenoxproperty.com/assets/images/openhouse.png" height="35px"
                                        width="35px" />&nbsp; Real Estate
                                    Professionals</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row additional-attachments-section">
                <div class="col-md-12">
                    <h3>Additional Attachments</h3>
                    <div class="attachments-list">
                        <a class="btn btn-small btn-primary-bordered" href="#">DISCLOSURES</a>
                        <a class="btn btn-small btn-primary-bordered" href="#">CONDO DOCS</a>
                        <a class="btn btn-small btn-primary-bordered" href="#">SEPTIC DESIGN PLAN</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <h3>Property Details</h3>
                    <div class="prop-detail-boxes">
                        <div class="prop-detail-box w-25">10 Rooms</div>
                        <div class="prop-detail-box w-25">4 Car Detached Garage</div>
                        <div class="prop-detail-box w-25">Gas Heat</div>
                        <div class="prop-detail-box w-25">2500 Above Grade Sq Ft</div>
                        <div class="prop-detail-box w-25">2 Levels</div>
                        <div class="prop-detail-box w-25">8 Car Parking</div>
                        <div class="prop-detail-box w-25">Electric Hot Water</div>
                        <div class="prop-detail-box w-25">800 Below Grade Sq Ft.</div>
                        <div class="prop-detail-box w-25">Partially Finished Basement</div>
                        <div class="prop-detail-box w-25">Assessment $825,000</div>
                        <div class="prop-detail-box w-25">Municipal Connected Water</div>
                        <div class="prop-detail-box w-25">No A/C</div>
                        <div class="prop-detail-box w-25">Providence County</div>
                        <div class="prop-detail-box w-25">Tax Year 2025</div>
                        <div class="prop-detail-box w-25">Municipal Connected Sewer</div>
                        <div class="prop-detail-box w-25">No Pool</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <h3 class="text-center">Neighborhood Video</h3>
                    <iframe width="100%" height="480" src="https://my.matterport.com/show/?m=3qEoVAzPwB8"
                        frameborder="0" allowfullscreen="" allow="xr-spatial-tracking"></iframe>
                </div>
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <h3 class="text-center">Virtual Tour</h3>
                    <iframe width="100%" height="480" src="https://my.matterport.com/show/?m=3qEoVAzPwB8"
                        frameborder="0" allowfullscreen="" allow="xr-spatial-tracking"></iframe>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 right-tenant-pane">
                    <h3>Mortgage Calculator</h3>
                    <p align="center">(Please Note: Amount does not include taxes or insurance)</p>
                    <div id="calculator">
                        <form id="homenote" role="form" class="well">
                            <div class="form-group"><label for="purchasePrice">Purchase Price ($)</label><input
                                    type="text" class="form-control" id="purchasePrice" value="200,000"></div>
                            <div class="<label" for="downPayment">Down Payment<input type="text" class="form-control"
                                    id="dpamount" value="20%"></div><label class="radio-inline"><input
                                    type="radio" name="dptype" id="downpercentage" value="percentage"
                                    checked="">Percent (%)</label><label class="radio-inline"><input type="radio"
                                    name="dptype" id="downlump" value="downlump">Dollars ($)</label>
                            <div class="extra-padding"></div>
                            <div class="form-group"><label for="rate">Interest Rate (%)</label><input type="text"
                                    class="form-control" id="rate" value="5.0"></div>
                            <div class="form-group"><label for="rate">Term</label><input type="text"
                                    class="form-control" id="term" value="30"></div><label
                                class="radio-inline"><input type="radio" name="termtype" id="years"
                                    value="years" checked="">Years</label><label class="radio-inline"><input
                                    type="radio" name="termtype" id="months" value="months">Months</label>
                            <div class="alert alert-success" style="display:none;" id="results"></div>
                            <div class="extra-padding"></div><button type="submit" class="btn btn-primary btn-block"
                                id="calchomenote">Calculate</button>
                        </form>
                    </div>
                    <p align="center">
                        <a href="https://1-800.lenoxproperty.com/page/mortgage-information">Click here for more mortgage
                            information.</a>
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 right-tenant-pane">
                    <h3>Contact Now</h3>
                    <form class="well contact-form" action="" id="replyByEmailForm" method="post"> <input
                            type="hidden" name="_token" value="8eEB8tqIy7EVBFGR3xwrr2jPqAlYI16TLeQcrKk8">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="name" class="control-label">Name:</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    data-validation="required">
                                <div data-lastpass-icon-root=""
                                    style="position: relative !important; height: 0px !important; width: 0px !important; float: left !important;">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="control-label">Email:</label>
                                <input type="text" class="form-control" id="email" name="email">
                            </div>

                            <div class="form-group">
                                <label for="phone_number" class="control-label">Phone number:</label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number">
                            </div>

                            <div class="form-group">
                                <label for="message-text" class="control-label">Message:</label>
                                <textarea class="form-control" id="message" name="message"></textarea>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="ad_id" value="1221">
                            <button type="button" class="btn btn-primary-bordered" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="reply_by_email_btn">Send Email</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/search-listing.js') }}"></script>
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

            // 🔥 Lightbox Functionality
            let $lightbox = $(".lightbox-custom");
            let $lightboxContent = $(".lightbox-content");
            let lightboxIndex = 0;
            $lightbox.hide();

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
        <div class="play-button"><img src="assets/img/play-button.svg" alt="play button" /></div>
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
