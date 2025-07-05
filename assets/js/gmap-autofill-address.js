function initAutocomplete() {
    var input = $('#searchTerms')[0]; // Get the input field
    let autocomplete = new google.maps.places.Autocomplete(input, {
        types: ['geocode']  // Allows broader results, including states and addresses
    });
    function resetAddressFields() {
        document.getElementById('street_number').value = '';
        document.getElementById('street_name').value = '';
        document.getElementById('street_type').value = '';
        document.getElementById('city').value = '';
        document.getElementById('state').value = '';
        document.getElementById('zipcode').value = '';
    }

    // Event listener for place_changed (Google Places API)
    autocomplete.addListener('place_changed', function () {
        var place = autocomplete.getPlace();

        if (!place.geometry) {
            console.log("No details available for input: " + place.name);
            resetAddressFields(); // Reset if no details
            return;
        }

        resetAddressFields(); // Reset before populating with new data

        var address_components = place.address_components;
        updateAddressFields(address_components);

        // Submit form after selecting a place
        input.form.submit();
    });

    // Event listener for input change (for clearing/editing)
    input.addEventListener('input', function () {
        if (this.value === '') {
            resetAddressFields();
        }
    });

    input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();  // Prevent default form submit
            const form = input.form;
            if (!form) return;
            if (form.id === 'searchForm') {
                const value = input.value.trim();
                if (value === '') {
                    console.log("empty searchbar");
                    return false;
                }
            }
            form.submit();  // Submit in both cases (if valid on landing or on other pages)
        }
    });


}

// Update address fields based on the correct input field
function updateAddressFields(addressComponents) {
    let streetNumberField = document.querySelector('input[name="street_number"]');
    let streetNameField = document.querySelector('input[name="street_name"]');
    let streetTypeField = document.querySelector('input[name="street_type"]');
    let zipField = document.querySelector('input[name="zipcode"]');
    let cityField = document.querySelector('input[name="city"]');
    let stateField = document.querySelector('input[name="state"]');

    let fullRoute = ""; // Will store the full street name (e.g., "Amphitheatre Parkway")

    addressComponents.forEach(component => {
        let componentType = component.types[0];

        switch (componentType) {
            case 'street_number':
                if (streetNumberField) streetNumberField.value = component.long_name;
                break;
            case 'route':
                fullRoute = component.long_name; // Store full street name
                break;
            case 'locality':
                if (cityField) cityField.value = component.long_name;
                break;
            case 'administrative_area_level_1':
                if (stateField) stateField.value = component.long_name;  // Short name for states
                break;
            case 'postal_code':
                if (zipField) zipField.value = component.long_name;
                break;
        }
    });

    // Extract Street Name and Street Type
    if (fullRoute) {
        let words = fullRoute.split(" ");
        let streetType = words.length > 1 ? words.pop() : ""; // Extract last word as street type
        let streetName = words.join(" "); // Remaining words as street name

        if (streetNameField) streetNameField.value = streetName;
        if (streetTypeField) streetTypeField.value = streetType;
    }
}
