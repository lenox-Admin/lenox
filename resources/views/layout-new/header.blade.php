<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title><?php echo $__env->yieldContent('title'); ?> | 1-800RealEstate.com</title>
   	<meta name="description" content="<?php echo $__env->yieldContent('description'); ?>">
  	<meta name="keywords" content="<?php echo $__env->yieldContent('keywords'); ?>">
    <!--<meta name="viewport" content="width=device-width, initial-scale=1" />-->
    <!-- bootstrap css -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap-theme.min.css')); ?>">
    <!-- Font awesome 4.4.0 -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/font-awesome-4.7.0/css/font-awesome.min.css')); ?>">
    <!-- load page specific css -->

    <!-- main select2.css -->
    <link href="<?php echo e(asset('assets/select2-3.5.3/select2.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(asset('assets/select2-3.5.3/select2-bootstrap.css')); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugins/toastr/toastr.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugins/nprogress/nprogress.css')); ?>">
    
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/jssocials.css')); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/jssocials-theme-flat.css')); ?>" />

    <!-- Conditional page load script -->
    <?php if(request()->segment(1) === 'dashboard'): ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/css/admin.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('assets/plugins/metisMenu/dist/metisMenu.min.css')); ?>">
        <?php endif; ?>

                <!-- main style.css -->

        <?php $default_style = get_option('default_style'); ?>
        <?php if($default_style == 'default'): ?>
            <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
        <?php else: ?>
            <link rel="stylesheet" href="<?php echo e(asset("assets/css/style-{$default_style}.css")); ?>">
        <?php endif; ?>
	
        <?php echo $__env->yieldContent('page-css'); ?>

        <?php if(get_option('additional_css')): ?>
            <style type="text/css">
                <?php echo e(get_option('additional_css')); ?>

            </style>
        <?php endif; ?>

        <script src="<?php echo e(asset('assets/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js')); ?>"></script>

<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/landing-custom.css')); ?>" />
</head>
<body>
<!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<div class="container" style="text-align:center;padding:0 5px;">
    <div class="col-md-12 col-sm-12">
        <?php if(Auth::check()): ?>
            <i class="fa fa-user"></i>
            <?php echo app('translator')->get('app.hi'); ?> <?php echo e($logged_user->first_name); ?>! (<?php echo e($logged_user->user_type); ?>)
        &nbsp;
        <a href="<?php echo e(route('dashboard')); ?>">
            <i class="fa fa-dashboard"></i>
            Dashboard
        </a>&nbsp;
        <a href="<?php echo e(route('logout')); ?>">
            <i class="fa fa-sign-out"></i>
            <?php echo app('translator')->get('app.logout'); ?>
        </a>
		<?php endif; ?>
    </div>
</div>

<nav class="navbar navbar-default navbar-static-top">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
            <div class="logo-brand navbar-brand">
                <a href="<?php echo e(route('home')); ?>">
                    <!--<img src="<?php echo e(logo_url()); ?>">-->
		    <img src="{{ asset('assets/img/logo.svg') }}" width="224px" height="40px" />
                </a>
            </div>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown" style="background-color: #ffffff";>
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><p class="nav-header">Residential</p></a>
                        <ul class="dropdown-menu mega-menu-3">
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>For Sale</li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?sale_type%5B%5D=single-family&min_price=&max_price=&min_sqft=&max_sqft=&beds=&attached_bath=&q_new=">Homes for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?sale_type%5B%5D=condo&min_price=&max_price=&min_sqft=&max_sqft=&beds=&attached_bath=&q_new=">Condos for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?sale_type%5B%5D=multi-family&min_price=&max_price=&min_sqft=&max_sqft=&beds=&attached_bath=&q_new=">Multi-Family for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?land_type%5B%5D=residential&min_price=&max_price=&q_new=">Land for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?category=residential_sale&q=">All Residential for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/open-houses">Open Houses</a></li>
    						    </ul>
						    </li>    
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>For Rent</li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?beds=&attached_bath=&type%5B%5D=apartment&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Apartments for Rent</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?beds=&attached_bath=&type%5B%5D=single-family&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Houses for Rent</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?beds=&attached_bath=&type%5B%5D=condo&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Condos for Rent</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?category=residential_rental&q=">All Residential for Rent</a></li>
    						    </ul>
						    </li> 
						    <li class="mega-menu-column">
						        <ul>                            
    						        <li class="nav-header" style="color:#C31D21";>Information</li>
    						        <li><a href="<?php echo e(route('login')); ?>">List Your Property</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/realestateagent">Agent Finder</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-professionals">Industry Professionals</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/brokers">Mortgage Information</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/home-buyer-information">Buyer Education</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/home-sale-information">Seller Education</a></li>
    						    </ul>
						    </li> 
					    </ul>
				    </li> 
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><p class="nav-header">Commercial</p></a>
						<ul class="dropdown-menu mega-menu-3">
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>For Sale</li>
    								<li><a href="https://1-800.lenoxproperty.com/real-estate-properties?comm_type%5B%5D=retail&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Retail for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?comm_type%5B%5D=multi-family&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Multi-Family for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?comm_type%5B%5D=industrial&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Industrial for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?comm_type%5B%5D=healthcare&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Healthcare for Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?comm_type%5B%5D=hotel&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Hotel for Sale&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?comm_type%5B%5D=mixed use&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Mixed Use For Sale</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?land_type%5B%5D=commercial&min_price=&max_price=&q_new=">Land for Sale&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?category=commercial_sale&q=">All for Sale</a></li>
    						    </ul>
						    </li>    
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>For Rent</li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?beds=&attached_bath=&type%5B%5D=retail&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Retail for Rent</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?beds=&attached_bath=&type%5B%5D=industrial&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Industrial for Rent</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?beds=&attached_bath=&type%5B%5D=office&min_price=&max_price=&min_sqft=&max_sqft=&q_new=">Office for Rent&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-properties?category=commercial_rental&q=">All for Rent</a></li>
    						    </ul>
						    </li> 
						    <li class="mega-menu-column">
						        <ul>                            
    						        <li class="nav-header" style="color:#C31D21";>Information</li>
    						        <li><a href="<?php echo e(route('login')); ?>">List Your Property</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/realestateagent">Agent Finder</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/real-estate-professionals">Industry Professionals</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/page/mortgage-information">Mortgage Information</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/home-buyer-information">Buyer Education</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/home-sale-information">Seller Education</a></li>
    						    </ul>
						    </li> 
					    </ul>
				</li>
            <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><p class="nav-header">Seller</p></a>
						<ul class="dropdown-menu mega-menu-3">
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>Seller Information</li>
    						        <li><a href="<?php echo e(route('login')); ?>">List Your Property</a></li>
                    			    <li><a href="https://1-800.lenoxproperty.com/home-selling-tips">Home Selling Tips</a></li>
                    			    <li><a href="https://1-800.lenoxproperty.com/what-is-my-home-worth">What's My Home Worth?</a></li>
                    			    <li><a href="https://1-800.lenoxproperty.com/realestateagent">How to Select an Agent</a></li>
    						        <li><a href="https://1-800.lenoxproperty.com/home-sale-information">Seller Education</a></li>
    						    </ul>
						    </li>
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>Professionals</li>
    						        <li><a href="https://1-800.lenoxproperty.com/photographers">Photographers</a></li>
                    			    <li><a href="https://1-800.lenoxproperty.com/videographers">Videographers</a></li>
                    			    <li><a href="https://1-800.lenoxproperty.com/real-estate-attorneys">Real Estate Attorneys</a></li>
                    			    <li><a href="https://1-800.lenoxproperty.com/appraisers">Appraisers&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
    						    </ul>
						    </li>
					    </ul>
				</li>
            <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><p class="nav-header">Buyer</p></a>
						<ul class="dropdown-menu mega-menu-3">
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>Buyer Information</li>
    						        <li><a href="https://1-800.lenoxproperty.com/buyer-information">Buyer Information</a></li>
                				    <li><a href="https://1-800.lenoxproperty.com/open-houses">Open Houses</a></li>
                				    <li><a href="https://1-800.lenoxproperty.com/realestateagent">How to Select an Agent</a></li>
                				    <li><a href="https://1-800.lenoxproperty.com/home-inspection-companies">Home Inspectors</a></li>
                				    <li><a href="https://1-800.lenoxproperty.com/brokers">Mortgage professionals</a></li>
                				    <li><a href="https://1-800.lenoxproperty.com/real-estate-attorneys">Real Estate Attorney's</a></li>
                				    <li><a href="https://1-800.lenoxproperty.com/home-buyer-information">Buyer Education&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
    						    </ul>
						    </li>    
					    </ul>
			</li>
            <li><a href="https://1-800.lenoxproperty.com/realestateagent"><p class="nav-header">Agents</p></a></li>
              <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><p class="nav-header">Landlord/Tenant</p></a>
						<ul class="dropdown-menu mega-menu-2">
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>Landlord Info</li>
    								    <li><a href="https://1-800.lenoxproperty.com/landlord-all-you-need-to-know">Everything you need to know</a></li>
                        				<li><a href="https://1-800.lenoxproperty.com/ri-city-and-town-info">City and Town Info</a></li>
                        				<li><a href="https://1-800.lenoxproperty.com/ri-links-to-local-laws">Links to Local Laws</a></li>
                        				<li><a href="https://1-800.lenoxproperty.com/ri-lead-and-fire-law">Lead and Fire Law Info</a></li>
                        				<li><a href="https://www.rentometer.com" target="_blank">Did I price my apartment right?</a></li>
                        				<li><a href="https://1-800.lenoxproperty.com/ri-screening-tools">Screening Tools&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
                        				<li><a href="https://1-800.lenoxproperty.com/ri-eviction">Eviction</a></li>
                        				<li><a href="https://1-800.lenoxproperty.com/ri-free-leases-and-other-documents">Free Leases and Other Documents</a></li>
    						    </ul>
						    </li>    
						    <li class="mega-menu-column">
    						    <ul>
    						        <li class="nav-header" style="color:#C31D21";>Tenant Info</li>
    								<li><a href="https://1-800.lenoxproperty.com/tenant-all-you-need-to-know">Everything you need to know</a></li>
                			 		<li><a href="https://1-800.lenoxproperty.com/ri-utility-information">Utility Information&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
                			 		<li><a href="https://1-800.lenoxproperty.com/ri-links-to-local-laws">Local Laws&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
                	                <li><a href="https://1-800.lenoxproperty.com/ri-city-and-town-info">City and Town Info</a></li>
                	                <li><a href="https://www.rentometer.com" target="_blank">Is your rent too high?</a></li>
                			 		<li><a href="https://moversguide.usps.com/mgo/disclaimer?referral=MG80" target="_blank">Get your mail forwarded</a></li>
                			 		<li><a href="https://1-800.lenoxproperty.com/ri-lead-and-fire-law">Lead and Fire Law Info</a></li>
    						    </ul>
						    </li> 
					    </ul>
				</li>
          </ul>
          <ul class="nav navbar-nav navbar-right">
            <?php if(Auth::check()): ?>
                <li><a href="<?php echo e(route('logout')); ?>"><p class="nav-header">Logout</p></a></li>
                <?php else: ?>
                <li>
                    <a href="<?php echo e(route('login')); ?>" >Login</a>
						<!--<a href="#" style="cursor: pointer" data-toggle="modal" data-target="#modal">Login</a>-->
                </li>
                <?php endif; ?>
              <?php if(!Auth::check()): ?>
              <li><a href="https://1-800.lenoxproperty.com/user/create"><p class="nav-header">Sign Up</p></a></li>
              <?php endif; ?>
              
    </nav>

<!-- Modal HTML Markup -->
<!--<div id="modal" class="modal fade">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title">Login</h1>
			</div>
			<div class="modal-body">
				<form class="form-horizontal" role="form" method="POST" action="<?php echo e(url('/login')); ?>">
					<?php echo e(csrf_field()); ?>

					<div class="form-group">
						<label for="email" class="control-label">E-Mail Address</label>
						<div>
							<input id="email" type="email" class="form-control" name="email" value="<?php echo e(old('email')); ?>" autofocus>
						</div>
					</div>

					<div class="form-group">
						<label for="password" class="control-label">Password</label>
						<div>
							<input id="password" type="password" class="form-control" name="password">
						</div>
					</div>

					<div class="form-group">
						<div>
							<div class="checkbox">
								<label>
									<input type="checkbox" name="remember"> Remember Me
								</label>
							</div>
						</div>
					</div>

					<div class="form-group">
						<div>
							<button type="submit" class="btn btn-primary">
								Login
							</button>
							<a class="btn btn-link" href="<?php echo e(url('/password/reset')); ?>">
								Forgot Your Password?
							</a>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div><!-- /.modal -->
</div>
<?php /**PATH C:\xampp\htdocs\1-800\resources\views/layout-new/header.blade.php ENDPATH**/ ?>