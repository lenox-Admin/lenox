@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    @endsection @section('main')
    <main>
        @include('components.landing.landing-banner')

        @include('components.landing.landing-section2')

        @include('components.landing.landing-section3')

        @include('components.landing.landing-section4')

        @include('components.landing.landing-section5')

        @include('components.landing.landing-section6')

        @include('components.landing.sign-up-form')
    </main>
    @endsection 
    @section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initAutocomplete"></script>
    <script>
        function initAutocomplete() {
            var input = $('#searchTerms')[0]; // Get the input field
            var autocomplete = new google.maps.places.Autocomplete(input);
            var placeSelected = false; // Track if a valid place was selected

            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();

                if (!place.geometry) {
                    console.log("No details available for input: " + place.name);
                    return;
                }

                placeSelected = true; // Mark that a place has been selected

                // Get address components
                var address_components = place.address_components;

                // Loop through components and populate the hidden fields
                address_components.forEach(function(component) {
                    var types = component.types;
                    if (types.includes("street_number")) {
                        $('#street_number').val(component.long_name);
                    }
                    if (types.includes("route")) {
                        $('#street_name').val(component.long_name);
                    }
                    if (types.includes("street_address")) {
                        $('#street_type').val(component.long_name);
                    }
                    if (types.includes("locality")) {
                        $('#city').val(component.long_name);
                    }
                    if (types.includes("administrative_area_level_1")) {
                        $('#state').val(component.long_name);
                    }
                    if (types.includes("postal_code")) {
                        $('#zipcode').val(component.long_name);
                    }
                });

                // Optional: Set hidden address field for full address
                // $('#address_hidden').val(place.formatted_address);
                
                // Optional: Auto-submit the form after selecting a place
                // $('#real-estate-form').submit();
            });

            // Prevent form submission on Enter **unless** a place was selected
            $('#searchTerms').on('keydown', function(event) {
                if (event.key === 'Enter' && !placeSelected) {
                    event.preventDefault();
                }
            });
        }

    </script>
@endsection
