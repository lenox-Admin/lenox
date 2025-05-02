@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

@section('main')
    <main class="innerpage innerpage-content">
        <div class="innerpages-top-banner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1>We are here to help you <span class="blue-text">grow your business</span>!</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <p>1-800RealEstate.com is a free marketplace where you can advertise any type of commercial or residential real estate for free. During the initial set up we need you to put in a good phone number and e-mail address so potential customers can contact you to set up a showing. We also encourage you to put in a photo of yourself so people know who they are doing business with. Please read the fair housing laws so you are fully aware of them.</p>
                        <p>When advertising your properties please make sure that you have a great description, lots of photos, and include a video of the property as well as a video of your town or neighborhood. If you decide that you would rather have real estate agent do the job please check out the agent finder page.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/about-us-top-banner.png') }}" alt="" class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="Profile-SetUp-section2 pt-0">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">One</span>
                        <h3>We're here to help</h2>
                        <p>Read through selling tips or everything a landlord needs to know. They are extremely thorough and will guide you through the process.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/owner-profile-setup-1.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/owner-profile-setup-2.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Two</span>
                        <h3>Look for your needs</h2>
                        <p>Research professionals such as photographers, videographers, contractors, appraisers or attorneys who may be of assistance to you.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Three</span>
                        <h3>Start selling!</h2>
                        <p>Post ads which should have a great description, lots of crisp photos of your house as well as a video of your property and the neighborhood or your town to highlight reasons people want to live there.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/owner-profile-setup-3.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <a href="{{ url('/dashboard/profile/setup') }}?user_type=landlord" class="btn btn-primary start-profile-btn">Start my Profile</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection
