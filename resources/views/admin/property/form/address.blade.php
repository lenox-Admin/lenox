@extends('layout-new.main')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
@endsection

@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            <div class="main-content pt-3">
                <div id="page-wrapper">
                    <div class="container-fluid">
                        <div class="row">
                            @include('admin.property.include.sidebar')
                            <!-- Main Content -->
                            <div class="col-sm-10">
                                <input type="hidden" class="form-control" id="street-full" name="street_full" placeholder="ex: Washington Avenue" autocomplete="address-line2">

                                <form action="{{ url()->current() }}" method="POST" id="propertyForm">
                                    @csrf
                                    <input type="hidden" name="latitude" id="latitude" value="{{ $ad->latitude ?? null }}">
                                    <input type="hidden" name="longitude" id="longitude" value="{{ $ad->longitude ?? null}}">

                                    <div class="custom-box">
                                        <p class="heading-line">Enter your property address
                                            <span>Use the search bar to fill in your address quickly.</span>
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="autocomplete" name="autocomplete" placeholder="Enter your search">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div id="map" style="width: 100%; height: 400px; margin-bottom: 20px;"></div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="street-number" class="form-label">Street Number *</label>
                                                            <input type="text" class="form-control" id="street-number" name="street_num" placeholder="ex: 94" required value="{{ $ad->street_num ?? '' }}" autocomplete="address-line1">
                                                            <div class="invalid-feedback">Please enter a valid street number.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="street-name" class="form-label">Street Name *</label>
                                                            <input type="text" class="form-control" id="street-name" name="street_name" placeholder="ex: Washington St" value="{{ $ad->street_name ?? '' }}" required>
                                                            <div class="invalid-feedback">Please enter a valid street name.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="street-type" class="form-label">Street Type</label>
                                                            <input type="text" class="form-control" id="street-type" name="street_type" value="{{ $ad->street_type ?? '' }}" placeholder="ex: Avenue">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="unit-num" class="form-label">Unit No</label>
                                                            <input type="text" class="form-control" id="unit-num" name="unit_no" placeholder="Enter Unit Number" value="{{ $ad->unit_no ?? '' }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="neighborhood" class="form-label">Neighborhood</label>
                                                            <input type="text" class="form-control" id="neighborhood" name="neighborhood" placeholder="Enter Neighborhood" value="{{ $ad->neighborhood ?? '' }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="zip" class="form-label">Zip *</label>
                                                            <input type="number" class="form-control zipcode-input" id="zip" name="zipcode" placeholder="ex: 10001" value="{{ $ad->zipcode ?? '' }}" required>
                                                            <div class="invalid-feedback">Please enter a valid zipcode.</div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="city-select" class="form-label">City *</label>
                                                            <select class="form-control" id="city-select" name="city_id" required>
                                                                <option value="" disabled selected>Select a City</option>
                                                                @foreach (\App\City::getAllCities() as $item)
                                                                    <option value="{{ $item->id }}" data-city="{{ $item->city_name }}"
                                                                        data-state="{{ $item->state->state_name ?? '' }}"
                                                                        {{ (@$ad->city_id != $item->id) ?: 'selected' }}>
                                                                        {{ $item->city_name }}, &nbsp;{{ $item->state->state_name ?? '' }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">Please select a city.</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="state-select" class="form-label">State *</label>
                                                            <select class="form-control" id="state-select" name="state_id" required>
                                                                <option value="" disabled selected>Select a State</option>
                                                                {{-- <option value="3965"  {{ (@$ad->state_id != 3965) ?: 'selected' }}>Rhode Island</option> --}}
                                                                {{-- TODO needs to make this dynamic as of now on edit page it stored as 1 state_id --}}
                                                                @foreach (\App\State::getAllStates() as $item)
                                                                    <option value="{{ $item->id }}" {{ @$ad->state_id == $item->id ? 'selected':'' }}>{{ $item->state_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">Please select a state.</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @include('admin.property.include.buttons')
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-js')
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>

<script src="{{ asset('assets/js/property.js?version=1.0.1') }}"></script>

<script>
    // === Blade data passed to JS ===
    const cityStateMap = @json(
        \App\City::with('state')->get()->pluck('state_id', 'id')
    );

    const stateOptions = @json(
        \App\State::get()->mapWithKeys(fn($s) => [$s->id => $s->state_name])
    );

    let map, marker, autocomplete, geocoder;
    let placeSelected = false;

    function initMap() {
        let lat = parseFloat($('#latitude').val());
        let lng = parseFloat($('#longitude').val());

        if (isNaN(lat) || isNaN(lng)) {
            lat = 41.5801;
            lng = -71.4774;
        }

        const initialPos = { lat, lng };

        map = new google.maps.Map(document.getElementById('map'), {
            center: initialPos,
            zoom: 13,
        });

        marker = new google.maps.Marker({
            map: map,
            position: initialPos,
            draggable: true,
        });

        geocoder = new google.maps.Geocoder();

        autocomplete = new google.maps.places.Autocomplete(
            document.getElementById('autocomplete'),
            { types: ['geocode'] }
        );

        autocomplete.setFields(['address_component', 'geometry']);

        autocomplete.addListener('place_changed', function () {
            const place = autocomplete.getPlace();
            if (place.geometry && place.geometry.location) {
                const loc = place.geometry.location;
                $('#latitude').val(loc.lat().toFixed(7));
                $('#longitude').val(loc.lng().toFixed(7));

                map.setCenter(loc);
                map.setZoom(15);
                marker.setPosition(loc);

                updateAddressFields(place.address_components);
                placeSelected = true;
            } else {
                const inputVal = $('#autocomplete').val();
                if (inputVal) {
                    geocoder.geocode({ address: inputVal }, function (results, status) {
                        if (status === 'OK' && results[0]) {
                            const location = results[0].geometry.location;
                            $('#latitude').val(location.lat().toFixed(7));
                            $('#longitude').val(location.lng().toFixed(7));
                            map.setCenter(location);
                            map.setZoom(15);
                            marker.setPosition(location);
                            updateAddressFields(results[0].address_components);
                        } else {
                            alert("Could not geocode address. Please try again.");
                        }
                    });
                }
            }
        });

        google.maps.event.addListener(marker, 'dragend', function () {
            const position = marker.getPosition();
            $('#latitude').val(position.lat().toFixed(7));
            $('#longitude').val(position.lng().toFixed(7));
            geocoder.geocode({ location: position }, function (results, status) {
                if (status === 'OK' && results[0]) {
                    $('#autocomplete').val(results[0].formatted_address);
                    updateAddressFields(results[0].address_components);
                }
            });
        });

        google.maps.event.addListener(map, 'click', function (event) {
            const pos = event.latLng;
            marker.setPosition(pos);
            map.panTo(pos);
            $('#latitude').val(pos.lat().toFixed(7));
            $('#longitude').val(pos.lng().toFixed(7));
            geocoder.geocode({ location: pos }, function (results, status) {
                if (status === 'OK' && results[0]) {
                    $('#autocomplete').val(results[0].formatted_address);
                    updateAddressFields(results[0].address_components);
                }
            });
        });
    }

    function updateAddressFields(components) {
        const getComponent = (type) => {
            const comp = components.find(c => c.types.includes(type));
            return comp ? comp.long_name : '';
        };

        const getCity = () => {
            const cityTypes = ['locality', 'sublocality', 'postal_town', 'administrative_area_level_2'];
            for (const type of cityTypes) {
                const comp = components.find(c => c.types.includes(type));
                if (comp) return comp.long_name;
            }
            return '';
        };

        const fullRoute = getComponent('route');
        let streetName = fullRoute;
        let streetType = '';

        if (fullRoute) {
            const parts = fullRoute.split(' ');
            if (parts.length > 1) {
                streetType = parts.pop();
                streetName = parts.join(' ');
            }
        }

        $('#street-number').val(getComponent('street_number'));
        $('#street-name').val(streetName);
        $('#street-type').val(streetType);
        $('#neighborhood').val(getComponent('neighborhood'));
        $('#zip').val(getComponent('postal_code'));

        const city = getCity();
        const state = getComponent('administrative_area_level_1');

        if (city && state) {
            $('#city-select option').each(function () {
                const optionCity = $(this).data('city');
                const optionState = $(this).data('state');

                if (optionCity === city && optionState === state) {
                    $(this).prop('selected', true);
                    const cityId = $(this).val();
                    const matchedStateId = cityStateMap[cityId];
                    if (matchedStateId) {
                        $('#state-select').val(matchedStateId);
                    }
                    return false;
                }
            });
        }
    }

    $(document).ready(function () {
        initMap();

        // When city is manually changed, update state
        $('#city-select').on('change', function () {
            const selectedCityId = $(this).val();
            const stateId = cityStateMap[selectedCityId];
            if (stateId) {
                $('#state-select').val(stateId);
            }
        });
    });
</script>


@endsection
