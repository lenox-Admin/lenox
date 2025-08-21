@extends('layout-new.main') 
@section('title') 
@if( ! empty($title)) {{ $title }} | @endif 
@parent 
@endsection 

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
<style>
    .pac-container {
        z-index: 9999 !important;
        position: absolute !important;
    }
    
    #map {
        height: 155vh !important;
    }
</style>
@endsection

@section('main')

<?php 
    $title = 'Open Houses';
?>

@section('description', 'View upcoming open houses in Rhode Island. Get open house times and dates for RI open house listings')
@section('keywords', 'Open, House, Rhode Island, time, date, listings, RI')
@section('robots', 'index, follow')
@section('revisit-after', 'content="3 days')

<main>
    <section>
        <div class="container-fluid">
            <div class="row">
                @if ($ads->count() > 0)
                    <div class="col-sm-12 col-md-8 col-sm-12 col-xs-12 property-card-map">
                        @php
                            $headingTitle = 'Open Houses';
                            $searchQuery = request()->get('q', '');
                            $searchCity = request()->get('city', '');
                            $searchZipcode = request()->get('zipcode', '');
                            
                            if ($searchCity) {
                                $headingTitle = ucwords($searchCity) . ' Open Houses';
                            } elseif ($searchZipcode) {
                                $headingTitle = $searchZipcode . ' Open Houses';
                            } elseif ($searchQuery) {
                                $headingTitle = ucwords($searchQuery) . ' Open Houses';
                            } else {
                                $headingTitle = 'Rhode Island Open Houses';
                            }
                        @endphp
                        <h3>{{ $headingTitle }}</h3>
                        <div class="record-filter-block">
                            <span class="total-result">{{ $ads->count() }}
                                @if ($ads->count() == 1)
                                    open house
                                @else
                                    open houses
                                @endif
                            </span>
                        </div>
                        
                        <div class="ad-box-grid-view mt-3">
                            <div class="centered">
                                <section class="cards">
                                    @foreach ($ads as $ad)
                                        <article class="card">
                                            <div class="parent">
                                                <a href="javascript:;" id="save_as_favorite_{{ $ad->id }}"
                                                    class="save_as_favorite" data-slug="{{ $ad->slug }}">
                                                    <span class="modern-save-indicator">
                                                        @if (!$ad->is_my_favorite())
                                                            <img src="{{ asset('assets/img/heart-rounded.svg') }}" alt="heart icon">
                                                        @else
                                                            <img src="{{ asset('assets/img/heart-rounded-checked.svg') }}" alt="heart icon">
                                                        @endif
                                                    </span>
                                                </a>
                                                <div>
                                                    <div class="slider-container">
                                                        <div class="slider">
                                                            @if ($ad->media_img->count() != 0)
                                                                @foreach ($ad->media_img->sortBy('image_order') as $img)
                                                                    <div class="slide">
                                                                        <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                                            <img src="{{ media_url($img) }}" alt="{{ $ad->title }}">
                                                                        </a>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <div class="slide">
                                                                    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                                        <img src="{{ asset('uploads/placeholder.png') }}" alt="{{ $ad->title }}">
                                                                    </a>
                            </div>
                        @endif
                                                        </div>
                                                        <button type="button" class="slide-prev">
                                                            <img src="{{ asset('assets/img/slide-nav-arrow.svg') }}" alt="navigation arrow">
                                                        </button>
                                                        <button type="button" class="slide-next">
                                                            <img src="{{ asset('assets/img/slide-nav-arrow.svg') }}" alt="navigation arrow">
                                                        </button>
                                                        <div class="slider-bottom">
                                                        <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                            <div class="owner-details">
                                                                <div class="img-container">
                                                                    <div class="owner-image">
                                                                        <img src="{{ @$ad->user->get_photo() }}"
                                                                            alt="user image">
                                                                    </div>
                                                                    <div class="owner-company">
                                                                        @if (!empty($ad->user->agent_logo))
                                                                            <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo">
                                                                        @else
                                                                            <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="owner-info">
                                                                    <h4>{{ ucwords(@$ad->user->full_name) }}</h4>
                                                                    @if (@$ad->user->is_landlord())
                                                                        <span style="color: #7DACD6; font-weight:700">
                                                                            {{ $ad->rent_or_sale_by_text }}
                                                                        </span>
                                @else 
                                                                        <p>{{ ucwords(@$ad->user->company) }}</p>
                                @endif
                                                                </div>
                                                            </div>
                                                            </a>
                                                            @if ($ad->openhouse_date && \Carbon\Carbon::parse($ad->openhouse_date)->toDateString() >= now()->toDateString())
                                                                <div class="property-type-details">
                                                                    <img src="{{ asset('assets/img/home-outline.svg') }}" alt="home">
                                                                    @php
                                                                        $formattedTime = formateOpenHouseTime($ad->openhouse_time, $ad->openhouse_finish);
                                                                    @endphp
                                                                    <div class="open-house">Open House: {{ date("m/d", strtotime($ad->openhouse_date)) }}{{ $formattedTime ? ', ' . $formattedTime : '' }} </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        
                        </div>
                    </div>
                                                <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                    <div class="inline-details listing">
                                                        <h3 class="property-price">
                                                            @if ($ad->price)
                                                                ${{ number_format($ad->price) }}
                                                                @if ($ad->category == 'commercial_rental')
                                                                <span style="font-size:14px;">
                                                                    {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                                </span>
                                                                @endif
                                                            @else
                                                                Call for price.
                                                            @endif
                                                        </h3>
                                                        <div class="property-info">
                                                            @if (in_array($ad->category, ['commercial_rental', 'commercial_sale', 'land_sale']))
                                                                {{-- Land --}}
                                                                @if ($ad->category == 'land_sale')
                                                                    @if ($ad->lot_size)                                                    
                                                                        <div class="additional-info">
                                                                            <div class="info-value">{{ number_format($ad->lot_size) }}</div>
                                                                            <p>{{ (@$ad->lot_size_unit == 'acre') ? 'acre' : 'sq. ft.' }}</p>
                                                                        </div>
                                                                    @endif
                                                                @endif

                                                                {{-- Commercial Rental --}}
                                                                @if ($ad->category == 'commercial_rental')
                                                                    @if ($ad->space_available)
                                                                        <div class="additional-info">
                                                                            <div class="info-value">{{ number_format($ad->space_available) }}</div>
                                                                            <p>Sq Ft</p>
                                                                        </div>
                                                                    @endif
                                                                    @if ($ad->sale_type_text)
                                                                        <div class="additional-info">
                                                                            <div class="info-value">{{ $ad->sale_type_text }}</div>
                                                                            <p>type</p>
                        </div>
                                                                    @endif
                                                                @endif

                                                                {{-- Commercial Sale --}}
                                                                @if ($ad->category == 'commercial_sale')
                                                                    @if ($ad->building_size)
                                                                        <div class="additional-info">
                                                                            <div class="info-value">{{ number_format($ad->building_size) }}</div>
                                                                            <p>Sq Ft</p>
                                                                        </div>
                                @endif
                                                                    @if ($ad->sale_type_text)
                                                                        <div class="additional-info">
                                                                            <div class="info-value">{{ $ad->sale_type_text }}</div>
                                                                            <p>type</p>
                                                                        </div>
                                @endif
                                @endif
                                                            @else
                                                                {{-- Residential / Condo --}}
                                                                @if (isset($ad->beds) && $ad->beds !== '')
                                                                    <div class="additional-info">
                                                                        <div class="info-value">{{ ($ad->beds == 0) ? 'Studio' : $ad->beds }}</div>
                                                                        <p>bed</p>
                                                                    </div>
                                @endif

                                                                @php
                                                                    $halfBath = (is_numeric($ad->half_bath) && $ad->category == 'residential_rental') ? ($ad->half_bath * 0.5) : (is_numeric($ad->half_bath) ? $ad->half_bath : 0);
                                                                    $attachedBath = is_numeric($ad->attached_bath) ? $ad->attached_bath : 0;
                                                                    $baths = $attachedBath + $halfBath;
                                                                @endphp
                                                                @if ($baths)
                                                                    <div class="additional-info">
                                                                        <div class="info-value">{{ $baths }}</div>
                                                                        <p>bath</p>
                                                                    </div>
                                @endif

                                                                @if ($ad->square_unit_space)
                                                                    <div class="additional-info">
                                                                        <div class="info-value">{{ number_format($ad->square_unit_space) }}</div>
                                                                        <p>Sq Ft</p>
                                                                    </div>
                                @endif
                            @endif
                        </div>
                                                    </div>
                                                </a>
                                                <div class="inline-details sub-details">
                                                    <div class="additional-info address-info">
                                                        {{ abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . "\n" .
                                                            $ad->city?->city_name . ', ' . $ad->state?->state_name . ' ' . $ad->zipcode) }}
                                                    </div>
                                                    @if (!in_array($ad->category, ['commercial_rental', 'commercial_sale']))
                                                        <div class="additional-info">
                                                            {{ $ad->sale_type_text }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div id="map" class="mobile-nav"></div>
                    </div>
                @else
                    @php
                        $headingTitle = 'Open Houses';
                        $searchQuery = request()->get('q', '');
                        $searchCity = request()->get('city', '');
                        $searchZipcode = request()->get('zipcode', '');
                        
                        if ($searchCity) {
                            $headingTitle = ucwords($searchCity) . ' Open Houses';
                        } elseif ($searchZipcode) {
                            $headingTitle = $searchZipcode . ' Open Houses';
                        } elseif ($searchQuery) {
                            $headingTitle = ucwords($searchQuery) . ' Open Houses';
                        } else {
                            $headingTitle = 'Rhode Island Open Houses';
                        }
                    @endphp
                    <div class="col-sm-12 col-md-12">
                        <h3>{{ $headingTitle }}</h3>
                        <div class="no-result-found">
                            <img src="{{ asset('assets/img/search-grey.svg') }}" alt="search">
                            <h3 class="info-index">No open houses found.</h3>
                            @if($searchQuery || $searchCity || $searchZipcode)
                                <p>We couldn't find any open houses matching "{{ $searchQuery ?: $searchCity ?: $searchZipcode }}" in Rhode Island. Please try searching something else.</p>
                            @else
                                <p>No open houses are currently scheduled in Rhode Island. Please check back later.</p>
                                @endif
                        </div>
                    </div>
                @endif
                </div>
        </div>
    </section>
</main>
@endsection

@section('page-js')
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap"></script>
<script>
    $(document).ready(function(){
        // Initialize property card sliders and interactions
        if (typeof initializePropertyCards === 'function') {
            initializePropertyCards();
        }
        
        // Favorite functionality
        $('.save_as_favorite').on('click', function(e) {
            e.preventDefault();
            let slug = $(this).data('slug');
            let element = $(this);
            
            $.ajax({
                url: "{{ route('save_ad_as_favorite') }}",
                method: 'POST',
                data: {
                    slug: slug,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        let heartImg = element.find('img');
                        if (response.action === 'added') {
                            heartImg.attr('src', "{{ asset('assets/img/heart-rounded-checked.svg') }}");
                        } else {
                            heartImg.attr('src', "{{ asset('assets/img/heart-rounded.svg') }}");
                        }
                    }
                }
            });
        });
    });
    
    // Google Maps initialization - matching other listing pages exactly
    var ads = {!! json_encode($map_ads->toArray()) !!};
    console.log(ads);
    
    var icon1 = "{{ asset('assets/img/house-icon.png') }}";
    var icon2 = "https://maps.google.com/mapfiles/ms/icons/green-dot.png";
    var markers = [];
    
    function initMap() {
        var map = new google.maps.Map(document.getElementById('map'), {
            center: new google.maps.LatLng(41.8333491, -71.4409135),
            zoom: 11
        });
        
        var geocoder = new google.maps.Geocoder();
        
        for(var o in ads) {
            slug = ads[o].slug;
            title = ads[o].title;
            price = ads[o].price;
            street_num = ads[o].street_num;
            street_name = ads[o].street_name;
            street_type = ads[o].street_type;
            if(street_type) {
                street_type = street_type.charAt(0).toUpperCase() + street_type.slice(1);
            }
            city = ads[o].new_city;
            state = ads[o].new_state;
            console.log(street_num + ' ' + street_name + ' ' + city + ' ' + state);
            type = ads[o].type;
            beds = ads[o].beds;
            attached_bath = ads[o].attached_bath;
            square_unit_space = ads[o].square_unit_space;
            openhouse_date = ads[o].openhouse_date;
            openhouse_time = ads[o].openhouse_time;
            var text = document.createElement('text');
            
            var point = new google.maps.LatLng(latitude, longitude);
            var infowindow = new google.maps.InfoWindow(), marker, latitude, longitude;
            var link = "http://1-800.lenoxproperty.com/real-estate/";
            
            address = street_num + ' ' + street_name + ' ' + city + ' ' + state;
            
            geocodeAddress(geocoder, map, openhouse_date, openhouse_time, type, price, beds, attached_bath, street_num, street_name, street_type, city, state, square_unit_space, slug);
            
            function geocodeAddress(geocoder, resultsMap, openhouse_date, openhouse_time, type, price, beds, attached_bath, street_num, street_name, street_type, city, state, square_unit_space, slug) {
                geocoder.geocode({'address': address}, function(results, status) {
                    if (status === 'OK') {
                        resultsMap.setCenter(results[0].geometry.location);
                        var marker = new google.maps.Marker({
                            map: resultsMap,
                            position: results[0].geometry.location,
                            icon: icon1,
                            animation: google.maps.Animation.DROP,
                            infowindow: infowindow
                        });
                        
                        google.maps.event.addListener(marker, 'click', function(e) {
                            var contentString = "<div style='max-width: 300px;'>" +
                                '<h5 style="margin: 0 0 10px 0; color: #333;">' + title + '</h5>' +
                                '<p style="margin: 0 0 5px 0; font-weight: bold; color: #e74c3c;">$' + (price ? price.toLocaleString() : 'Call for price') + '</p>';
                            
                            if(beds || attached_bath || square_unit_space) {
                                contentString += '<p style="margin: 0 0 5px 0; color: #666;">';
                                if(beds) contentString += beds + 'bd ';
                                if(attached_bath) contentString += '| ' + attached_bath + 'ba ';
                                if(square_unit_space) contentString += '| ' + square_unit_space + 'sqft';
                                contentString += '</p>';
                            }
                            
                            contentString += '<p style="margin: 0 0 5px 0; color: #666;">' + 
                                street_num + ' ' + street_name + ' ' + street_type + ' ' + city + ', ' + state + '</p>';
                            
                            if(openhouse_date && openhouse_time) {
                                var date = new Date(openhouse_date);
                                var dateStr = date.toLocaleDateString();
                                contentString += '<p style="margin: 0 0 10px 0; color: #e74c3c; font-weight: bold;">Open House: ' + dateStr + ' at ' + openhouse_time + '</p>';
                            }
                            
                            contentString += '<a target="_blank" href="' + link + slug + '">View Details</a></div>';
                            
                            infowindow.setContent(contentString);
                            infowindow.open(map, this);
                        });
                        
                        google.maps.event.addListener(marker, 'click', function (marker, i) {
                            if ($('#info-container').css('display') == 'block') {
                                $('#info-container').css('display', 'none');
                            } else {
                                $('#info-container').css('display', 'block');
                            }
                        });
                        
                        markers.push(marker);
                    } else {
                        console.warn('Geocode was not successful for the following reason: ' + status);
                    }
                });
            }
        }
    }
    
    function doNothing() {}
</script>
@endsection