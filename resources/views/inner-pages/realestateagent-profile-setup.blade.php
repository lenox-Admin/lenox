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
                        <h1>Real Estate Agent <span class="blue-text">Profile Set Up</span></h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <p><b>1-800RealEstate.com is here to promote you!</b></p>
                        <p>We want you to have the opportunity to promote yourself and grow your business the way you see fit. We encourage you to include a video of each property as well as a video of the neighborhood.</p>
                        <p>Posting your listing is the best opportunity for you to show the public your creative marketing and why they should all want to hire you!</p>
                        <p>On 1-800RealEstate.com only the agent who posts the properties will be the person who gets the contacted from prospective customers. We are here to help you grow your business and get your properties sold or leased quickly! Good luck!</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup-banner.jpg') }}" alt=""
                            class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="Profile-SetUp-section2 pt-0">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup1.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">One</span>
                        <h3>Who are you?</h2>
                            <p>Post a photo of yourself and also post an image of your company's logo so you can promote yourself on all of your listings.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Two</span>
                        <h3>Videos do the job</h2>
                            <p>Post one video about yourself to let potential buyers and sellers know why they should hire you and post up to 3 additional videos giving buyers and sellers tips which again should promote yourself.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup2.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup3.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Three</span>
                        <h3>What are your specialties?</h2>
                            <p>Put in up to 10 towns which you are really knowledgeable about. Then put in up to 5 types of real estate which you specialize in such as property management or buyers broker.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Four</span>
                        <h3>Help them find who you are</h2>
                            <p>Put in all of your contact information so customers can reach you. Also put in your links to your facebook, instagram and twitter account so you can post your ads with one click to social media.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup4.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup5.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Five</span>
                        <h3>Show everything you have</h2>
                            <p>When you begin posting properties include a video of the property as well as the neighborhood or town it is in which once again is giving you the opportunity to showcase yourself.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Six</span>
                        <h3>Don't forget about yourself</h2>
                            <p>Remember we want you to promote yourself on all of your listings! When you post your photos if you would like to put your companies sign or yourself in the photos it is fine.</p>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/realestateagent-profile-setup6.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <a href="{{ url('/dashboard/profile/setup') }}?user_type=agent" class="btn btn-primary start-profile-btn">Start my Profile</a>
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
