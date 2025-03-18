
window.onload = function() {
    async function initializeSliderAfterFilter() {
        await applyAndSubmitFilter(); // Wait for the filter to complete
    }

    initializeSliderAfterFilter(); // Call the async function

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
};

function initBxSlider() {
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
}

async function applyAndSubmitFilter() {
    let form = $('#submitFilter');
    if (!form.length) {
        console.error("Form not found");
        return;
    }
    // removeCommaInNum();
    let formData = form.serialize(); // Convert form fields into URL-encoded string
    let searchTerms = $('#searchTerms').val();
    formData += `&searchTerms=${encodeURIComponent(searchTerms)}`;
    try {
        let response = await $.ajax({
            url: form.attr('action'),
            type: "GET",
            data: formData, // Use serialized + manually appended data
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if (response.success) {
            $('#searchResults').html(response.html);
            $('.custom-dropdown').removeClass('open');
            initMap();
            initBxSlider();
            initListingSlider();
            // Scroll to the top smoothly after updating content
            $('html, body').animate({ scrollTop: $('#searchResults').offset().top - 200 }, 'fast');
        }
    } catch (error) {
        console.error("AJAX request failed:", error);
    }
}

$(document).on("submit", "#priceFilter, #bedsNBathFilter, #moreFilters, #sortBy, #propertyTypeFilter", async function (e) {
    e.preventDefault();

    await cloneInputToSubmitFilterForm($(this));
    applyAndSubmitFilter();
});

$(document).on("change", "#sortByDropdown", async function (e) {
    $('#sortBy').val($(this).val());
    applyAndSubmitFilter();
});

async function cloneInputToSubmitFilterForm($sourceForm) {
    let $targetForm = $("#submitFilter");
    $('#page').val(1);
    $sourceForm.find("input, select").each(function () {
        let $input = $(this);
        let name = $input.attr("name");
        if (!name) return;

        let value = ($input.is(":checkbox") || $input.is(":radio")) ? 
                    ($input.is(":checked") ? $input.val() : null) : 
                    $input.val();

        if (value !== null) {
            let selector = `input[name='${name}']`;
            let $existing = $targetForm.find(selector);

            if ($input.is(":checkbox") && name.endsWith("[]")) {
                if (!$existing.filter(`[value='${value}']`).length) {
                    $targetForm.append($("<input>", { type: "hidden", name, value }));
                }
            } else if ($existing.length) {
                $existing.val(value);
            } else {
                $targetForm.append($("<input>", { type: "hidden", name, value }));
            }
        } else if ($input.is(":checkbox") && name.endsWith("[]")) {
            // Ensure unchecked checkboxes are cleared properly
            $targetForm.find(`input[name='${name}'][value='${$input.val()}']`).remove();
        }
    });
}


// Update the hidden input field on pagination link click
$(document).on('click', '#paginationLinks a', function (e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1]; // Extract the page number from URL
    $('#page').val(page);

    applyAndSubmitFilter();
});

function initMap() {
    const map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: 41.8333491, lng: -71.4409135 },
        zoom: 10
    });

    const geocoder = new google.maps.Geocoder();
    let ads = $('#adsJsonForMap').val();    
    if (ads) {
        ads = JSON.parse(ads); // Convert JSON string to an array
        ads.forEach(ad => {
            const address = `${ad.street_num} ${ad.street_name} ${ad.city?.city_name}, ${ad.state?.state_name}`;
            geocodeAddress(geocoder, map, ad, address);
        });
    }
}

function initAutocomplete() {
    var input = $('#searchTerms')[0]; // Get the input field
    var autocomplete = new google.maps.places.Autocomplete(input);
    function resetAddressFields() {
        document.getElementById('street_number').value = '';
        document.getElementById('street_name').value = '';
        document.getElementById('street_type').value = '';
        document.getElementById('city').value = '';
        document.getElementById('state').value = '';
        document.getElementById('zipcode').value = '';
    }

    // Event listener for place_changed (Google Places API)
    autocomplete.addListener('place_changed', function() {
        var place = autocomplete.getPlace();

        if (!place.geometry) {
            console.log("No details available for input: " + place.name);
            resetAddressFields(); // Reset if no details
            return;
        }

        resetAddressFields(); // Reset before populating with new data

        var address_components = place.address_components;
        updateAddressFields(place.address_components)
    });

    // Event listener for input change (for clearing/editing)
    input.addEventListener('input', function() {
      if (this.value === '') { // Check if the input is empty
        resetAddressFields();
      }
    });
}

// Update address fields based on the correct input field
function updateAddressFields(addressComponents) {
    let streetNumberField = document.querySelector('input[name="street_number"]');
    let streetNameField = document.querySelector('input[name="street_name"]');
    let streetTypeField = document.querySelector('input[name="street_type"]');
    let zipField = document.querySelector('input[name="zipcode"]');
    let cityField = document.querySelector('select[name="city"]');
    let stateField = document.querySelector('select[name="state"]');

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
            case 'sublocality_level_1':
                if (unitNumberField) unitNumberField.value = component.long_name;
                break;
            case 'locality':
                if (cityField) cityField.value = component.long_name;
                break;
            case 'administrative_area_level_1':
                if (stateField) stateField.value = component.long_name;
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
            <img src="${imageUrl}/${ad.media_img[0]?.media_name}" width="250" height="165">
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

// function addHoverEffects() {
//     document.querySelectorAll(".js-click-store").forEach(el => {
//         el.addEventListener('mouseover', openMarker, false);
//     });
// }

// function openMarker() {
//     markers.forEach(marker => {
//         // console.log(marker);
//     });
// }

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

// function submitInputs(buttonElement) {
//     let dropdown = buttonElement.closest(".custom-dropdown");
//     let inputs = dropdown.querySelectorAll(".dropdown-input");

//     let input1 = inputs[0].value;
//     let input2 = inputs[1].value;

//     alert("Input 1: " + input1 + "\nInput 2: " + input2);
//     dropdown.classList.remove("open");
// }

// Close dropdown when clicking outside
document.addEventListener("click", function (event) {
    if (!event.target.closest(".custom-dropdown")) {
        document.querySelectorAll(".custom-dropdown").forEach(function (drop) {
            drop.classList.remove("open");
        });
    }
});

const allBtn = document.getElementById("allUser");
const byAgentBtn = document.getElementById("byAgent");
const byOwnerBtn = document.getElementById("byOwner");

const allLabel = document.getElementById("allBtn");
const byAgentLabel = document.getElementById("byAgentBtn");
const byOwnerLabel = document.getElementById("byOwnerBtn");

function updateSelection() {
    allLabel.classList.toggle("selected", allBtn.checked);
    byAgentLabel.classList.toggle("selected", byAgentBtn.checked);
    byOwnerLabel.classList.toggle("selected", byOwnerBtn.checked);
}

allLabel.addEventListener("click", () => {
    allBtn.checked = byAgentBtn.checked = byOwnerBtn.checked = true;
    updateSelection();
});

byAgentLabel.addEventListener("click", () => {
    byAgentBtn.checked = true;
    byOwnerBtn.checked = allBtn.checked = false;
    updateSelection();
});

byOwnerLabel.addEventListener("click", () => {
    byOwnerBtn.checked = true;
    byAgentBtn.checked = allBtn.checked = false;
    updateSelection();
});

updateSelection(); // Initialize selection state

/* listing page js */

function initListingSlider() {
        $(".slider-container").each(function() {
        let $container = $(this);
        let $slider = $container.find(".slider");
        let $slides = $container.find(".slide");
        let slideCount = $slides.length;
        let currentIndex = 0;
     
        // Hide navigation if only one slide exists
        if (slideCount <= 1) {
            $container.find(".slide-prev, .slide-next").hide();
            return; // Stop execution for this slider
        }
     
        // Function to update slider position
        function updateSlider() {
            $slider.css("transform", `translateX(-${currentIndex * 100}%)`);
     
            // Hide prev button on first slide, next button on last slide
            $container.find(".slide-prev").toggle(currentIndex > 0);
            $container.find(".slide-next").toggle(currentIndex < slideCount - 1);
        }
     
        // Next Button (Stops at last slide)
        $container.find(".slide-next").click(function() {
            if (currentIndex < slideCount - 1) {
                currentIndex++;
                updateSlider();
            }
        });
     
        // Prev Button (Stops at first slide)
        $container.find(".slide-prev").click(function() {
            if (currentIndex > 0) {
                currentIndex--;
                updateSlider();
            }
        });
     
        // Hide prev button initially
        $container.find(".slide-prev").hide();
    });

}

// Format number with commas while typing
$(document).on('input', "input[data-type='number']", function() {
    const value = $(this).val().replace(/,/g, ''); // Remove existing commas
    if (!isNaN(value)) {
        $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
    } else {
        $(this).val(0);
    }
});

function removeCommaInNum() {
    $("input[data-type='number']").each(function() {
        const value = $(this).val().replace(/,/g, ''); // Remove commas
        $(this).val(value); // Set the clean value
    });
}

function addCommaInNum() {
    $("input[data-type='number']").each(function() {
        const value = $(this).val().replace(/,/g, ''); // Remove existing commas
        if (value.length && !isNaN(value)) {
            $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
        }
    });
}

