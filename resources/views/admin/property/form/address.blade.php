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
                                <form action="{{ url()->current() }}" method="POST" id="propertyForm">
                                    @csrf
                                    <input type="hidden" name="nextStep" value="2">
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
                                                            <input type="text" class="form-control" id="street-name" name="street_name" placeholder="ex: Washington St" value="{{ $ad->street_name ?? '' }}" required autocomplete="address-line2">
                                                            <div class="invalid-feedback">Please enter a valid street name.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="street-type" class="form-label">Street Type *</label>
                                                            <select class="form-control" id="street-type" name="street_type" required>
                                                                <option value="" disabled selected>Select a Street Type</option>
                                                                @foreach (\App\Constants::STREET_TYPES as $item)
                                                                    <option value="{{ $item }}" {{ (@$ad->street_type != $item) ?: 'selected' }} >{{ $item }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">Please enter a valid street type.</div>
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
                                                            <input type="number" class="form-control" id="zip" name="zipcode" placeholder="ex: 10001" value="{{ $ad->zipcode ?? '' }}" required>
                                                            <div class="invalid-feedback">Please enter a valid zipcode.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="city-select" class="form-label">City *</label>
                                                            <select class="form-control" id="city-select" name="city_id" required>
                                                                <option value="" disabled selected>Select a City</option>
                                                                @foreach (\App\City::getAllCities() as $item)
                                                                    <option value="{{ $item->id }}"  {{ (@$ad->city_id != $item->id) ?: 'selected' }}>{{ $item->city_name }}</option>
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
                                                                <option value="1" {{ @$ad->state_id == 1 ? 'selected':'' }}>Rhode Island</option>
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
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAgXZt6_tFRNYQg505VTZFiDuUEIa3j954&libraries=places"></script>
<script src="{{ asset('assets/js/property.js') }}"></script>
<script>

    let map, marker, autocomplete;

    function initMap() {
        // Initialize the map
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 41.5801, lng:  -71.4774 }, // Default center (San Francisco)
            zoom: 13
        });

        // Initialize a marker
        marker = new google.maps.Marker({
            map: map,
            draggable: true
        });

        // Initialize the autocomplete
        autocomplete = new google.maps.places.Autocomplete(
            $('#autocomplete')[0],
            { types: ['geocode'] }
        );

        autocomplete.setFields(['address_component', 'geometry']);

        // On place selection, update map and fields
        autocomplete.addListener('place_changed', function () {
            const place = autocomplete.getPlace();

            if (place.geometry) {
                // Update map
                map.setCenter(place.geometry.location);
                map.setZoom(15);
                marker.setPosition(place.geometry.location);
            }

            updateAddressFields(place.address_components);
        });

        // Add event listener to marker for manual drag
        google.maps.event.addListener(marker, 'dragend', function () {
            const position = marker.getPosition();

            // Geocode the dragged position
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({ location: position }, function (results, status) {
                if (status === 'OK' && results[0]) {
                    updateAddressFields(results[0].address_components);

                    // Update autocomplete input
                    $('#autocomplete').val(results[0].formatted_address);
                }
            });
        });

        // Click map to place marker
        google.maps.event.addListener(map, 'click', function (event) {
            marker.setPosition(event.latLng);
            map.panTo(event.latLng);

            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({ location: event.latLng }, function (results, status) {
                if (status === 'OK' && results[0]) {
                    updateAddressFields(results[0].address_components);
                    $('#autocomplete').val(results[0].formatted_address);
                }
            });
        });
    }

    // Update address fields
    function updateAddressFields(components) {        
        const getAddressComponent = (type) => {
            const component = components.find(c => c.types.includes(type));
            return component ? component.long_name : '';
        };

        // Populate fields
        $('#street-number').val(getAddressComponent('street_number'));
        $('#street-name').val(getAddressComponent('route'));
        $('#neighborhood').val(getAddressComponent('neighborhood'));
        $('#zip').val(getAddressComponent('postal_code'));
        const cityName = getAddressComponent('locality');
        const stateName = getAddressComponent('administrative_area_level_1');
        
        if(cityName) {
            $('#city-select option').each(function () {                
                if ($(this).text().trim().toLowerCase() === cityName.trim().toLowerCase()) {
                    $(this).prop('selected', true); // Select the option
                    return false; // Break the loop
                }
            });
        }
        if(stateName) {
            $('#state-select option').each(function () {
                if ($(this).text().trim().toLowerCase() === stateName.trim().toLowerCase()) {
                    $(this).prop('selected', true); // Select the option
                    return false; // Break the loop
                }
            });
        }
    }

    // Initialize the autocomplete on window load
    $(document).on('ready', function () {
        initMap();
    });
</script>
@endsection
