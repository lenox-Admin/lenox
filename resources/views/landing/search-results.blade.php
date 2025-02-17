@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
@endsection 
@section('main')
<main>
    <section class="search-filter">
        <div class="dropdown-wrapper">
            <div class="filter-container">
                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">For sale<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu filtered">
                        <h3 class="dropdown-title">For sale</h3>
                        <div class="radio-group">
                            <input type="radio" id="sale" name="radio" value="For sale">
                            <label for="sale" class="radio-label">For sale</label>

                            <input type="radio" id="property-type" name="radio" value="Property Type">
                            <label for="property-type" class="radio-label">Property Type</label>

                            <input type="radio" id="Residential-sale" name="radio" value="Residential for sale">
                            <label for="Residential-sale" class="radio-label">
                                Residential for sale</label>

                            <input type="radio" id="Commercial-sale" name="radio" value="Commercial for Sale">
                            <label for="Commercial-sale" class="radio-label">
                                Commercial for sale</label>

                            <input type="radio" id="Residential-rent" name="radio" value="Residential for rent">
                            <label for="Residential-rent" class="radio-label">
                                Residential for rent</label>

                            <input type="radio" id="Commercial-rent" name="radio" value="Commercial for rent">
                            <label for="Commercial-rent" class="radio-label">
                                Commercial for rent</label>

                                <input type="radio" id="land-sale" name="radio" value="Land for sale">
                            <label for="land-sale" class="radio-label">Land for sale</label>
                        </div>
                    </div>
                </div>

                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Price<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu Price-dropdown">
                    <h3 class="dropdown-title">Price range</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min-range">Minimum</label>
                                    <select class="form-control" id="min-range">
                                    <option>No Min</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div><div class="col-md-6">
                                <div class="form-group">
                                    <label for="max-range">Maximum</label>
                                    <select class="form-control" id="max-range">
                                    <option>No Max</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-right"><a href="#" class="blue-button">Apply</a></div>
                    </div>
                </div>

                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Beds/Baths<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu bed-bath">
                        <h3 class="dropdown-title">Bedrooms & Bathrooms</h3>
                        <label>Bedrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="Any" name="radio" value="Any">
                            <label for="Any" class="radio-label">Any</label>

                            <input type="radio" id="Studio+" name="radio" value="Studio+">
                            <label for="Studio+" class="radio-label">Studio+</label>

                            <input type="radio" id="1+" name="radio" value="1+">
                            <label for="1+" class="radio-label">1+</label>

                            <input type="radio" id="2+" name="radio" value="2+">
                            <label for="2+" class="radio-label">2+</label>

                            <input type="radio" id="3+" name="radio" value="3+">
                            <label for="3+" class="radio-label">3+</label>

                            <input type="radio" id="4+" name="radio" value="4+">
                            <label for="4+" class="radio-label">4+</label>
                        </div>
                        <label>Bathrooms</label>
                        <div class="radio-group">
                            <input type="radio" id="bath-Any" name="radio" value="Any">
                            <label for="bath-Any" class="radio-label">Any</label>

                            <input type="radio" id="bath-1+" name="radio" value="1+">
                            <label for="bath-1+" class="radio-label">1+</label>

                            <input type="radio" id="bath-2+" name="radio" value="2+">
                            <label for="bath-2+" class="radio-label">2+</label>

                            <input type="radio" id="bath-3+" name="radio" value="3+">
                            <label for="bath-3+" class="radio-label">3+</label>

                            <input type="radio" id="bath-4+" name="radio" value="4+">
                            <label for="bath-4+" class="radio-label">4+</label>

                            <input type="radio" id="bath-5+" name="radio" value="5+">
                            <label for="bath-5+" class="radio-label">5+</label>
                        </div>
                        <div class="text-right"><a href="#" class="blue-button">Apply</a></div>
                    </div>
                </div>

                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">Property type<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu property-type">
                        <h3 class="dropdown-title">Property type</h3>
                        <div class="checkbox-group">
                            <input type="checkbox" id="Houses" class="cinput">
                            <label for="Houses" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/houses-icon.svg') }}" alt="Houses"></span>
                                <span>Houses</span>
                            </label>

                            <input class="cinput" type="checkbox" id="Condos">
                            <label for="Condos" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/condos-icon.svg') }}" alt="Condos"></span>
                                <span>Condos</span>
                            </label>

                            <input class="cinput" type="checkbox" id="multi-family">
                            <label for="multi-family" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/multi-family.svg') }}" alt="Multi Family"></span>
                                <span>Multi Family</span>
                            </label>

                            <input class="cinput" type="checkbox" id="Land">
                            <label for="Land" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/land-sale.svg') }}" alt="Land"></span>
                                <span>Land</span>
                            </label>

                            <input class="cinput" type="checkbox" id="Commercial">
                            <label for="Commercial" class="checkbox-label">
                                <div class="checkbox-custom"></div>
                                <span class="checkbox-icon"><img src="{{ asset('assets/img/commercial-icon.svg') }}" alt="Commercial"></span>
                                <span>Commercial</span>
                            </label>
                        </div>
                        <div class=""><a href="#" class="blue-button w-100">Apply</a></div>
                    </div>
                </div>
                <div class="custom-dropdown">
                    <div class="custom-dropdown-toggle" onclick="toggleDropdown(this)">More<span class="custom-caret"></span></div>
                    <div class="custom-dropdown-menu more-filter">
                        <h3 class="dropdown-title">More filters</h3>
                        <div class="form-group">
                            <label for="keyword">Keyword (Comma separated)</label>
                            <input type="text" class="form-control" id="keyword" placeholder="Refine your search by entering keywords such as in-law, pool">
                        </div>
                        <div class="form-group">
                            <label for="keyword">Listing type</label>
                            <div class="radio-group">
                                <input type="radio" id="All" name="radio" value="All">
                                <label for="All" class="radio-label">All</label>

                                <input type="radio" id="agent" name="radio" value="By Agent">
                                <label for="agent" class="radio-label">By Agent</label>

                                <input type="radio" id="Owner" name="radio" value="By Owner">
                                <label for="Owner" class="radio-label">By Owner</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label>Square feet</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="No Min">
                                </div>
                            </div><div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="No Max">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label>Lot size</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                <select class="form-control" id="min-range">
                                    <option>No Min</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div><div class="col-md-6">
                                <div class="form-group">
                                <select class="form-control" id="min-range">
                                    <option>No Max</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12"><label>Year built</label></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="No Min">
                                </div>
                            </div><div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="No Max">
                                </div>
                            </div>
                        </div>
                        <div class="flex-btn"><a href="#">Reset all filters</a> <a href="#" class="blue-button">Apply</a></div>
                    </div>
                </div>
            </div>
            <a href="#" class="blue-button">Save search</a>
        </div>
    </section>
    <section>
        <div class="container-fluid">
            <div class="row">
                @if ($ads->total() > 0)
                    <div class="col-sm-12 col-md-8 col-sm-12 col-xs-12">
                        <h3 class="fw-600">Rhode Island Real Estate Properties For Sale & Rentals For Rent.</h3>
                        <p>{{ $ads->total() }} Results</p>
                        <div class="ad-box-grid-view mt-5">
                            <div class="centered">
                                <section class="cards">
                                    @foreach ($ads as $ad)
                                        <article class="card js-click-store border" style="width: 18rem;">
                                            <div class="parent">
                                                <a href="javascript:;" id="save_as_favorite_{{ $ad->id }}"
                                                    data-slug="{{ $ad->slug }}">
                                                    <span class="modern-save-indicator">
                                                        <font color="#fff">
                                                            @if (!$ad->is_my_favorite())
                                                                <i class="fa fa-star-o fa-2x"></i>
                                                            @else
                                                                <i class="fa fa-star fa-2x"></i>
                                                            @endif
                                                        </font>
                                                    </span>
                                                </a>
                                                <a href="{{ route('single_ad', $ad->slug) }}">
                                                    <ul class="bxslider" style="display:none">
                                                        @if ($ad->media_img->count() != 0)
                                                            @foreach ($ad->media_img->sortBy('image_order') as $img)
                                                                <div class="img-hover-zoom--point-zoom">
                                                                    <li><img src="{{ media_url($img, true) }}"
                                                                            alt="{{ $ad->title }}" width="100%" /></li>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <img src="https://realtyri.com/assets/img/default-ri-property.png"
                                                                alt="RI Property Rentals">
                                                        @endif
                                                    </ul>
                                                </a>
        
                                                <span class="modern-img-indicator">
                                                    <i class="fa fa-file-image-o fa"> {{ $ad->media_img->count() }}
                                                        Photos</i>
                                                    @if ($ad->user->agent_logo)
                                                        <img src="{{ url('') }}/uploads/avatar/{{ $ad->user->agent_logo }}"
                                                            class="img-logo" />
                                                    @else
                                                        <img src="https://1-800.rmellodesign.com/assets/img/logo.jpg"
                                                            class="img-logo" />
                                                    @endif
                                                </span>
        
                                                <h3>
                                                    @if ($ad->price)
                                                        <b>${{ number_format($ad->price) }}</b>
                                                    @else
                                                        Call for price.
                                                    @endif
                                                </h3>
        
                                                <p>
                                                    &nbsp;
                                                    @if (
                                                        $ad->type == 'apartment' or
                                                            $ad->type == 'condo' or
                                                            $ad->type == 'loft' or
                                                            $ad->type == 'single-family' or
                                                            $ad->type == 'multi-family' or
                                                            $ad->sale_type == 'Single-Family' or
                                                            $ad->sale_type == 'Multi-Family' or
                                                            $ad->sale_type == 'Condo')
                                                        @if ($ad->beds)
                                                            <i class="fa fa-bed"></i>&nbsp;{{ $ad->beds }}bd&nbsp;
                                                        @endif
                                                        @if ($ad->half_bath)
                                                            <i
                                                                class="fa fa-bath"></i>&nbsp;{{ $ad->attached_bath + $ad->half_bath * 0.5 }}ba
                                                        @else
                                                            <i class="fa fa-bath"></i>&nbsp;{{ $ad->attached_bath }}ba
                                                        @endif
                                                        @if ($ad->square_unit_space)
                                                            <i
                                                                class="fa fa-square"></i>&nbsp;{{ number_format($ad->square_unit_space) }}
                                                            sqft
                                                        @endif
                                                    @elseif(
                                                        $ad->type == 'office' or
                                                            $ad->type == 'flex' or
                                                            $ad->type == 'medical' or
                                                            $ad->type == 'restaurant' or
                                                            $ad->type == 'retail' or
                                                            $ad->type == 'storefront' or
                                                            $ad->type == 'industrial' or
                                                            $ad->type == 'warehouse' or
                                                            $ad->type == 'land' or
                                                            $ad->type == 'other' or
                                                            $ad->type == 'commercial')
                                                        @if ($ad->type)
                                                            <i class="fa fa-home"></i>&nbsp;{{ ucwords($ad->type) }}
                                                        @endif
                                                        @if ($ad->building_size)
                                                            <i
                                                                class="fa fa-building"></i>&nbsp;{{ number_format($ad->building_size) }}
                                                            sqft
                                                        @endif
                                                        @if ($ad->square_unit_space)
                                                            <i
                                                                class="fa fa-square"></i>&nbsp;{{ number_format($ad->square_unit_space) }}
                                                            sqft
                                                        @endif
                                                    @elseif($ad->sale_type == 'land_sale')
                                                        Land Icons
                                                    @else
                                                        Other Icons
                                                    @endif
                                                </p>
        
                                                <p>&nbsp;{{ $ad->street_num }} @if ($ad->street_num2)
                                                        - {{ $ad->street_num2 }}
                                                    @endif {{ $ad->street_name }}
                                                    {{ $ad->street_type }} <br />&nbsp;{{ @$ad->city->city_name }},
                                                    {{ @$ad->state->state_name }} {{ $ad->zipcode }}</p>
                                                &nbsp;{{ $ad->comment, 0, 64 }}</p>
                                                <p style="color:#999999"; align="center">Presented
                                                    By:<br />{{ ucwords($ad->user->name) }}<br />
                                                    {{ ucwords($ad->user->company) }}
                                            </div>
                                        </article>
                                    @endforeach
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div id="map" class="mobile-nav"></div>
                        <a href="javascript:google.maps.event.trigger(markers[0],'click');">Open Info Window</a>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <h2><i class="fa fa-info-circle"></i> @lang('app.search_not_found') </h2>
                    </div>
                @endif
            </div>
        </div>
        <div class="container">
            <div class="col-xs-12">
                {{ $ads->appends(request()->input())->links() }}
            </div>
        </div>
    </section>
</main>
@endsection 
@section('page-js')
{{-- <script src="https://code.jquery.com/jquery-1.12.4.js"></script> --}}
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

<script src="{{ asset('assets/js/jquery.bxslider.js') }}"></script>
<script src="{{ asset('assets/js/jquery.backstretch.js') }}"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&loading=async&callback=initMap"></script>

<script>
    function toggleDropdown(clickedElement) {
        let dropdown = clickedElement.closest(".custom-dropdown");
        let isOpen = dropdown.classList.contains("open");

        // Close all dropdowns before opening the selected one
        document.querySelectorAll(".custom-dropdown").forEach(function (drop) {
            drop.classList.remove("open");
        });

        // Toggle this dropdown
        if (!isOpen) {
            dropdown.classList.add("open");
        }
    }

    function submitInputs(buttonElement) {
        let dropdown = buttonElement.closest(".custom-dropdown");
        let inputs = dropdown.querySelectorAll(".dropdown-input");

        let input1 = inputs[0].value;
        let input2 = inputs[1].value;

        alert("Input 1: " + input1 + "\nInput 2: " + input2);
        dropdown.classList.remove("open");
    }

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        if (!event.target.closest(".custom-dropdown")) {
            document.querySelectorAll(".custom-dropdown").forEach(function (drop) {
                drop.classList.remove("open");
            });
        }
    });

    $(document).ready(function() {
        function watchSearchBox() {
            const observer = new MutationObserver(() => {
                if ($(".navbar .search-box").length > 0) {
                    $("body").addClass("has-searchbar");
                } else {
                    $("body").removeClass("has-searchbar");
                }
            });

            observer.observe(document.body, { childList: true, subtree: true });
        }

        watchSearchBox();
    });
</script>
<script>
    window.onload = function() {
        initMap();
    };
    $(document).ready(function () {
        // Initialize bxSlider
        $('.bxslider').show().bxSlider({
            minSlides: 1,
            maxSlides: 1,
            slideWidth: 300,
            slideMargin: 3,
            adaptiveHeight: true,
            responsive: true,
            pager: false,
            preloadImages: 'all'
        });

        // Handle sorting
        $('#sortBySelect').change(function () {
            const formInput = $('#listingFilterForm').serialize();
            window.location.href = '{{ route('listing') }}?' + formInput + '&sortBy=' + $(this).val();
        });
    });

    // Load ads data
    const ads = {!! json_encode($map_ads->toArray()) !!};
    const icon1 = "{{ asset('assets/img/house-icon.png') }}";
    const markers = [];

    function initMap() {
        const map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 41.8333491, lng: -71.4409135 },
            zoom: 10
        });

        const geocoder = new google.maps.Geocoder();

        ads.forEach(ad => {
            const address = `${ad.street_num} ${ad.street_name} ${ad.city?.city_name}, ${ad.state?.state_name}`;
            geocodeAddress(geocoder, map, ad, address);
        });

        addHoverEffects();
    }

    function geocodeAddress(geocoder, map, ad, address) {
        geocoder.geocode({ 'address': address }, function (results, status) {
            if (status === 'OK') {
                const marker = new google.maps.Marker({
                    map,
                    position: results[0].geometry.location,
                    icon: icon1,
                    animation: google.maps.Animation.DROP
                });

                // Info window
                const infowindow = new google.maps.InfoWindow({
                    content: getInfoWindowContent(ad)
                });

                // Event Listeners
                marker.addListener('mouseover', () => {
                    infowindow.open(map, marker);
                    highlightListing(ad.id);
                });

                marker.addListener('mouseout', () => {
                    infowindow.close();
                    removeHighlight(ad.id);
                });

                marker.addListener('click', () => {
                    map.setZoom(13);
                    map.setCenter(marker.getPosition());
                    infowindow.open(map, marker);
                });

                markers.push(marker);
            } else {
                console.error(`Geocode failed: ${status}`);
            }
        });
    }

    function getInfoWindowContent(ad) {
        return `
            <div style="float:left">
                <img src="https://1-800.lenoxproperty.com/uploads/images/${ad.media_img[0]?.media_name}" width="250" height="165">
            </div>
            <br />$${formatNumber(ad.price)}
            <br />${ad.beds}bd | ${ad.attached_bath}ba
            <br />${ad.street_num} ${ad.street_name} ${ad.street_type}, ${ad.city}, ${ad.state}
            <br />${ad.square_unit_space} sqft
            <br /><br />
            <a target="_blank" href="https://1-800.lenoxproperty.com/real-estate/${ad.slug}">View Details</a>
        `;
    }

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function highlightListing(id) {
        $("#listing_" + id).css({
            "border-color": "#1C3881",
            "border-width": "1px",
            "border-style": "solid"
        });
    }

    function removeHighlight(id) {
        $("#listing_" + id).css({
            "border-color": "",
            "border-width": "",
            "border-style": ""
        });
    }

    function addHoverEffects() {
        document.querySelectorAll(".js-click-store").forEach(el => {
            el.addEventListener('mouseover', openMarker, false);
        });
    }

    function openMarker() {
        markers.forEach(marker => {
            // console.log(marker);
        });
    }
</script>


@endsection