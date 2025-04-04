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
            <div class="flex-container equal-width gap-100 rhode-island-main">
                    <div class="left">
                        <h1>Massachusetts <span class="blue-text">City and Town Information</span></h1>
                        <div class="state-resource-container">
                            <div class="btn-row inter-link">
                                <a class="" href="{{ url('/ri-city-and-town-info') }}">Rhode Island</a>
                                <a class="active" href="{{ url('/ma-city-and-town-info') }}">Massachusetts</a>
                                <a class="" href="{{ url('/co-city-and-town-info') }}">Connecticut</a>
                            </div>
                            <img class="img-responsive" src="{{ asset('assets/img/ma-background.jpg') }}" alt="ri-image">
                        </div>
                    </div>
                    <div class="right state-resource-container">
                        <h3>State resources</h3>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.cityofattleboro.us/%C2%A0" target="_blank" rel="nofollow">Attleboro</a>
                            <a class="btn btn-blue" href="https://www.bellinghamma.org/" target="_blank" rel="nofollow">Bellingham</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.townofberkleyma.com/" target="_blank" rel="nofollow">Berkley</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.townofblackstone.org/" target="_blank" rel="nofollow">Blackstone</a>
                            <a class="btn btn-blue" href="https://www.bridgewaterma.org/" target="_blank" rel="nofollow">Bridgewater</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.brockton.ma.us/%C2%A0" target="_blank" rel="nofollow">Brockton</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.town.dartmouth.ma.us/%C2%A0" target="_blank" rel="nofollow">Dartmouth</a>
                            <a class="btn btn-blue" href="https://www.dighton-ma.gov/" target="_blank" rel="nofollow">Dighton</a>
                            <a class="btn btn-navy-blue-outline" href="https://douglas-ma.gov/" target="_blank" rel="nofollow">Douglas</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.easton.ma.us/" target="_blank" rel="nofollow">Easton</a>
                            <a class="btn btn-blue" href="http://www.fallriverma.org/" target="_blank" rel="nofollow">Fall River</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.foxboroughma.gov/" target="_blank" rel="nofollow">Foxborough</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.franklinma.gov/" target="_blank" rel="nofollow">Franklin</a>
                            <a class="btn btn-blue" href="https://www.freetownma.gov/" target="_blank" rel="nofollow">Freetown</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.grafton-ma.gov/" target="_blank" rel="nofollow">Grafton</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.hopkintonma.gov/" target="_blank" rel="nofollow">Hopkinton</a>
                            <a class="btn btn-blue" href="https://www.townofholliston.us/" target="_blank" rel="nofollow">Holliston</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.mansfieldma.com/" target="_blank" rel="nofollow">Mansfield</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.milfordma.gov/" target="_blank" rel="nofollow">Milford</a>
                            <a class="btn btn-blue" href="https://www.millvillema.org/" target="_blank" rel="nofollow">Millville</a>
                            <a class="btn btn-navy-blue-outline" href="http://www.newbedford-ma.gov/%C2%A0" target="_blank" rel="nofollow">New Bedford</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.nattleboro.com/%C2%A0" target="_blank" rel="nofollow">North Attleboro</a>
                            <a class="btn btn-blue" href="https://www.northbridgemass.org/" target="_blank" rel="nofollow">Northbridge</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.nortonma.org/" target="_blank" rel="nofollow">Norton</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.town.raynham.ma.us/" target="_blank" rel="nofollow">Raynham</a>
                            <a class="btn btn-blue" href="https://www.rehobothma.gov/" target="_blank" rel="nofollow">Rehoboth</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.seekonk-ma.gov/" target="_blank" rel="nofollow">Seekonk</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.townofsomerset.org/%C2%A0" target="_blank" rel="nofollow">Somerset</a>
                            <a class="btn btn-blue" href="https://www.swanseama.gov/" target="_blank" rel="nofollow">Swansea</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.suttonma.org/" target="_blank" rel="nofollow">Sutton</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="http://www.taunton-ma.gov/%C2%A0" target="_blank" rel="nofollow">Taunton</a>
                            <a class="btn btn-blue" href="https://www.uxbridge-ma.gov/" target="_blank" rel="nofollow">Uxbridge</a>
                            <a class="btn btn-navy-blue-outline" href="https://www.webster-ma.gov/" target="_blank" rel="nofollow">Webster</a>
                        </div>
                        <div class="btn-row">
                            <a class="btn btn-navy-blue" href="https://www.westport-ma.com/" target="_blank" rel="nofollow">Westport</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection
