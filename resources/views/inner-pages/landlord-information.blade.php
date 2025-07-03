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
                    <div class="col-md-5 col-sm-12 col-xs-12 left">
                        <h1>Landlord <span class="blue-text">Resources</span></h1>
                        <p><b>Being a landlord is not as easy as people think.</b></p>
                        <p>There is a lot to know and we have provided you with a wealth of information as well as an easy
                            way to post your properties with videos that tenants want to see. Whether you are a seasoned
                            veteran or someone who is leasing their first property we suggest you read the page about
                            everything a landlord needs to know and then check out all of the other resources we have
                            provided.</p>
                        {{-- <a class="btn btn-primary blue-button " href="{{ url('') }}/user/create">Begin Researching</a> --}}
                    </div>
                    <div class="col-md-7 col-sm-12 col-xs-12 right">
                        <img src="{{ asset('assets/img/landlord-information-banner.jpg') }}" alt=""
                            class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="landlord-information2">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2 class="light-blue-text text-center">Everything a landlord needs to know</h2>
                        <h2 class="text-center">How to advertise, price and manage your apartment.</h2>
                        <a class="btn btn-secondary text-center "
                            href="{{ url('') }}/landlord-all-you-need-to-know">Read more</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="landlord-information3 p-y-150">
            <div class="container">
                <div class="row m-b-150">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information2.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <h2>Lead Paint and Fire Law Information</h2>
                        <p>Lead Paint exposure can cause irreversible brain damage and is something everyone should be aware
                            of. Each state has different fire codes and they are put there for tenant safety. Whether you
                            are a tenant or a landlord you should understand these laws.</p>
                        <a class="btn btn-primary blue-button" href="{{ url('') }}/ri-lead-and-fire-law">Read more</a>
                    </div>
                </div>
                <div class="row m-b-150">
                    <div class="col-md-7 col-sm-12">
                        <h2>Local Laws</h2>
                        <p>Understand your rights and your responsibilities as either a landlord or a tenant! We have
                            provided you with links to the actual laws which you should be aware of.</p>
                        <a class="btn btn-primary blue-button" href="{{ url('') }}/ri-links-to-local-laws">Read more</a>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information3.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row m-b-150">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information4.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <p class="big-text">RENTAL ESTIMATE REPORTS</p>
                        <h2>Is Your Rental Priced Correctly?</h2>
                        <p>By looking at the rent amount at comparable properties in your area and staying up-to-date on
                            market trends, you’ll make sure you price your rental correctly.</p>
                        <a class="btn btn-primary blue-button" target="_blank" href="https://www.rentometer.com/">Check your
                            price</a>
                    </div>
                </div>
                <div class="row m-b-150">
                    <div class="col-md-7 col-sm-12">
                        <h2>Screening Tools</h2>
                        <p>Choosing the right tenant is hard work and the wrong choice can cost you thousands. Make sure you
                            run each of your tenants information through the tools provided and check each and every
                            reference!</p>
                        <a class="btn btn-primary blue-button" target="_blank"
                            href="{{ url('') }}/ri-screening-tools">Read more</a>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information5.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row m-b-150">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information6.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <h2>Eviction Information</h2>
                        <p>Hopefully you never have to go through the painful eviction process. In the event that you do we
                            want you to know everything about the process and have also provided you with all the forms you
                            will need along the way.</p>
                        <a class="btn btn-primary blue-button" target="_blank" href="{{ url('') }}/ri-eviction">Read
                            more</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <h2>Free Leases and Rental Forms</h2>
                        <p>We have provided you with free leases and forms for you to complete your rental. You are welcome
                            to download them to use or simply look them over for ideas.</p>
                        <a class="btn btn-primary blue-button" target="_blank"
                            href="{{ url('') }}/ri-free-leases-and-other-documents">View forms</a>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information7.jpg') }}" class="w-100" alt="Image">
                    </div>
                </div>
            </div>
        </section>

        <section class="light-blue-bg p-y-150 map-bottom-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <a href="{{ url('') }}/ri-city-and-town-info">
                            <img src="{{ asset('assets/img/RhodeIsland.png') }}" class="w-100" alt="Image">
                            <p>Rhode Island</p>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <a href="{{ url('') }}/ma-city-and-town-info">
                            <img src="{{ asset('assets/img/Massachusetts.png') }}" class="w-100" alt="Image">
                            <p>Massachusetts</p>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <a href="{{ url('') }}/co-city-and-town-info">
                            <img src="{{ asset('assets/img/co-background.jpg') }}" class="w-100" alt="Image">
                            <p>Connecticut</p>
                        </a>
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
