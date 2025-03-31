@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <style>
        /* --- Banner Slider --- */
 .custom-banner-slider-container{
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
    .slide .slide-title{
        color: #2A4089;
font-size: 32px;
font-style: normal;
font-weight: 600;
line-height: 32px;
padding: 10px;
    }
    .slide .sold{
        position: absolute;
        top: 16px;
        left: 13px;
        width: 90px;
    }
.slide .property-price{
    position: absolute;
    width: 210px;
    bottom: 0;
    right: 0;
    padding: 10px 14px;
    color: #FFF;
}
.slide .property-price .prop-address{
text-align: right;
font-size: 20px;
font-style: normal;
font-weight: 400;
line-height: 24px;
border-bottom: 2px solid #ffffff;
margin-bottom: 8px;
}
.slide .property-price p{

text-align: right;
font-size: 16px;
font-style: normal;
font-weight: 500;
line-height: 16px;
}
.slide .property-price .price{
    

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

    .lightbox-custom .video-thumbnail{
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
        </style>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection 

@section('main')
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
                                <li><a class="tabs-list" data-target=".tab-content1" href="#">Sold Listings</a></li>
                                <li><a class="tabs-list" data-target=".tab-content2" href="#">Helpful Videos</a></li>
                                <li><a class="tabs-list" data-target=".tab-content3" href="#">Specialties</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content-wrapper">
                <div class="main-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-7 text-center">
                                <video width="560px" poster="{{ asset('assets/images/profile-avatar.svg') }}">
                                    <source src="video.mp4" type="video/mp4">
                                    <source src="video.webm" type="video/webm">
                                </video>
                            </div>
                            <div class="col-md-5">
                                <div class="firm-details">
                                    <div class="firm-top">
                                        <div class="firm-logo">
                                            <img src="{{ asset('assets/images/profile-avatar.svg') }}" alt="logo">
                                        </div>
                                        <div class="firm-rating">
                                            <img src="{{ asset('assets/img/stars.png') }}" alt="stars">
                                            31 Reviews
                                        </div>
                                    </div>
                                    <div class="firm-address">
                                        <p>Lenox Realty Group</p>
                                        <p>380 Broadway, Providence, RI</p>
                                        <p><img src="{{ asset('assets/img/phone.svg') }}" alt="Phone"> <a href="Tel: 781-974-4117">781-974-4117</a></p>
                                        <p><img src="{{ asset('assets/img/globe.svg') }}" alt="website"> <a href="#">LenoxManagement.com</a></p>
                                        <div class="firm-social-media">
                                            <a href="#"><img src="{{ asset('assets/img/fb.svg') }}" alt="facebook"></a>
                                            <a href="#"><img src="{{ asset('assets/img/instagram.svg') }}" alt="Instagram"></a>
                                            <a href="#"><img src="{{ asset('assets/img/linkedin.svg') }}" alt="Linkedin"></a>
                                        </div>
                                    </div>
                                    <div class="firm-bottom">
                                        <button type="submit" class="btn btn-primary btn-block btn-dark-blue mt-4" id="calchomenote">Email Me</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-content1">
                    <div class="custom-banner-slider-container">
                        <button class="slide-prev">&#10094;</button>
                        <div class="banner-slider-wrapper">
                        <div class="banner-slider">
                            <div class="slide">
                                <img src="{{ asset('assets/img/image 12.jpg') }}" alt="Image 1">
                                <img class="sold" src="{{ asset('assets/img/sold.svg') }}" alt="">
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div>
                            </div>
                            <div class="slide">
                                <img src="{{ asset('assets/img/image 13.jpg') }}" alt="Image 2">
                                <img class="sold" src="{{ asset('assets/img/sold.svg') }}" alt="">
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div>
                            </div>
                            <div class="slide">
                                <img src="{{ asset('assets/img/image 14.jpg') }}" alt="Image 3">
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
                            <div class="slide">
                                <img src="{{ asset('assets/img/image 12.jpg') }}" alt="Image 1">
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
                            <div class="slide">
                                <img src="{{ asset('assets/img/image 13.jpg') }}" alt="Image 2">
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
                            <div class="slide">
                                <img src="{{ asset('assets/img/image 14.jpg') }}" alt="Image 3">
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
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
                </div>
                <div class="tab-content2">
                    <div class="custom-banner-slider-container">
                        <button class="slide-prev">&#10094;</button>
                        <div class="banner-slider-wrapper">
                        <div class="banner-slider">
                            <div class="slide">
                                <div class="slide-title">
                                    <h3>Biggest mistakes investors can make</h3>
                                </div>
                                <div class="slide">
                                    <iframe src="https://www.youtube.com/embed/rwxRoYzwkyM?si=lCROYxcI-QsycI9N" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div>
                            </div>
                            <div class="slide">
                                <div class="slide-title">
                                    <h3>How to hire the right contractors</h3>
                                </div>
                                <div class="slide">
                                    <iframe src="https://www.youtube.com/embed/rwxRoYzwkyM?si=lCROYxcI-QsycI9N" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div>
                            </div>
                            <div class="slide">
                                <div class="slide-title">
                                    <h3>When’s the best time to sell?</h3>
                                </div>
                                <div class="slide">
                                    <iframe src="https://www.youtube.com/embed/rwxRoYzwkyM?si=lCROYxcI-QsycI9N" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
                            <div class="slide">
                                <div class="slide-title">
                                    <h3>Biggest mistakes investors can make</h3>
                                </div>
                                <div class="slide">
                                    <iframe src="https://www.youtube.com/embed/rwxRoYzwkyM?si=lCROYxcI-QsycI9N" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
                            <div class="slide">
                                <div class="slide-title">
                                    <h3>How to hire the right contractors</h3>
                                </div>
                                <div class="slide">
                                    <iframe src="https://www.youtube.com/embed/rwxRoYzwkyM?si=lCROYxcI-QsycI9N" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
                            <div class="slide">
                                <div class="slide-title">
                                    <h3>Biggest mistakes investors can make</h3>
                                </div>
                                <div class="slide">
                                    <iframe src="https://www.youtube.com/embed/rwxRoYzwkyM?si=lCROYxcI-QsycI9N" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="property-price">
                                    <div class="prop-address">108 Hillside Ave, Providence, RI</div>
                                    <p>Assisted Seller</p>
                                    <div class="price">$899,000</div>
                                </div></div>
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
                </div>
                <div class="tab-content3">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="agent-specialties">
                                    <div class="specialties-top">
                                        <div class="specility-primary-details">
                                            <div class="education">
                                                <h3 class="speciality-title">
                                                    Education
                                                </h3>
                                                <p>BS Physiology UMass Boston</p>
                                            </div>
                                            <div class="speciality-basic-details">
                                                <h3 class="speciality-title">
                                                    Specialties</h3>
                                                    <div class="list-container">
                                                        <div class="list-item w-100">Certified Commercial Broker</div>
                                                        <div class="list-item w-100">First Time Home Buyer Specialist</div>
                                                        <div class="list-item w-100">Certified VA Broker</div>
                                                    </div>
                                                
                                            </div>
                                        </div>
                                        <div class="agent-image">
                                            <img src="{{ asset('assets/images/profile-avatar.svg') }}" alt="user image">
                                        </div>
                                    </div>
                                    <div class="speciality-bottom">
                                        <div class="speciality-basic-details">
                                            <h3 class="speciality-title">
                                                Primary Areas</h3>
                                                <div class="list-container">
                                                    <div class="list-item">Warwick</div>
                                                    <div class="list-item">Warren</div>
                                                    <div class="list-item">E. Greenwich</div>
                                                    <div class="list-item">Newport</div>
                                                    <div class="list-item">Providence</div>
                                                    <div class="list-item">Narragansett</div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="firm-details">
                                    <div class="firm-top">
                                        <div class="firm-logo">
                                            <img src="{{ asset('assets/images/profile-avatar.svg') }}" alt="logo">
                                        </div>
                                        <div class="firm-rating">
                                            <img src="{{ asset('assets/img/stars.png') }}" alt="stars">
                                            31 Reviews
                                        </div>
                                    </div>
                                    <div class="firm-address">
                                        <p>Lenox Realty Group</p>
                                        <p>380 Broadway, Providence, RI</p>
                                        <p><img src="{{ asset('assets/img/phone.svg') }}" alt="Phone"> <a href="Tel: 781-974-4117">781-974-4117</a></p>
                                        <p><img src="{{ asset('assets/img/globe.svg') }}" alt="website"> <a href="#">LenoxManagement.com</a></p>
                                        <div class="firm-social-media">
                                            <a href="#"><img src="{{ asset('assets/img/fb.svg') }}" alt="facebook"></a>
                                            <a href="#"><img src="{{ asset('assets/img/instagram.svg') }}" alt="Instagram"></a>
                                            <a href="#"><img src="{{ asset('assets/img/linkedin.svg') }}" alt="Linkedin"></a>
                                        </div>
                                    </div>
                                    <div class="firm-bottom">
                                        <button type="submit" class="btn btn-primary btn-block btn-dark-blue mt-4" id="calchomenote">Email Me</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="professional-bottom-section">
            <div class="container">
                <div class="agent-details">
                    <div class="img-container">
                        <div class="owner-image">
                            <img src="{{ asset('assets/images/profile-avatar.svg') }}" alt="user image">
                        </div>
                        <div class="owner-company">
                                                                                        <img src="{{ asset('assets/images/profile-avatar.svg') }}" alt="logo">
                                                                                </div>
                    </div>
                    <div class="agent-section-container">
                        <div class="agent-section w-100">
                            <div class="dflex">
                                    <h4>Omar  Valerio</h4>
                                    <p>C21 Providence</p>
                                    <p>781-974-4117</p>
                                </div>
                            </div>
                        <div class="prop-detail-boxes">
                            <div class="prop-detail-box w-100">
                                License # 123455
                            </div>
                            <div class="prop-detail-box w-100">
                                15 Years Experience
                            </div>
                        </div>
                    </div>
                    
                </div>
                <p>Licensed In MA & RI, Originally from Boston, Gabe started buying multi-family properties in Providence in the late 90’s while working at AT&T as a web hosting specialist. In 2001 when the dot com boom turned to bust, he decided to give real estate sales a try as a full time job and moved to Providence where he has been successfully helping clients ever since. Gabe has built his reputation on long lasting relationships and trust. Being in the business as an owner, property manager and broker for over 25 years he has a wealth of knowledge and has experience in all aspects of the business. He and his wife have successfully <a href="#" id="readMore" >Read more</a></p>
            </div>            
        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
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
             <div class="play-button"><img src="play-button.svg" alt="Play Button" /></div>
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
     
       // Extract YouTube Video ID
       function getYouTubeId(url) {
         let match = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
         return match ? match[1] : null;
       }
     });
     
       </script>
    <script>
    $(document).ready(function () {
    $(".main-content").addClass("active"); // Show main content by default

    $(".tabs-list").click(function (e) {
        e.preventDefault();

        $(".tab-content-wrapper > div").removeClass("active"); // Hide all contents
        $(".tabs li").removeClass("opened");

        var target = $(this).data("target"); // Get target class
        $(target).addClass("active"); // Show selected content
        $(this).parent("li").addClass("opened");
    });

    // Handle "back-to-main" click
    $(".back-to-main").click(function (e) {
        e.preventDefault();

        $(".tab-content-wrapper > div").removeClass("active"); // Hide all contents
        $(".tabs li").removeClass("opened"); // Remove opened class from tabs
        $(".main-content").addClass("active"); // Activate main content
    });
});
</script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection
