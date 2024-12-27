<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang=""> <!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title><?php echo $__env->yieldContent('title'); ?> | 1-800RealEstate.com</title>
    <meta name="description" content="<?php echo $__env->yieldContent('description'); ?>">
    <meta name="keywords" content="<?php echo $__env->yieldContent('keywords'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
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

    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" id="menu-toggle" data-toggle="collapse"
                    data-target="#navbar-collapse">
                    <span id="menu-icon">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </span>
                </button>
                <div class="logo-brand navbar-brand">
                    <a href="<?php echo e(route('home')); ?>">
                        <!--<img src="<?php echo e(logo_url()); ?>">-->
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Real Estate .com" />
                    </a>
                </div>
            </div>
            <div id="navbar-collapse" class="navbar-collapse collapse">
                <ul class="nav navbar-nav">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Residential</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>List yourself or Your property</h4>
                                    <p>It is free to post properties for sale or for rent on 1-800RealEstate.com. You
                                        can also post personal pages about your business. We want to help you promote
                                        your listings.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-properties?category=residential_sale&q=">
                                                <img src="assets/img/icon-res-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>Properties for Sale</h5>
                                                    <p>Search through all types of Commercial Real Estate for sale</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-properties?category=residential_rental&q=">
                                                <img src="assets/img/icon-res-for-sale.png" alt="Icon">
                                                <div>
                                                    <h5>Properties for Rent</h5>
                                                    <p>Search through all types of commercial property for rent</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="assets/img/icon-agent-finder.png" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading Real Estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="assets/img/icon-comm-industry-professionals.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals you will need</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-buyer-information">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Buyer Education</h5>
                                                    <p>Educate yourself about the process of buying commercial real
                                                        estate</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-sale-information">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Seller Education</h5>
                                                    <p>Educate yourself about what it takes to sell commercial property
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Commercial</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>List yourself or Your property</h4>
                                    <p>It is free to post properties for sale or for rent on 1-800RealEstate.com. You can also post personal pages about your business. We want to help you promote your listings.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-properties?category=commercial_sale&q=">
                                                <img src="assets/img/icon-res-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>Properties for Sale</h5>
                                                    <p>Search through all types of Commercial Real Estate for sale</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-properties?category=commercial_rental&q=">
                                                <img src="assets/img/icon-res-for-sale.png" alt="Icon">
                                                <div>
                                                    <h5>Properties for Rent</h5>
                                                    <p>Search through all types of commercial property for rent</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="assets/img/icon-agent-finder.png" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading Real Estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="assets/img/icon-comm-industry-professionals.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals you will need</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-buyer-information">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Buyer Education</h5>
                                                    <p>Educate yourself about the process of buying commercial real
                                                        estate
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-sale-information">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Seller Education</h5>
                                                    <p>Educate yourself about what it takes to sell commercial property
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Seller</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>Do you have a plan?</h4>
                                    <p>A Goal without a plan is just a wish.  If you fail to plan you are planning to fail.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/login">
                                                <img src="assets/img/icon-list-a-property.png" alt="Icon">
                                                <div>
                                                    <h5>List your Property</h5>
                                                    <p>It is free to post properties for sale or for rent on
                                                        1-800RealEstate.com.</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-sale-information">
                                                <img src="assets/img/icon-residental-property-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>Seller Education</h5>
                                                    <p>Educate yourself about what it takes to sell commercial property
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="assets/img/icon-agent-finder.png" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading Real Estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="assets/img/icon-comm-industry-professionals.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals you will need</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-selling-tips">
                                                <img src="assets/img/icon-home-selling-tips.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Home Selling Tips</h5>
                                                    <p>Industry professionals have laid out the steps needed to sell
                                                        your
                                                        property</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/what-is-my-home-worth">
                                                <img src="assets/img/icon-whats-my-property-worth.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>What’s my home worth?</h5>
                                                    <p>The most vital part of the sales process is knowing how to price
                                                        your
                                                        property</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Buyer</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content">
                                <!-- Left Part -->
                                <div class="mega-left">
                                    <h4>Do Your Homework</h4>
                                    <p>Researching every step of the process will not assure you definite rewards, but it assures lesser risk.</p>
                                    <a class="blue-button" href="{{ url('') }}/login">List property</a>
                                </div>
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/home-buyer-information">
                                                <img src="assets/img/icon-residental-property-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>Buyer Education</h5>
                                                    <p>Educate yourself about the buying process and put a plan together
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/realestateagent">
                                                <img src="assets/img/icon-agent-finder.png" alt="Icon">
                                                <div>
                                                    <h5>Agent Finder</h5>
                                                    <p>Research the leading Real Estate agents in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/real-estate-professionals">
                                                <img src="assets/img/icon-comm-industry-professionals.png" alt="Icon">
                                                <div>
                                                    <h5>Industry Professionals</h5>
                                                    <p>Research the right team of professionals who will help you along
                                                        the
                                                        way</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/open-houses">
                                                <img src="assets/img/icon-open-house.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Open Houses</h5>
                                                    <p>Search for open houses in your area</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="#">
                                                <img src="assets/img/icon-how-to-buy.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>How to buy a home</h5>
                                                    <p>Follow these steps and put a plan together for success</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="#">
                                                <img src="assets/img/icon-search-properties.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Search Properties</h5>
                                                    <p>Search through properties and connect with the person advertising
                                                        directly</p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li><a href="{{ url('') }}/realestateagent">Agents</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle no-link" data-toggle="dropdown">Landlord/Tenant</a>
                        <ul class="dropdown-menu">
                            <div class="mega-menu-content no-leftbar">
                                <!-- Right Part -->
                                <div class="mega-right">
                                    <div class="row">
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/landlord-all-you-need-to-know">
                                                <img src="assets/img/icon-residental-property-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>Landlord Resources</h5>
                                                    <p>How to Advertise, price and manage your apartments</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="{{ url('') }}/login">
                                                <img src="assets/img/icon-residental-property-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>List your Property</h5>
                                                    <p>It is free to post residential or commercial properties for rent
                                                        on
                                                        1-800RealEstate.com.</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="#">
                                                <img src="assets/img/icon-residental-property-for-rent.png" alt="Icon">
                                                <div>
                                                    <h5>Find Contractors</h5>
                                                    <p>If you need work done on your property this is the place to find
                                                        help
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="#">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Tenant Resources</h5>
                                                    <p>Information to help you secure a great place to live</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="#">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Search Properties</h5>
                                                    <p>Search through all types of listings and find what you are
                                                        looking
                                                        for</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-4 mega-item">
                                            <a href="#">
                                                <img src="assets/img/icon-residental-property-for-rent.png"
                                                    alt="Icon">
                                                <div>
                                                    <h5>Save and Share Properties</h5>
                                                    <p>Set up an account so you can have a dashboard to help you
                                                        organize.
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <?php if(Auth::check()): ?>
                    <li><a href="<?php echo e(route('logout')); ?>">
                            <p class="nav-header">Logout</p>
                        </a></li>
                    <?php else: ?>
                    <li>
                        <a href="<?php echo e(route('login')); ?>">Login</a>
                        <!--<a href="#" style="cursor: pointer" data-toggle="modal" data-target="#modal">Login</a>-->
                    </li>
                    <?php endif; ?>
                    <?php if(!Auth::check()): ?>
                    <li><a href="{{ url('') }}/user/create">
                            <p class="nav-header">Sign Up</p>
                        </a></li>
                    <?php endif; ?>

                </ul>
            </div>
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
