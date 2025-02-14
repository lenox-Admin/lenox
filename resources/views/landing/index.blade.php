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
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initAutocomplete" async defer></script>
    <script>
        function initAutocomplete() {
            var input = document.getElementById('searchTerms');
            var autocomplete = new google.maps.places.Autocomplete(input);

            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                
                if (!place.geometry) {
                    console.log("No details available for input: " + place.name);
                    return;
                }

                // Get address components
                var address_components = place.address_components;

                // Loop through components and populate the hidden fields
                address_components.forEach(function(component) {
                    var types = component.types;
                    if (types.includes("street_number")) {
                        document.getElementById('street_number').value = component.long_name;
                    }
                    if (types.includes("route")) {
                        document.getElementById('street_name').value = component.long_name;
                    }
                    if (types.includes("street_address")) {
                        document.getElementById('street_type').value = component.long_name;
                    }
                    if (types.includes("locality")) {
                        document.getElementById('city').value = component.long_name;
                    }
                    if (types.includes("administrative_area_level_1")) {
                        document.getElementById('state').value = component.long_name;
                    }
                    if (types.includes("postal_code")) {
                        document.getElementById('zipcode').value = component.long_name;
                    }
                });

                // // Set hidden address field for full address
                // document.getElementById('address_hidden').value = place.formatted_address;

                // Submit the form
                // document.getElementById('real-estate-form').submit();
            });
        }
    </script>
@endsection
