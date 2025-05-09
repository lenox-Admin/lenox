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
const filters = {};
async function applyAndSubmitFilter(page = false) {
    // alert('---1---');
    let form = $('#submitFilter');
    if (!form.length) {
        console.error("Form not found");
        return;
    }
    if(page) {
        $('#page').val(page);
    }
    // Serialize only enabled inputs
    let formData = form.find('input, select, textarea').filter(':enabled').serialize();
    let searchTerms = $('#searchTerms').val();
    formData += `&searchTerms=${encodeURIComponent(searchTerms)}`;
    // console.log('formData---', formData);
    let params = new URLSearchParams(formData);
    let summaryData = {};
    const selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
    let selectedCategoryLabel = '';
    if (selectedCategory) {
        let labelEl = document.querySelector(`label[for="${selectedCategory}"]`);
        if (labelEl) {
            selectedCategoryLabel = labelEl.textContent.trim();
        }
    }
    console.log('selectedCategoryInput---',selectedCategoryLabel);
    console.log('selectedCategory---',selectedCategory);
    const categoryFieldsMap = {
        for_sale: [
            'min_price', 'max_price',
            'beds', 'attached_bath',
            'sale_type[]',
            'keyword',
            'user_type[]',
            'min_sqft', 'max_sqft',
            'min_lot_size', 'max_lot_size',
            'min_year_built', 'max_year_built'
        ],
        residential_sale: [
            'min_price', 'max_price',
            'beds', 'attached_bath',
            'sale_type[]',
            'keyword',
            'user_type[]',
            'min_sqft', 'max_sqft',
            'min_lot_size', 'max_lot_size',
            'min_year_built', 'max_year_built'
        ],
        commercial_sale: [
            'min_price', 'max_price',
            'comm_type[]',
            'keyword',
            'user_type[]',
            'min_sqft', 'max_sqft',
            'min_lot_size', 'max_lot_size',
            'min_year_built', 'max_year_built'
        ],
        residential_rental: [
            'min_price', 'max_price',
            'beds', 'attached_bath',
            'type[]',
            'keyword',
            'user_type[]',
            'parking[]', 'laundry[]', 'pets[]', 'utilities[]'
        ],
        commercial_rental: [
            'min_price', 'max_price',
            'type[]',
            'keyword',
            'user_type[]',
            'min_sqft', 'max_sqft',
            'min_lot_size', 'max_lot_size',
            'min_year_built', 'max_year_built',
            'min_building_size', 'max_building_size'
        ],
        land_sale: [
            'min_price', 'max_price'
        ]
    };

    // Define friendly titles
    const fieldMap = {
        beds: "Beds",
        attached_bath: "Attached Bath",
        sale_type: "Property Type",
        user_type: "User Type",
        comm_type: "Commercial Type",
        type: "Type",
        parking: "Parking",
        laundry: "Laundry",
        pets: "Pets",
        utilities: "Utilities",
        min_sqft: "Min Sqft",
        max_sqft: "Max Sqft",
        min_lot_size: "Min Lot Size",
        max_lot_size: "Max Lot Size",
        min_year_built: "Min Year Built",
        max_year_built: "Max Year Built",
        keyword: "Keyword"
    };

    const multiFields = [
        "sale_type[]", "user_type[]", "comm_type[]", "type[]",
        "parking[]", "laundry[]", "pets[]", "utilities[]"
    ];

    // Get allowed fields for current category
    const allowedFields = categoryFieldsMap[selectedCategory] || [];

    // Populate summary data
    for (let [key, value] of params.entries()) {
        if (!allowedFields.includes(key) || value.trim() === '') continue;
        if (['min_price', 'max_price', 'min_sqft', 'max_sqft', 'min_lot_size', 'max_lot_size', 'min_year_built', 'max_year_built', 'min_building_size', 'max_building_size'].includes(key)) continue;

        const cleanKey = key.replace("[]", "");
        const title = fieldMap[cleanKey] || cleanKey;

        // Add "+" for bed and bath values
        if (key === 'beds' && value !== '0') {
            value = value + "+";
        } else if (key === 'beds' && value === '0') {
            value = "Studio";
        } else if (key === 'attached_bath') {
            value = value + "+";
        }

        if (multiFields.includes(key)) {
            if (!summaryData[title]) {
                summaryData[title] = [];
            }
            summaryData[title].push(value);
        } else {
            summaryData[title] = value;
        }
    }
     // Helper function to format numbers with commas
        const formatNumber = (num) => {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        };

        // Helper function to convert sq ft to acres with proper formatting
        const sqFtToAcres = (sqFt) => {
            const acres = sqFt / 43560;
            if (acres < 1) {
                // For less than 1 acre, show fractional representation
                if (acres === 0.25) return "0.25 Acre";
                if (acres === 0.5) return "0.5 Acre";
                return acres.toFixed(2) + " Acres";
            }
            return acres.toFixed(acres % 1 === 0 ? 0 : 2) + " Acres";
        };
        // Format price range separately with proper number formatting
        const formatRange = (title, minVal, maxVal, prefix = '', suffix = '') => {
            const cleanMin = minVal ? parseInt(minVal.replace(/,/g, '')) : null;
            const cleanMax = maxVal ? parseInt(maxVal.replace(/,/g, '')) : null;

            if (cleanMin && cleanMax) {
                return `${title}: ${prefix}${formatNumber(cleanMin)}–${prefix}${formatNumber(cleanMax)}${suffix}`;
            } else if (cleanMin) {
                return `${title}: From ${prefix}${formatNumber(cleanMin)}${suffix}`;
            } else if (cleanMax) {
                return `${title}: Up to ${prefix}${formatNumber(cleanMax)}${suffix}`;
            }
            return null;
        };

        // Format key ranges
        if (allowedFields.includes('min_price') || allowedFields.includes('max_price')) {
            const min = params.get('min_price');
            const max = params.get('max_price');
            const range = formatRange("Price", min, max, '$');
            if (range) summaryData["Price"] = range.replace("Price: ", "");
        }

        if (allowedFields.includes('min_sqft') || allowedFields.includes('max_sqft')) {
            const min = params.get('min_sqft');
            const max = params.get('max_sqft');
            const range = formatRange("Sqft", min, max, '', ' sq ft');
            if (range) summaryData["Sqft"] = range.replace("Sqft: ", "");
        }

        if (allowedFields.includes('min_building_size') || allowedFields.includes('max_building_size')) {
            const min = params.get('min_building_size');
            const max = params.get('max_building_size');
            const range = formatRange("Square footage", min, max, '', ' sq ft');
            if (range) summaryData["Square footage"] = range.replace("Square footage: ", "");
        }

        // Format lot size with special handling for acres vs sq ft
        if (allowedFields.includes('min_lot_size') || allowedFields.includes('max_lot_size')) {
            const min = params.get('min_lot_size');
            const max = params.get('max_lot_size');

            if (min && max) {
                let minFormatted = parseInt(min) >= 10890 ? sqFtToAcres(parseInt(min)) : formatNumber(parseInt(min)) + " sq ft";
                let maxFormatted = parseInt(max) >= 10890 ? sqFtToAcres(parseInt(max)) : formatNumber(parseInt(max)) + " sq ft";
                summaryData["Lot Size"] = `${minFormatted}–${maxFormatted}`;
            } else if (min) {
                let minFormatted = parseInt(min) >= 10890 ? sqFtToAcres(parseInt(min)) : formatNumber(parseInt(min)) + " sq ft";
                summaryData["Lot Size"] = `From ${minFormatted}`;
            } else if (max) {
                let maxFormatted = parseInt(max) >= 10890 ? sqFtToAcres(parseInt(max)) : formatNumber(parseInt(max)) + " sq ft";
                summaryData["Lot Size"] = `Up to ${maxFormatted}`;
            }
        }

        if (allowedFields.includes('min_year_built') || allowedFields.includes('max_year_built')) {
            const min = params.get('min_year_built');
            const max = params.get('max_year_built');
            const range = formatRange("Year Built", min, max, '', '', false);
            if (range) summaryData["Year Built"] = range.replace("Year Built: ", "");
        }

        // Build final summary
        let summaryParts = [];
        for (let title in summaryData) {
            let value = summaryData[title];
            if (Array.isArray(value)) {
                summaryParts.push(`${title}: ${value.join(', ')}`);
            } else {
                summaryParts.push(`${title}: ${value}`);
            }
        }
        if (selectedCategoryLabel) {
            summaryParts.unshift(`Category: ${selectedCategoryLabel}`);
        }

        let summaryText = summaryParts.join(' | ');
        $('.search-criteria-summary').html(summaryText || '<em>No criteria provided.</em>');

    try {
        let response = await $.ajax({
            url: form.attr('action'),
            type: "GET",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if (response.success) {
            if (response.redirectTo) {
                window.location.href = response.redirectTo;
            }
            $('#searchResults').html(response.html);
            $('.custom-dropdown').removeClass('open');
            initMap();
            initBxSlider();
            initListingSlider();
            $('html, body').animate({ scrollTop: $('#searchResults').offset().top - 200 }, 'fast');
        }
    } catch (error) {
        console.error("AJAX request failed:", error);
    }
    updatePriceDropdownLabels();
    updateBedsBathsDropdownLabels();
    updateMoreFiltersCount();
    updatePropertyTypeCount();
}

$(document).on("submit", ".priceFilter, .bedsNBathFilter, .moreFilters, .sortBy, .propertyTypeFilter, .saveSearch", async function (e) {
    e.preventDefault();
    const formClass = this.className; // All classes on the form
    console.log("Form submitted with class:", formClass);
    prepareSearchQueryParams(formClass);
    await cloneInputToSubmitFilterForm($(this));
    applyAndSubmitFilter();
});

 function prepareSearchQueryParams(formClass) {
    console.log("Preparing search query params for class:", formClass);
    filters.category = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
    if (formClass.includes("priceFilter")) {
        filters.min_price = $('#min_price').val();
        filters.max_price = $('#max_price').val();
    }
    if (formClass.includes("bedsNBathFilter")) {
        filters.beds = $('input[name="beds"]:checked').val();
        filters.attached_bath = $('input[name="attached_bath"]:checked').val();
    }
    if (formClass.includes("propertyTypeFilter")) {
        filters.property_types = [];
        $('.propertyTypeFilter:visible input[type="checkbox"]:checked').each(function() {
            filters.property_types.push($(this).val());
        });
    }
    if (formClass.includes("moreFilters")) {
        filters.keyword = $('#keyword').val();
        // Listing type
        filters.user_type = [];
        $('input[name="user_type[]"]:checked').each(function() {
            filters.user_type.push($(this).val());
        });
        // Parking
        filters.parking = [];
        $('input[name="parking[]"]:checked').each(function() {
            filters.parking.push($(this).val());
        });
        // Laundry
        filters.laundry = [];
        $('input[name="laundry[]"]:checked').each(function() {
            filters.laundry.push($(this).val());
        });
        // Pets
        filters.pets = [];
        $('input[name="pets[]"]:checked').each(function() {
            filters.pets.push($(this).val());
        });
        // Utilities
        filters.utilities = [];
        $('input[name="utilities[]"]:checked').each(function() {
            filters.utilities.push($(this).val());
        });
        // Sq Ft
        filters.min_sqft = $('#min_sqft').val();
        filters.max_sqft = $('#max_sqft').val();

        // Lot size
        filters.min_lot_size = $('#min_lot_size').val();
        filters.max_lot_size = $('#max_lot_size').val();

        // Year built
        filters.min_year_built = $('#min_year_built').val();
        filters.max_year_built = $('#max_year_built').val();
    }
    console.log("Filters prepared:", filters);
    updateURLFromFilters(filters);
 }

 function updateURLFromFilters() {
    const params = new URLSearchParams();

    Object.keys(filters).forEach(key => {
        const value = filters[key];
        if (Array.isArray(value)) {
            value.forEach(val => {
                if (val !== '') params.append(key, val);
            });
        } else if (value !== '') {
            params.set(key, value);
        }
    });

    const queryParam = params.toString();
    $('#search-query-param').val(queryParam);
}

document.addEventListener("DOMContentLoaded", function () {
    const button = document.getElementById("saveSearchSubmit");
    if (button) {
        button.addEventListener("click", submitSaveSearch);
    }
    });


function submitSaveSearch() {
        // alert('submitSaveSearch');
        const keyword = document.getElementById('searchkeyword').value;
        const alertNotification = document.getElementById('alert_notification').value;
        const formData = $('.search-criteria-summary').text();
        const queryParam = $('#search-query-param').val();
        // Optional: Basic validation
        if (!keyword.trim()) {
            alert("Please enter a search name.");
            return;
        }
        // Prepare data
    const payload = {
        name: keyword,
        alert: alertNotification,
        data: formData,
        queryParam: queryParam
    };

    $.ajax({
        url: '/save-search-ad',
        method: 'POST',
        data: payload,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            if (data.status == 1) {
                $('.criteria-saved-msg').show();
                if(alertNotification == 'no') {
                    toastr.success("Success!<br/> Your search has been saved");
                } else {
                    toastr.success("Success!<br/> Your search has been saved and you will now receive emails with any new properties.");
                }
                const toggleElement = document.getElementById('saveSearchToggle');
                if (toggleElement) {
                    toggleDropdown(toggleElement);
                }
            } else {
                if (data.redirect_url){
                    location.href= data.redirect_url;
                }
                if (data.status !== 1 && data.login == 1) {
                    toastr.error(data.msg);
                }
            }
        },
        error: function(xhr, status, error) {
            toastr.error("Something went wrong. Please try again.");
            console.error(xhr.responseText);
        }
    });
}

$(document).on("change", "#sortByDropdown", async function (e) {
    $('#sortBy').val($(this).val());
    // alert('---3---');
    applyAndSubmitFilter();
});

async function cloneInputToSubmitFilterForm($sourceForm) {
    // alert('---4---');
    let $targetForm = $("#submitFilter");
    $('#page').val(1);

    $sourceForm.find("input, select").each(function () {
        let $input = $(this);

        // Skip disabled inputs
        if ($input.prop("disabled")) return;

        let name = $input.attr("name");
        if (!name) return;

        let value = ($input.is(":checkbox") || $input.is(":radio")) ?
                    ($input.is(":checked") ? $input.val() : null) :
                    $input.val();

        let selector = name.endsWith("[]") ? `input[name='${name}'][value='${$input.val()}']` : `input[name='${name}']`;
        let $existing = $targetForm.find(selector);

        if ($input.is(":checkbox") || $input.is(":radio")) {
            if (name.endsWith("[]")) {
                // Handle checkboxes with [] (multiple values)
                if (value === null) {
                    $targetForm.find(`input[name='${name}'][value='${$input.val()}']`).remove();
                } else if (!$existing.length) {
                    $targetForm.append($("<input>", { type: "hidden", name, value }));
                }
            } else {
                // Handle checkboxes/radios without [] (single value)
                if ($input.is(":checked")) {
                    if (!$existing.length) {
                        $targetForm.append($("<input>", { type: 'hidden', name, value }));
                    } else {
                        $existing.val(value);
                    }
                } else {
                    // Remove only if no checkboxes/radios with the same name are checked
                    if (!$sourceForm.find(`input[name='${name}']:checked`).length) {
                        $targetForm.find(`input[name='${name}']`).remove();
                    }
                }
            }
        } else if ($existing.length) {
            $existing.val(value);
        } else if (value !== null) {
            $targetForm.append($("<input>", { type: "hidden", name, value }));
        }
    });
}

function formatCurrency(value) {
    if (!value) return '';

    // Remove commas and parse the number
    let num = parseFloat(value.toString().replace(/,/g, ''));
    if (isNaN(num)) return '';

    if (num >= 1_000_000) {
        return '$' + (num / 1_000_000).toFixed(num % 1_000_000 === 0 ? 0 : 2) + 'M';
    } else if (num >= 1_000) {
        return '$' + (num / 1_000).toFixed(num % 1_000 === 0 ? 0 : 2) + 'K';
    } else {
        return '$' + num.toString();
    }
}

function updatePriceDropdownLabels() {
    // --- PRICE ---
    let minPrice = $('#min_price').val();
    let maxPrice = $('#max_price').val();
    let priceText = 'Price';
    if (minPrice && maxPrice) {
        priceText = `${formatCurrency(minPrice)} - ${formatCurrency(maxPrice)}`;
    } else if (minPrice) {
        priceText = `${formatCurrency(minPrice)}`;
    } else if (maxPrice) {
        priceText = `$0 - ${formatCurrency(maxPrice)}`;
    }
    $('.price-filter-label').text(priceText);
}

function updateBedsBathsDropdownLabels() {
    let selectedBeds = $('input[name="beds"]:checked').next('label').text();
    let selectedBaths = $('input[name="attached_bath"]:checked').next('label').text();
    let labelText = 'Beds/Baths';

    // Check for "Any" selection in Beds
    if (selectedBeds === 'Any') {
        selectedBeds = null; // Do not include "Any" in the label
    }

    // Check for "Any" selection in Baths
    if (selectedBaths === 'Any') {
        selectedBaths = null; // Do not include "Any" in the label
    }
    // If both are selected, display them in the label
    if (selectedBeds && selectedBaths) {
        labelText = `Beds: ${selectedBeds} / Baths: ${selectedBaths}`;
    } else if (selectedBeds) {
        labelText = "Beds:" + selectedBeds;
    } else if (selectedBaths) {
        labelText = "Baths:" +selectedBaths;
    }

    // Update the dropdown label
    $('.bads-baths-filter-label').text(labelText);
}

function updateMoreFiltersCount() {
    let appliedFiltersCount = 0;

    // Handle 'Listing type' section separately
    const allUserChecked = $('#allUser').prop('checked');
    const byAgentChecked = $('#byAgent').prop('checked');
    const byOwnerChecked = $('#byOwner').prop('checked');

    // If 'All' is not checked, count "By Agent" or "By Owner" as applied filters
    if (!allUserChecked) {
        if (byAgentChecked) appliedFiltersCount++;
        if (byOwnerChecked) appliedFiltersCount++;
    }

    // Count selected checkboxes in the 'More filters' section, considering visibility of residentialMoreFilters divs
    $('#moreFiltersContainer input[type="checkbox"]:checked').each(function() {
        // Check if the parent .residentialMoreFilters is visible
        if ($(this).closest('.residentialMoreFilters').is(':visible')) {
            // Exclude 'All', 'By Agent', and 'By Owner' checkboxes
            if (!$(this).is('#allUser, #byAgent, #byOwner')) {
                appliedFiltersCount++;
            }
        }
    });

    // Count non-empty input fields (like keyword, square footage, etc.)
    appliedFiltersCount += $('#moreFiltersContainer input[type="text"], #moreFiltersContainer input[type="number"]').filter(function() {
        return $(this).val() !== ''; // Non-empty input
    }).length;

    // Update the "More" dropdown label with the count
    let labelText = appliedFiltersCount > 0 ? `More (${appliedFiltersCount})` : 'More';
    $('.more-filter-label').text(labelText);
}

function updatePropertyTypeCount() {
    $('.propertyType-filter-container').each(function() {
        let selectedValues = [];

        // Loop through each checked checkbox, excluding the "All" checkbox        
        $(this).find('input[type="checkbox"]:checked').each(function() {
            console.log($(this), "SelectedValues");
            if ($(this).attr('name') !== 'allBtn') { // Ignore 'All'
                let label = $(this).siblings('label').find('span').first().text().trim();
                selectedValues.push(label);
            }
        });

        // Update the label
        if (selectedValues.length > 0) {
            let lastSelected = selectedValues[selectedValues.length - 1]; // get LAST selected
            let extraCount = selectedValues.length - 1;

            let labelText = lastSelected;
            if (extraCount > 0) {
                labelText += ` +${extraCount}`;
            }
            $(this).find('.custom-dropdown-toggle').html(`${labelText}<span class="custom-caret"></span>`);
        } else {
            // Nothing selected (or only "All")
            $(this).find('.custom-dropdown-toggle').html('Property type<span class="custom-caret"></span>');
        }
    });
}

// function updateDropdownLabels() {
//     // --- PRICE ---
//     let minPrice = $('#min_price').val();
//     let maxPrice = $('#max_price').val();
//     let priceText = 'Price';
//     if (minPrice && maxPrice) {
//         priceText = `${formatCurrency(minPrice)} - ${formatCurrency(maxPrice)}`;
//     } else if (minPrice) {
//         priceText = `${formatCurrency(minPrice)}`;
//     } else if (maxPrice) {
//         priceText = `$0 - ${formatCurrency(maxPrice)}`;
//     }
//     $('.price-filter-label').text(priceText);

//     // --- BEDS / BATHS ---
//     let bedLabel = $('input[name="beds"]:checked').next('label').text() || 'Any';
//     let bathLabel = $('input[name="attached_bath"]:checked').next('label').text() || 'Any';

//     let bedBathText = 'Any';
//     if (bedLabel !== 'Any' && bathLabel !== 'Any') {
//         bedBathText = `${bedLabel} Beds, ${bathLabel} Baths`;
//     } else if (bedLabel !== 'Any') {
//         bedBathText = `${bedLabel} Beds`;
//     } else if (bathLabel !== 'Any') {
//         bedBathText = `${bathLabel} Baths`;
//     }

//     $('.selected-bedbath-label').text(bedBathText);
// }

// Update the hidden input field on pagination link click
$(document).on('click', '#paginationLinks a', function (e) {
    // alert('---5---');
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

let infoWindowIsHovered = false;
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
                setTimeout(() => {
                    if (!infoWindowIsHovered) {
                        infowindow.close();
                        removeHighlight(ad.id);
                    }
                }, 200); // delay to allow moving into the info window
            });

            marker.addListener('click', () => {
                map.setZoom(13);
                map.setCenter(marker.getPosition());
                infowindow.open(map, marker);
            });

            infowindow.addListener('domready', () => {
                const iwOuter = document.querySelector('.gm-style-iw');
                if (iwOuter) {
                    iwOuter.addEventListener('mouseenter', () => {
                        infoWindowIsHovered = true;
                    });
                    iwOuter.addEventListener('mouseleave', () => {
                        infoWindowIsHovered = false;
                        infowindow.close();
                        removeHighlight(ad.id);
                    });
                }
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
            <img src="${ad.media_img && ad.media_img.length > 0 ? `${imageUrl}/${ad.media_img[0].media_name}` : 'http://dev.lenoxproperty.com/uploads/placeholder.png'}" width="250" height="165">
        </div>
        <br />$${formatNumber(ad.price)}
        ${ad.beds || ad.attached_bath ? '<br />' : ''}
        ${ad.beds ? `${ad.beds}bd` : ''}${ad.attached_bath ? ` | ${ad.attached_bath}ba` : ''}
        <br />${ad.street_num} ${ad.street_name} ${ad.street_type}, ${ad.city?.city_name}, ${ad.state?.state_name}
        ${ad.square_unit_space ? `<br />${ad.square_unit_space} sqft` : ''}
        <br /><br />
        <a target="_blank" href="https://dev.lenoxproperty.com/real-estate/${ad.slug}">View Details</a>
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
    // alert('---toggle---');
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


