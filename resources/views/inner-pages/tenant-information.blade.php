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
                        <h1>Tenant <span class="blue-text">Resources</span></h1>
                        <p><b>Information to help tenants find apartments and houses for rent</b></p>
                        <p>Finding a great apartment takes a lot of hard work. There is a lot to know and we have provided you with a wealth of information as well as an easy way to search for properties with videos on most of the ads. Whether you are a seasoned veteran or someone who is leasing their first apartment we suggest you read the page about everything a tenant needs to know and then check out all of the other resources we have provided. The more organized you are with your search the better chance you have of securing a great place!</p>
                        <a class="btn btn-primary blue-button " href="{{ url('') }}/real-estate-properties?category=residential_rental&q=&x=94&y=37">Search for property</a>
                    </div>
                    <div class="col-md-7 col-sm-12 col-xs-12 right">
                        <img src="{{ asset('assets/img/tenant-information-banner.jpg') }}" alt="" class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="landlord-information2">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2 class="light-blue-text text-center">Everything a tenant needs to know</h2>
                        <h2 class="text-center">Information to help tenants find apartments and houses for rent</h2>
                        <a class="btn btn-secondary text-center " href="{{ url('') }}/tenant-all-you-need-to-know">Read more</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="landlord-information3 p-y-150">
            <div class="container">
                <div class="row">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/landlord-information2.jpg') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <h2>Lead Paint and Fire Law Information</h2>
                        <p>Lead Paint exposure can cause irreversible brain damage and is something everyone should be aware of. Each state has different fire codes and they are put there for tenant safety. Whether you are a tenant or a landlord you should understand these laws.</p>
                        <a class="btn btn-primary blue-button" href="{{ url('') }}/ri-lead-and-fire-law">Read more</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="landlord-information2">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2 class="text-center">Local Laws</h2>
                        <h2 class="light-blue-text text-center w-100">Understand your rights and your responsibilities as either a landlord or a tenant! We have provided you with links to the actual laws which you should be aware of.</h2>
                        <a class="btn btn-secondary text-center " href="{{ url('') }}/ri-links-to-local-laws">Local laws</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="landlord-information3 p-y-150">
            <div class="container">
                <div class="row m-b-150">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-info2.png') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <h2>Utility Information</h2>
                        <p>We have provided links to all of the local utility companies and Internet providers in your area.</p>
                        <a class="btn btn-primary blue-button" target="_blank" href="{{ url('') }}/ri-utility-information">Read more</a>
                    </div>                    
                </div>
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <h2>Mail Forwarding</h2>
                        <p>When you move don't forget to have your mail forwarded. You can do it automatically</p>
                        <a class="btn btn-primary blue-button" target="_blank" href="https://moversguide.usps.com/mgo/disclaimer?referral=MG80">Read more</a>
                    </div>    
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-info3.png') }}" class="w-100" alt="Image">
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
