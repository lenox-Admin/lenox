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
                                            <h4>SELL A HOME</h4>
                                            <ul>
                                                <li><a href="#">Request an offer</a></li>
                                                <li><a href="#">Pricing</a></li>
                                                <li><a href="#">Reviews</a></li>
                                                <li><a href="#">Stories</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <h4>BUY, RENT AND SELL</h4>
                                            <ul>
                                                <li><a href="#">Buy and sell properties</a></li>
                                                <li><a href="#">Rent home</a></li>
                                                <li><a href="#">Builder trade-up</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <h4>ABOUT</h4>
                                            <ul>
                                                <li><a href="#">Company</a></li>
                                                <li><a href="#">How it works</a></li>
                                                <li><a href="#">Contact</a></li>
                                                <li><a href="#">Investors</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <h4>BUY A HOME</h4>
                                            <ul>
                                                <li><a href="#">Buy</a></li>
                                                <li><a href="#">Finance</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <h4>TERMS & PRIVACY</h4>
                                            <ul>
                                                <li><a href="#">Trust & Safety</a></li>
                                                <li><a href="#">Terms of Service</a></li>
                                                <li><a href="#">Privacy Policy</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <h4>RESOURCES</h4>
                                            <ul>
                                                <li><a href="#">Blog</a></li>
                                                <li><a href="#">Guides</a></li>
                                                <li><a href="#">FAQ</a></li>
                                                <li><a href="#">Help Center</a></li>
                                            </ul>
                                        </div>
                                    </div>
                               </div>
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
                                    <li><a href="#" class="icon-facebook" rel="tooltip" title=""
                                        data-placement="bottom" data-original-title="Facebook"
                                        target="_blank"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="#" class="icon-instagram" rel="tooltip" title=""
                                        data-placement="bottom" data-original-title="instagram"
                                        target="_blank"><i class="fa fa-instagram"></i></a></li>
                                    <li><a href="#" class="icon-twitter" rel="tooltip" title=""
                                        data-placement="bottom" data-original-title="Twitter"
                                        target="_blank"><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="#" class="icon-gplus" rel="tooltip" title=""
                                        data-placement="bottom" data-original-title="Linkedin"
                                        target="_blank"><i class="fa fa-linkedin"></i></a></li>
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
    shares: ["email", "twitter", "facebook", "googleplus", "linkedin", "pinterest", "stumbleupon", "whatsapp"]
});
    </script>
<script type="text/javascript">
    NProgress.start();
    NProgress.done();
</script>
<!-- Conditional page load script -->
<?php if(request()->segment(1) === 'dashboard'): ?>
<script
	src="<?php echo e(asset('assets/plugins/metisMenu/dist/metisMenu.min.js')); ?>"></script>
<script>
        $(function() {
            $('#side-menu').metisMenu();
        });
    </script>
<?php endif; ?>
<script>
    var toastr_options = {closeButton : true};
</script>
<?php echo $__env->yieldContent('page-js'); ?> <?php if(get_option('additional_js')): ?> <?php echo get_option('additional_js'); ?>} <?php endif; ?>
<script>
    $(document).on('click', '.ghuranti', function(){
        $('.themeqx-demo-chooser-wrap').toggleClass('open');
    });
</script>
<script>
window.onscroll = function() {myFunction()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}
// Dropdown Menu Fade    
jQuery(document).ready(function(){
    $(".dropdown").hover(
        function() { $('.dropdown-menu', this).fadeIn("fast");
        },
        function() { $('.dropdown-menu', this).fadeOut("fast");
    });
});
</script>
<script>
$(document).ready( function() {                

            /* $(selector).hover( inFunction, outFunction ) */
            $('.dropdown').hover( 
                function() {                        
                    $(this).find('ul').css({
                        "display": "block",
                        "margin-top": 0
                    });                        
                }, 
                function() {                        
                    $(this).find('ul').css({
                        "display": "none",
                        "margin-top": 0
                    });                        
                } 
            );

        });
</script>
    
    <?php if($errors->any()): ?>
<script type="text/javascript">
    $(window).on('load',function(){
        $('#modal').modal('show');
    });
</script>
<?php endif; ?>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\1-800\resources\views/layout-new/footer.blade.php ENDPATH**/ ?>