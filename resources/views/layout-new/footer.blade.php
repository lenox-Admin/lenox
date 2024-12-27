</div>
</div>
<!-- begin:footer -->
<footer id="footer" class="footer footer-standard pt10 pb10">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-12">
                <img class="footer-logo" src="<?php echo e(asset('assets/img/footer-logo.svg')); ?>" height="80" />
            </div>
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 footer-menu">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="title">RESIDENTIAL</div>
                        <ul>
                            <li><a href="{{ url('') }}/realestateagent">Real Estate Agents</a></li>
                            <li><a href="{{ url('') }}/buyer-information">Buyer Information</a></li>
                            <li><a href="{{ url('') }}/home-selling-tips">Seller Information</a></li>
                            <li><a href="#">Pick your team</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="title">COMMERCIAL</div>
                        <ul>
                            <li><a href="{{ url('') }}/real-estate-properties?category=commercial_rental&q=">Buy
                                    and sell properties</a></li>
                            <li><a href="{{ url('') }}/real-estate-properties?category=commercial_rental&q=">Find
                                    or Lease Properties</a></li>
                            <li><a href="{{ url('') }}/login">List your property</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="title">BUY, RENT, SELL</div>
                        <ul>
                            <li><a href="{{ url('') }}/how-it-works">How It Works</a></li>
                            <li><a href="{{ url('') }}/landlord-all-you-need-to-know">Landlord Information</a>
                            </li>
                            <li><a href="{{ url('') }}/tenant-all-you-need-to-know">Tenant Information</a></li>
                            <li><a href="{{ url('') }}/contact-us">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-dropdown-menu-box">
        <div class="container">
            <nav class="navbar navbar-custom">
                <ul class="nav navbar-nav">
                    <!-- Homes -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#homes-menu">Homes <span
                                class="caret"></span></a>
                        <div id="homes-menu" class="dropdown-menu-custom">
                            <a
                                href="{{ url('') }}/real-estate-properties?category=residential_sale&q=barrington">Barrington
                                Homes</a>
                            <a href="{{ url('') }}/real-estate-properties?category=residential_sale&q=bristol">Bristol
                                real estate</a>
                            <a
                                href="{{ url('') }}/real-estate-properties?category=residential_sale&q=burrillville">Burrillville
                                real estate</a>
                        </div>
                    </li>
                    <!-- Apartments -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#apartments-menu">Apartments <span
                                class="caret"></span></a>
                        <div id="apartments-menu" class="dropdown-menu-custom">
                            <a
                                href="{{ url('') }}/real-estate-properties?category=residential_rental&amp;q=barrington">Barrington
                                apartments for rent</a>
                            <a
                                href="{{ url('') }}/real-estate-properties?category=residential_rental&amp;q=bristol">Bristol
                                apartments for rent</a>
                            <a
                                href="{{ url('') }}/real-estate-properties?category=residential_rental&amp;q=burrillville">Burrillville
                                apartments for rent</a>
                            </a>
                        </div>
                    </li>
                    <!-- Commercial -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#commercial-menu">Commercial <span
                                class="caret"></span></a>
                        <div id="commercial-menu" class="dropdown-menu-custom">
                            <a
                                href="{{ url('') }}/real-estate-properties?category=commercial_sale&amp;q=barrington">Barrington
                                commercial</a>
                            <a
                                href="{{ url('') }}/real-estate-properties?category=commercial_sale&amp;q=bristol">Bristol
                                commercial</a>
                            <a
                                href="{{ url('') }}/real-estate-properties?category=commercial_sale&amp;q=burrillville">Burrillville
                                commercial</a>
                        </div>
                    </li>
                    <!-- Professionals -->
                    <li>
                        <a href="#" class="toggle-menu" data-target="#professionals-menu">Professionals <span
                                class="caret"></span></a>
                        <div id="professionals-menu" class="dropdown-menu-custom">
                            <a href="{{ url('') }}/open-houses">Rhode Island open houses</a>
                            <a href="{{ url('') }}/brokers">Rhode Island mortgage pros</a>
                            <a href="{{ url('') }}/photographers">Rhode Island photographers</a>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <div class="footer-custom">
        <div class="container">
            <ul class="list-inline">
                <li><a href="{{ url('') }}/page/about-us">About</a></li>
                <li><a href="{{ url('') }}/page/terms-and-conditions">Terms & Conditions</a></li>
                <li><a href="{{ url('') }}/page/privacy-policy">Privacy Policy</a></li>
                <li><a href="{{ url('') }}/page/listing-terms-conditions">Listing Terms & Conditions</a></li>
                <li><a href="{{ url('') }}/fair-housing">Fair Housing</a></li>
            </ul>
            <a href="{{ url('') }}/page/do-not-sell-my-personal-information" class="button">Do Not Sell My
                Personal Information</a>
        </div>
    </div>
    <hr />
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                <div class="copyright-text">
                    <p>&copy;2024. 1-800 Real Estate.com. All rights reserved.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <ul class="list-inline social-links">
                    <li><a href="#" class="icon-facebook" rel="tooltip" title="" data-placement="bottom"
                            data-original-title="Facebook" target="_blank"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#" class="icon-instagram" rel="tooltip" title="" data-placement="bottom"
                            data-original-title="instagram" target="_blank"><i class="fa fa-instagram"></i></a></li>
                    <li><a href="#" class="icon-twitter" rel="tooltip" title="" data-placement="bottom"
                            data-original-title="Twitter" target="_blank"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#" class="icon-gplus" rel="tooltip" title="" data-placement="bottom"
                            data-original-title="Linkedin" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer><!--/footer-->


<div id="loadingOverlay" style="display: none;">
    <div class="circleLoader"></div>
    <p><?php echo app('translator')->get('app.loading'); ?>...</p>
</div>

<script src="<?php echo e(asset('assets/js/vendor/jquery-1.11.2.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/vendor/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/plugins/toastr/toastr.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/select2-3.5.3/select2.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/plugins/nprogress/nprogress.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/jssocials.min.js')); ?>"></script>
<script>
    $("#shareRoundIcons").jsSocials({
        showLabel: false,
        showCount: false,
        shares: ["email", "twitter", "facebook", "googleplus", "linkedin", "pinterest", "stumbleupon",
            "whatsapp"
        ]
    });
</script>
<script type="text/javascript">
    NProgress.start();
    NProgress.done();
</script>
<!-- Conditional page load script -->
<?php if(request()->segment(1) === 'dashboard'): ?>
<script src="<?php echo e(asset('assets/plugins/metisMenu/dist/metisMenu.min.js')); ?>"></script>
<script>
    $(function() {
        $('#side-menu').metisMenu();
    });
</script>
<?php endif; ?>
<script>
    var toastr_options = {
        closeButton: true
    };
</script>
<?php echo $__env->yieldContent('page-js'); ?> <?php if(get_option('additional_js')): ?> <?php echo get_option('additional_js'); ?>} <?php endif; ?>
<script>
    $(document).on('click', '.ghuranti', function() {
        $('.themeqx-demo-chooser-wrap').toggleClass('open');
    });
</script>
<script>
    window.onscroll = function() {
        myFunction()
    };

    var navbar = document.getElementById("navbar");
    //var sticky = navbar.offsetTop;

    function myFunction() {
        if (window.pageYOffset >= sticky) {
            navbar.classList.add("sticky")
        } else {
            navbar.classList.remove("sticky");
        }
    }
    // Dropdown Menu Fade    
    jQuery(document).ready(function() {
        $(".dropdown").hover(
            function() {
                $('.dropdown-menu', this).fadeIn("fast");
            },
            function() {
                $('.dropdown-menu', this).fadeOut("fast");
            });
    });
</script>


<?php if($errors->any()): ?>
<script type="text/javascript">
    $(window).on('load', function() {
        $('#modal').modal('show');
    });
</script>
<?php endif; ?>

<script>
    $(document).ready(function() {
        // Menu Toggle Icon Logic (on button click)
        $('#menu-toggle').on('click', function() {
            var icon = $('#menu-icon');
            var target = $('#navbar-collapse');

            // Bootstrap handles the collapse, so no need for slideToggle here
            // But we will change the icon based on whether the menu is open or closed
            if (target.hasClass('show')) {
                // If the menu is open (has 'show' class), set the hamburger icon
                icon.html(`
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                `);
            } else {
                // If the menu is closed, set the close (×) icon
                icon.html('&times;');
            }
        });

        // Reset icon when the menu is fully collapsed (Bootstrap's event)
        $('#navbar-collapse').on('hidden.bs.collapse', function() {
            $('#menu-icon').html(`
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            `);
        });

        // Change icon to close (×) when the menu is expanded (Bootstrap's event)
        $('#navbar-collapse').on('shown.bs.collapse', function() {
            $('#menu-icon').html('&times;');
        });
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<!-- Optional: Custom JS for sliding behavior -->
<script>
    $(document).ready(function () {
        $('.property-slider').slick({
                infinite: true, // Enable infinite loop
                slidesToShow: 2.5, // Show 2.5 slides (left full, right half)
                slidesToScroll: 1, // Scroll one slide at a time
                autoplay: true, // Enable auto sliding
                autoplaySpeed: 3000, // Speed of auto sliding in milliseconds
                dots: false, // Hide navigation dots
                arrows: false, // Show navigation arrows
                centerMode: true, // Enable centering of the active slide
                centerPadding: '10px', // Adds some padding around the center slide for balance
                speed: 500, // Transition speed
                responsive: [
                    {
                        breakpoint: 992, // For smaller screens
                        settings: {
                            slidesToShow: 2.5,
                            centerMode: true,
                            centerPadding: '10px', // Adds some padding around the center slide
                        }
                    },
                    {
                        breakpoint: 767, // For mobile screens
                        settings: {
                            slidesToShow: 1,
                            centerMode: false,
                            centerPadding: '0', // Remove padding on mobile
                        }
                    }
                ]
            });

        $(".toggle-menu").on("click", function (e) {
            e.preventDefault();
            var target = $(this).data("target");
            var parentLi = $(this).parent(); // Get parent <li>

            // Toggle dropdown visibility
            $(target).slideToggle(function() {
                if ($(this).is(":visible")) {
                    parentLi.addClass("open"); // Add 'open' class if visible
                } else {
                    parentLi.removeClass("open"); // Remove 'open' class if hidden
                }
            });
        });
    });
</script>

</body>

</html>

<?php /**PATH C:\xampp\htdocs\1-800\resources\views/layout-new/footer.blade.php ENDPATH**/ ?>
