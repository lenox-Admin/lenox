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
                        <h1>Business Profile <span class="blue-text">Set Up</span></h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <p><b>We are here to help you grow your business</b></p>
                        <p>1-800RealEstate.com is a free marketplace where you can advertise any type of commercial or
                            residential real estate for free. During the initial set up we need you to put in a good phone
                            number and e-mail address so potential customers can contact you to set up a showing. We also
                            encourage you to put in a photo of yourself so people know who they are doing business with.
                            Please read the fair housing laws so you are fully aware of them.</p>
                        <p>When advertising your properties please make sure that you have a great description, lots of
                            photos, and include a video of the property as well as a video of your town or neighborhood. If
                            you decide that you would rather have real estate agent do the job please check out the agent
                            finder page.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup-banner.jpg') }}" alt=""
                            class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="Profile-SetUp-section2 pt-0">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">One</span>
                        <h3>Who are you?</h2>
                            <p>Post a photo of yourself and also post an image of your company's logo so you can promote
                                yourself on all of your listings.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup1.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup2.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Two</span>
                        <h3>What do you do?</h2>
                            <p>Post one video about your company to let potential customers know why they should hire you
                                and post up to 3 additional videos giving informational tips which will help brand you.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Three</span>
                        <h3>Start advertising yourself!</h2>
                            <p>Post photos of jobs which you have done or any other photos which you feel will show people
                                why they need to call to hire you. Also put in areas which you specialize in if you feel it
                                will help you.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup3.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup4.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Four</span>
                        <h3>Where can we find you?</h2>
                            <p>Put in up to 10 towns where you work. These are important as your ads will show up only in
                                the towns which you put in.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Five</span>
                        <h3>Let's start working</h2>
                            <p>Put in areas which you specialize in to attract more customers. Also put in your hours of
                                operation when potential customers can reach you.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup5.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/business-profile-setup6.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Six</span>
                        <h3>Establish your contact</h2>
                            <p>Put in all of your contact information so customers can reach you. Also put in your links to
                                your facebook, instagram and twitter account so you can post your ad with one click to
                                social media.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <a href="{{ url('/dashboard/profile/setup') }}?user_type=prof" class="btn btn-primary start-profile-btn">Start my Profile</a>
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
