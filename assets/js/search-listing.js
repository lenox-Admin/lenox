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

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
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
let isRestoringSavedSearch = false;

// Helper function to filter parameters based on category
// Helper function to filter parameters based on category
function shouldIncludeParameter(key, value, category) {
    // Always include basic parameters  
    const basicParams = ['street_number', 'street_name', 'street_type', 'city', 'state', 'zipcode',
        'searchTerms', 'sortBy', 'page', 'minimum_price', 'maximum_price', 'min_price',
        'max_price', 'keyword', 'user_type[]', 'min_lot_size', 'max_lot_size', 
        'min_year_built', 'max_year_built', 'min_sqft', 'max_sqft'
    ];
    if (basicParams.includes(key)) {
        return true;
    }
    // Include category parameter
    if (key === 'category') {
        return true;
    }
    
    // Exclude beds/baths for commercial categories
    if ((category === 'commercial_sale' || category === 'commercial_rental') && 
        (key === 'beds' || key === 'attached_bath')) {
        return false;
    }
    
    // Category-specific parameter filtering
    if (category === 'for_sale' || category === 'residential_sale') {
        // For residential sales: only allow sale_type[] (property types)
        if (key === 'sale_type[]') {
            return true;
        }
        // Exclude commercial and rental specific parameters
        if (key === 'comm_type[]' || key === 'type[]' || key === 'sale_type') {
            return false;
        }
    } else if (category === 'commercial_sale') {
        // For commercial sales: only allow comm_type[]
        if (key === 'comm_type[]') {
            return true;
        }
        // Exclude residential specific parameters
        if (key === 'sale_type[]' || key === 'type[]') {
            return false;
        }
    } else if (category === 'residential_rental') {
        // For residential rentals: only allow type[]
        if (key === 'type[]') {
            return true;
        }
        // Exclude sale and commercial specific parameters
        if (key === 'sale_type[]' || key === 'comm_type[]') {
            return false;
        }
    } else if (category === 'commercial_rental') {
        // For commercial rentals: only allow type[]
        if (key === 'type[]') {
            return true;
        }
        // Exclude sale and residential rental specific parameters
        if (key === 'sale_type[]' || key === 'comm_type[]') {
            return false;
        }
    } else if (category === 'land_sale') {
        // For land sales: only allow sale_type[]
        if (key === 'sale_type[]') {
            return true;
        }
        // Exclude commercial and rental specific parameters
        if (key === 'comm_type[]' || key === 'type[]') {
            return false;
        }
    }
    // Include any other parameters not explicitly filtered
    return true;
}

async function applyAndSubmitFilter(page = false) {
    // Skip if we're currently restoring a saved search (unless this IS the restoration call)
    if (isRestoringSavedSearch && page !== 'saved_search_restore') {
        console.log('Skipping search - restoring saved search in progress');
        return;
    }
    let form = $('#submitFilter');
    if (!form.length) {
        console.error("Form not found");
        return;
    }

    $('#min_price, #max_price').each(function() {
        let value = $(this).val().replace(/[^0-9.]/g, '');
        $(this).val(value);
    });

    // Ensure hidden inputs exist and are updated
    if (!form.find("#sortBy").length) {
        form.append('<input type="hidden" name="sortBy" id="sortBy" value="desc">');
    }
    if (!form.find("#page").length) {
        form.append('<input type="hidden" name="page" id="page" value="1">');
    }

    if (page && page !== 'saved_search_restore') {
        $('#page').val(page);
    } else if (page === 'saved_search_restore') {
        $('#page').val('1'); // Set to page 1 for saved search restoration
    }

    // Collect data from main form and all filter forms
    let formData = form.find('input, select, textarea').filter(':enabled').serialize();
    // Fix category parameter for saved searches
    const urlParams = new URLSearchParams(window.location.search);
    const urlCategory = urlParams.get('category');
    if (urlCategory && formData.includes('category=') && isRestoringSavedSearch){
        // Replace the category value in formData with the original URL category
        formData = formData.replace(/category=[^&]*/, `category=${urlCategory}`);
    }
    
    // Remove any existing property type parameters from main form data to avoid duplicates
    const initialFormParams = new URLSearchParams(formData);
    const cleanFormParams = new URLSearchParams();
    for (const [key, value] of initialFormParams) {
        // Skip property type parameters as they will be collected separately
        if (!['sale_type[]', 'comm_type[]', 'type[]', 'property_types[]', 'user_type[]'].includes(key)) {
            cleanFormParams.append(key, value);
        }
    }
    formData = cleanFormParams.toString();

    // Clean number fields before collecting data
    const numberFields = ['#min_price', '#max_price', '#min_sqft', '#max_sqft', '#min_year_built', '#max_year_built'];
    const originalValues = {};
    // Temporarily clean number fields for form submission
    numberFields.forEach(function(selector) {
        const element = $(selector);
        if (element.length && element.val()) {
            originalValues[selector] = element.val();
            const cleanValue = element.val().replace(/[^0-9.]/g, '');
            element.val(cleanValue);
        }
    });
    // Add data from separate filter forms
    let priceData = $('.priceFilter').find('input').filter(':enabled').serialize();
    
    // Get current category to determine which property types to collect
    const currentCategory = filters.category || urlCategory || $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val() || 'for_sale';
    
    // Only collect beds/baths data for non-commercial categories
    let bedsData = '';
    if (currentCategory !== 'commercial_sale' && currentCategory !== 'commercial_rental') {
        bedsData = $('.bedsNBathFilter').find('input:checked').serialize();
    }
    // Only collect property types from the current category's container
    let propertyData = '';
    if (currentCategory === 'for_sale' || currentCategory === 'residential_sale') {
        // For residential sales, collect sale_type[] checkboxes from current category container
        let allSaleTypeChecked = $(`.propertyType-filter-container.${currentCategory} input[name="sale_type[]"]:checked`).serialize();
        
        // Check if "All" checkbox is checked for this category
        const allCheckbox = $(`.propertyType-filter-container.${currentCategory} input[name="allBtn"][value="all"]:checked`);
        const isAllSelected = allCheckbox.length > 0;
        
        // If "All" is selected, add a special parameter to indicate this
        propertyData = allSaleTypeChecked;
        if (isAllSelected) {
            propertyData += (propertyData ? '&' : '') + 'all_property_types=true';
            console.log(`All property types selected for residential - added flag`);
        }
        console.log(`Collecting residential property data - using: ${propertyData}`);
    } else if (currentCategory === 'commercial_sale') {
        // For commercial sales, only collect comm_type[] checkboxes from current category container
        propertyData = $(`.propertyType-filter-container.${currentCategory} input[name="comm_type[]"]:checked`).serialize();
        
        // Check if "All" checkbox is checked for commercial
        const allCheckbox = $(`.propertyType-filter-container.${currentCategory} input[name="allBtn"][value="all"]:checked`);
        const isAllSelected = allCheckbox.length > 0;
        
        if (isAllSelected) {
            propertyData += (propertyData ? '&' : '') + 'all_property_types=true';
            console.log(`All property types selected for commercial - added flag`);
        }
        console.log(`Collecting commercial property data: ${propertyData}`);
    } else if (currentCategory === 'residential_rental') {
        // For residential rentals, collect type[] checkboxes from current category container
        propertyData = $(`.propertyType-filter-container.${currentCategory} input[name="type[]"]:checked`).serialize();
        
        // Check if "All" checkbox is checked for residential rental
        const allCheckbox = $(`.propertyType-filter-container.${currentCategory} input[name="allBtn"][value="all"]:checked`);
        const isAllSelected = allCheckbox.length > 0;
        
        if (isAllSelected) {
            propertyData += (propertyData ? '&' : '') + 'all_property_types=true';
            console.log(`All property types selected for residential rental - added flag`);
        }
        console.log(`Collecting residential rental property data: ${propertyData}`);
    } else if (currentCategory === 'commercial_rental') {
        // For commercial rentals, collect type[] checkboxes from current category container
        propertyData = $(`.propertyType-filter-container.${currentCategory} input[name="type[]"]:checked`).serialize();
        
        // Check if "All" checkbox is checked for commercial rental
        const allCheckbox = $(`.propertyType-filter-container.${currentCategory} input[name="allBtn"][value="all"]:checked`);
        const isAllSelected = allCheckbox.length > 0;
        
        if (isAllSelected) {
            propertyData += (propertyData ? '&' : '') + 'all_property_types=true';
            console.log(`All property types selected for commercial rental - added flag`);
        }
        console.log(`Collecting commercial rental property data: ${propertyData}`);
    } else if (currentCategory === 'land_sale') {
        // For land sales, collect sale_type[] checkboxes from current category container
        propertyData = $(`.propertyType-filter-container.${currentCategory} input[name="sale_type[]"]:checked`).serialize();
        
        // Check if "All" checkbox is checked for land sale
        const allCheckbox = $(`.propertyType-filter-container.${currentCategory} input[name="allBtn"][value="all"]:checked`);
        const isAllSelected = allCheckbox.length > 0;
        
        if (isAllSelected) {
            propertyData += (propertyData ? '&' : '') + 'all_property_types=true';
            console.log(`All property types selected for land sale - added flag`);
        }
        console.log(`Collecting land sale property data: ${propertyData}`);
    }

    let moreData = $('.moreFilters').find('input, select').filter(function() {
        const element = $(this);
        const isEnabled = element.is(':enabled');
        const isChecked = element.is(':checked');
        const isText = element.attr('type') === 'text';
        const isNumber = element.attr('type') === 'number';
        const isSelect = element.is('select');
        const hasValue = element.val() && element.val().trim() !== '';
        
        // // Skip user_type checkboxes to avoid duplication - they're handled separately
        // if (element.attr('name') === 'user_type[]') {
        //     return false;
        // }
        
        // Include if it's a checked checkbox/radio OR a text/number/select input with a value
        return isEnabled && (isChecked || ((isText || isNumber || isSelect) && hasValue));
    }).serialize();

    // // Add user_type data separately to avoid duplication
    // if (filters.user_type && filters.user_type.length > 0) {
    //     const userTypeParams = filters.user_type.map(type => `user_type%5B%5D=${encodeURIComponent(type)}`).join('&');
    //     moreData = moreData ? `${moreData}&${userTypeParams}` : userTypeParams;
    // }
    // Restore formatted values for display
    Object.keys(originalValues).forEach(function(selector) {
        $(selector).val(originalValues[selector]);
    });
    console.log('More filters data:', moreData);

    // Combine all form data
    let allFormData = [formData, priceData, bedsData, propertyData, moreData].filter(data => data.length > 0).join('&');

    let searchTerms = $('#searchTerms').val() || '';
    if (searchTerms) {
        allFormData += `&searchTerms=${encodeURIComponent(searchTerms)}`;
    }
    formData = allFormData;
    // Clean up form data to remove unwanted parameters
    const formParams = new URLSearchParams(formData);
    const cleanParams = new URLSearchParams();
    // Copy all parameters, but filter out unwanted ones based on category
    for (const [key, value] of formParams) {
        const shouldInclude = shouldIncludeParameter(key, value, currentCategory);
        if (shouldInclude) {
            cleanParams.append(key, value);
        }
    }
    formData = cleanParams.toString();
    console.log('Final form data being sent:', formData);
    console.log('Current search-query-param field:', $('#search-query-param').val());
    let params = new URLSearchParams(formData);
    let summaryData = {};

    // Get category from filters object (most reliable source) or fallback to other sources
    let selectedCategory = filters.category || urlParams.get('category') || $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
    
    // Get the proper display label for the category
    let selectedCategoryLabel = '';
    if (selectedCategory) {
        const categoryDisplayMap = {
            'for_sale': 'Residential for sale',
            'residential_sale': 'Residential for sale',
            'commercial_sale': 'Commercial for sale',
            'residential_rental': 'Residential for rent',
            'commercial_rental': 'Commercial for rent',
            'land_sale': 'Land for sale'
        };
        selectedCategoryLabel = categoryDisplayMap[selectedCategory] || selectedCategory;
        
        // Also try to get from DOM as fallback
        if (!selectedCategoryLabel || selectedCategoryLabel === selectedCategory) {
            let labelEl = document.querySelector(`label[for="${selectedCategory}"]`);
            if (labelEl) {
                selectedCategoryLabel = labelEl.textContent.trim();
            }
        }
    }

    console.log('applyAndSubmitFilter - selectedCategoryLabel:', selectedCategoryLabel);
    console.log('applyAndSubmitFilter - selectedCategory:', selectedCategory);
    console.log('applyAndSubmitFilter - filters.category:', filters.category);

    const categoryFieldsMap = {
        for_sale: ['minimum_price', 'maximum_price', 'min_price', 'max_price', 'beds', 'attached_bath', 'sale_type[]', 'keyword', 'user_type[]', 'min_sqft', 'max_sqft', 'min_lot_size', 'max_lot_size', 'min_year_built', 'max_year_built'],
        residential_sale: ['minimum_price', 'maximum_price', 'min_price', 'max_price', 'beds', 'attached_bath', 'sale_type[]', 'keyword', 'user_type[]', 'min_sqft', 'max_sqft', 'min_lot_size', 'max_lot_size', 'min_year_built', 'max_year_built'],
        commercial_sale: ['minimum_price', 'maximum_price', 'min_price', 'max_price', 'comm_type[]', 'keyword', 'user_type[]', 'min_sqft', 'max_sqft', 'min_lot_size', 'max_lot_size', 'min_year_built', 'max_year_built'],
        residential_rental: ['minimum_price', 'maximum_price', 'min_price', 'max_price', 'beds', 'attached_bath', 'type[]', 'keyword', 'user_type[]', 'parking[]', 'laundry[]', 'pets[]', 'utilities[]'],
        commercial_rental: ['minimum_price', 'maximum_price', 'min_price', 'max_price', 'type[]', 'keyword', 'user_type[]', 'min_sqft', 'max_sqft', 'min_lot_size', 'max_lot_size', 'min_year_built', 'max_year_built', 'min_building_size', 'max_building_size'],
        land_sale: ['minimum_price', 'maximum_price', 'min_price', 'max_price']
    };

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

    const multiFields = ["sale_type[]", "user_type[]", "comm_type[]", "type[]", "parking[]", "laundry[]", "pets[]", "utilities[]"];

    const allowedFields = categoryFieldsMap[selectedCategory] || [];

    for (let [key, value] of params.entries()) {
        if (!allowedFields.includes(key) || value.trim() === '') continue;
        if (['min_price', 'max_price', 'min_sqft', 'max_sqft', 'min_lot_size', 'max_lot_size', 'min_year_built', 'max_year_built', 'min_building_size', 'max_building_size'].includes(key)) continue;

        const cleanKey = key.replace("[]", "");
        const title = fieldMap[cleanKey] || cleanKey;

        if (key === 'beds' && value !== '0') {
            value = value + "+";
        } else if (key === 'beds' && value === '0') {
            value = "Studio";
        } else if (key === 'attached_bath') {
            value = value + "+";
        }

        if (multiFields.includes(key)) {
            if (!summaryData[title]) summaryData[title] = [];
            summaryData[title].push(value);
        } else {
            summaryData[title] = value;
        }
    }

    const formatNumber = (num) => num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

    const sqFtToAcres = (sqFt) => {
        const acres = sqFt / 43560;
        return acres < 1 ? acres.toFixed(2) + " Acres" : acres.toFixed(acres % 1 === 0 ? 0 : 2) + " Acres";
    };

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

    const minPrice = params.get('min_price');
    const maxPrice = params.get('max_price');
    const priceRange = formatRange("Price", minPrice, maxPrice, '$');
    if (priceRange) summaryData["Price"] = priceRange.replace("Price: ", "");

    const minSqft = params.get('min_sqft');
    const maxSqft = params.get('max_sqft');
    const sqftRange = formatRange("Sqft", minSqft, maxSqft, '', ' sq ft');
    if (sqftRange) summaryData["Sqft"] = sqftRange.replace("Sqft: ", "");

    const minBuilding = params.get('min_building_size');
    const maxBuilding = params.get('max_building_size');
    // alert(1);
    // alert(minBuilding);
    // alert(maxBuilding);
    const buildingRange = formatRange("Square footage", minBuilding, maxBuilding, '', ' sq ft');
    if (buildingRange) summaryData["Square footage"] = buildingRange.replace("Square footage: ", "");

    const minLot = params.get('min_lot_size');
    const maxLot = params.get('max_lot_size');
    if (minLot || maxLot) {
        let minFormatted = minLot && parseInt(minLot) >= 10890 ? sqFtToAcres(parseInt(minLot)) : minLot ? formatNumber(parseInt(minLot)) + " sq ft" : null;
        let maxFormatted = maxLot && parseInt(maxLot) >= 10890 ? sqFtToAcres(parseInt(maxLot)) : maxLot ? formatNumber(parseInt(maxLot)) + " sq ft" : null;
        summaryData["Lot Size"] = minFormatted && maxFormatted ? `${minFormatted}–${maxFormatted}` : minFormatted ? `From ${minFormatted}` : maxFormatted ? `Up to ${maxFormatted}` : null;
    }

    const minYear = params.get('min_year_built');
    const maxYear = params.get('max_year_built');
    const yearRange = formatRange("Year Built", minYear, maxYear);
    if (yearRange) summaryData["Year Built"] = yearRange.replace("Year Built: ", "");

    let summaryParts = [];
    for (let title in summaryData) {
        let value = summaryData[title];
        summaryParts.push(Array.isArray(value) ? `${title}: ${value.join(', ')}` : `${title}: ${value}`);
    }

    if (selectedCategoryLabel) {
        summaryParts.unshift(`Category: ${selectedCategoryLabel}`);
    }

    // Only update the search results summary if we're not in the middle of a category change
    // This prevents conflicts with the save search summary format
    const isUpdatingFromCategoryChange = $('.search-criteria-summary').data('category-updating');
    if (!isUpdatingFromCategoryChange) {
        $('.search-criteria-summary').html(summaryParts.join(' | ') || '<em>No criteria provided.</em>');
    }

    try {
        let response = await $.ajax({
            url: form.attr('action'),
            type: "GET",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.success) {
            if (response.redirectTo) {
                window.location.href = response.redirectTo;
            }
            $('#searchResults').html(response.html);
            $('.custom-dropdown').removeClass('open');
            // Initialize map only if map container exists
            try {
                if ($('#map').length > 0) {
            initMap();
                }
            } catch (mapError) {
                console.warn('Map initialization failed:', mapError);
                // Continue without map - don't let map errors break search results
            }
            try {
            initBxSlider();
            initListingSlider();
            } catch (sliderError) {
                console.warn('Slider initialization failed:', sliderError);
            }
            $('html, body').animate({
                scrollTop: $('#searchResults').offset().top - 200
            }, 'fast');
        }
    } catch (error) {
        console.error("AJAX request failed:", error);
    }
    updatePriceDropdownLabels();
    updateBedsBathsDropdownLabels();
    updateMoreFiltersCount();
    updatePropertyTypeCount();
}

$(document).on("submit", ".priceFilter, .bedsNBathFilter, .moreFilters, .sortBy, .propertyTypeFilter, .saveSearch", async function(e) {
    e.preventDefault();
    // Skip if we're currently restoring a saved search
    if (isRestoringSavedSearch) {
        console.log('Skipping form submission - restoring saved search in progress');
        return;
    }
    // alert(1);
    //Update the hidden sortBy value FIRST before cloning
    $('#sortBy').val($('#sortByDropdown').val());
    const formClass = this.className;
    console.log("Form submitted with class:", formClass);
    prepareSearchQueryParams(formClass);
    //Now clone inputs (they will include the correct sortBy value)
    await cloneInputToSubmitFilterForm($(this));
    //submit the filter
    applyAndSubmitFilter();
});

//start for save search from here
// Global filters object to store all search parameters

/**
 * Prepares search query parameters by collecting values from all filter forms
 * @param {string} formClass - The class of the form that triggered the update
 */
function prepareSearchQueryParams(formClass) {
    console.log("Preparing search query params for class:", formClass);
    // Always include address fields from the main form
    filters.street_number = $('#street_number').val();
    filters.street_name = $('#street_name').val();
    filters.street_type = $('#street_type').val();
    filters.city = $('#city').val();
    filters.state = $('#state').val();
    filters.zipcode = $('#zipcode').val();
    // Include searchTerms if available (check both search inputs)
    let searchTermsValue = $('#searchTerms').val();
    // Also check the header search input (for homepage searches)
    if (!searchTermsValue) {
        const headerSearchInput = $('.search-input');
        if (headerSearchInput.length && headerSearchInput.val()) {
            searchTermsValue = headerSearchInput.val();
        }
    }
    if (searchTermsValue) {
        filters.searchTerms = searchTermsValue;
    }
    // Include basic search parameters
    // Get category from the checked radio button or URL parameter (for saved searches)
    const urlParams = new URLSearchParams(window.location.search);
    const urlCategory = urlParams.get('category');
    const selectedRadio = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
    
    // For category changes, don't override the category that was just set
    if (formClass === 'categoryChange') {
        console.log('prepareSearchQueryParams - categoryChange detected, keeping existing category:', filters.category);
        // Just update the hidden field to match
        if (filters.category) {
            $('#category').val(filters.category);
        }
        // Clear all property type filters when category changes
        filters.sale_type = [];
        filters.comm_type = [];
        filters.type = [];
        filters.property_types = [];
    } else {
        // Prioritize URL category (for saved searches) over radio button
        if (urlCategory && isRestoringSavedSearch) {
            filters.category = urlCategory;
            $('#category').val(urlCategory);
        } else if (selectedRadio) {
            filters.category = selectedRadio;
            // Update the hidden category field
            $('#category').val(selectedRadio);
        } else if ($('#category').val()) {
            // Fallback to hidden field
            filters.category = $('#category').val();
        }
    }
    
    console.log('prepareSearchQueryParams - Final category:', filters.category);
    // Only set sale_type from hidden field if it's not already set by property type checkboxes
    const hiddenSaleType = $('#sale_type').val();
    if (hiddenSaleType && (!filters.sale_type || (Array.isArray(filters.sale_type) && filters.sale_type.length === 0))) {
        filters.sale_type = hiddenSaleType;
    }
    filters.sortBy = $('#sortBy').val();
    filters.page = $('#page').val();

    // Price filter parameters - ensure no commas for saving
    if (formClass.includes("priceFilter") || formClass === 'initialize') {
        let minPrice = $('#min_price').val();
        let maxPrice = $('#max_price').val();
        // Remove commas and any non-numeric characters except digits and decimal point
        filters.min_price = minPrice ? minPrice.replace(/[^0-9.]/g, '') : '';
        filters.max_price = maxPrice ? maxPrice.replace(/[^0-9.]/g, '') : '';
        // Note: We don't update the display fields here to avoid interfering with user input
        // The display formatting happens on blur events
    }

    // Beds/Baths filter parameters
    if (formClass.includes("bedsNBathFilter") || formClass === 'initialize' || formClass === 'categoryChange') {
        // Only collect beds/baths for non-commercial categories
        const currentCategory = filters.category || $('#category').val() || 'for_sale';
        if (currentCategory !== 'commercial_sale' && currentCategory !== 'commercial_rental') {
            filters.beds = $('input[name="beds"]:checked').val();
            filters.attached_bath = $('input[name="attached_bath"]:checked').val();
        } else {
            // Clear beds/baths for commercial categories
            filters.beds = '';
            filters.attached_bath = '';
        }
    }

    // Property type filter parameters - handle category-specific naming
    if (formClass.includes("propertyTypeFilter") || formClass === 'initialize' || formClass === 'categoryChange') {
        // Clear all property type arrays first
        filters.property_types = [];
        filters.sale_type = [];
        filters.comm_type = [];
        filters.type = [];
        // Collect checked property types based on current category (only from visible/active category)
        const currentCategory = filters.category || $('#category').val() || 'for_sale';
        // console.log('DEBUG: Collecting property types for category:', currentCategory);

        $(`.propertyType-filter-container.${currentCategory} input[type="checkbox"]:checked`).each(function() {
            if ($(this).val() !== 'all') {
                const inputName = $(this).attr('name');
                const inputValue = $(this).val();
                // console.log(`DEBUG: Found checked property type: ${inputValue} with name: ${inputName} for category: ${currentCategory}`);

                // Store in the correct array based on the input name and avoid duplicates
                if (inputName === 'sale_type[]') {
                    if (!filters.sale_type) filters.sale_type = [];
                    if (!filters.sale_type.includes(inputValue)) {
                        filters.sale_type.push(inputValue);
                    }
                } else if (inputName === 'comm_type[]') {
                    if (!filters.comm_type) filters.comm_type = [];
                    if (!filters.comm_type.includes(inputValue)) {
                        filters.comm_type.push(inputValue);
                    }
                } else if (inputName === 'type[]') {
                    if (!filters.type) filters.type = [];
                    if (!filters.type.includes(inputValue)) {
                        filters.type.push(inputValue);
                    }
                }
            }
        });
        // For backwards compatibility, if no category-specific types but property_types exist
        if (filters.property_types.length > 0 &&
            (!filters.sale_type || filters.sale_type.length === 0) &&
            (!filters.comm_type || filters.comm_type.length === 0) &&
            (!filters.type || filters.type.length === 0)) {
            // Determine current category and map accordingly
            const currentCategory = filters.category || $('#category').val();
            // console.log('DEBUG: Mapping property_types to category-specific arrays for category:', currentCategory);

            if (currentCategory === 'residential_sale' || currentCategory === 'for_sale') {
                filters.sale_type = [...filters.property_types];
            } else if (currentCategory === 'commercial_sale') {
                filters.comm_type = [...filters.property_types];
            } else if (currentCategory === 'commercial_rental' || currentCategory === 'residential_rental') {
                filters.type = [...filters.property_types];
            } else if (currentCategory === 'land_sale') {
                filters.sale_type = [...filters.property_types];
            }

            // Clear property_types after mapping to avoid duplication
            filters.property_types = [];
        }

        // console.log('DEBUG: Final property type filters after processing:', {
        //     category: currentCategory,
        //     sale_type: filters.sale_type,
        //     comm_type: filters.comm_type,
        //     type: filters.type,
        //     property_types: filters.property_types
        // });
    }

    // More filters parameters
    if (formClass.includes("moreFilters") || formClass === 'initialize') {
        // Keyword text input
        filters.keyword = $('#keyword').val() || '';
        // Open house checkbox
        filters.openhouse = $('input[name="openhouse"]:checked').length > 0 ? 'true' : '';
        
        // Listing type checkboxes - handle "All" checkbox properly
        filters.user_type = [];
        const allUserChecked = $('#allUser').prop('checked');

        if (allUserChecked) {
            // If "All" is checked, set both agent and landlord
            filters.user_type = ['agent', 'landlord'];
        } else {
            // Only collect individual selections when "All" is not checked
            $('input[name="user_type[]"]:checked').each(function() {
                const value = $(this).val();
                if (value && !filters.user_type.includes(value)) {
                    filters.user_type.push(value);
                }
            });
        }
        // Parking checkboxes - avoid duplicates
        filters.parking = [];
        $('input[name="parking[]"]:checked').each(function() {
            const value = $(this).val();
            if (value && !filters.parking.includes(value)) {
                filters.parking.push(value);
            }
        });
        // Laundry checkboxes - avoid duplicates
        filters.laundry = [];
        $('input[name="laundry[]"]:checked').each(function() {
            const value = $(this).val();
            if (value && !filters.laundry.includes(value)) {
                filters.laundry.push(value);
            }
        });
        // Pets checkboxes - avoid duplicates
        filters.pets = [];
        $('input[name="pets[]"]:checked').each(function() {
            const value = $(this).val();
            if (value && !filters.pets.includes(value)) {
                filters.pets.push(value);
            }
        });
        // Utilities checkboxes - avoid duplicates
        filters.utilities = [];
        $('input[name="utilities[]"]:checked').each(function() {
            const value = $(this).val();
            if (value && !filters.utilities.includes(value)) {
                filters.utilities.push(value);
            }
        });
        // Square footage text inputs - remove commas for saving
        let minSqft = $('#min_sqft').val() || '';
        let maxSqft = $('#max_sqft').val() || '';
        filters.min_sqft = minSqft ? minSqft.replace(/[^0-9.]/g, '') : '';
        filters.max_sqft = maxSqft ? maxSqft.replace(/[^0-9.]/g, '') : '';

        // Lot size select dropdowns
        filters.min_lot_size = $('#min_lot_size').val() || '';
        filters.max_lot_size = $('#max_lot_size').val() || '';

        // Year built number inputs
        filters.min_year_built = $('#min_year_built').val() || '';
        filters.max_year_built = $('#max_year_built').val() || '';
    }
    console.log("Filters prepared:", filters);
    updateURLFromFilters();
}

/**
 * Updates the URL parameters and search query param input based on current filters
 */

function updateURLFromFilters() {
    const params = new URLSearchParams();

    Object.keys(filters).forEach(key => {
        const value = filters[key];
        if (Array.isArray(value)) {
            value.forEach(val => {
                if (val !== '' && val !== undefined && val !== null) {
                    // Use proper array notation for array parameters
                    const paramKey = ['user_type', 'parking', 'laundry', 'pets', 'utilities', 'comm_type', 'type', 'sale_type'].includes(key) ?
                        key + '[]' :
                        key;
                    params.append(paramKey, val);
                }
            });
        } else if (value !== '' && value !== undefined && value !== null) {
            // Handle category properly for saved searches
            if (key === 'category') {
                // Save the category value directly - this is the most important parameter
                params.set('category', value);
                console.log('updateURLFromFilters - Saving category:', value);
            } else {
                params.set(key, value.toString());
            }
        }
    });

    const queryParam = params.toString();
    $('#search-query-param').val(queryParam);
    console.log('updateURLFromFilters - Updated search-query-param:', queryParam);
    updateSearchCriteriaSummary();
}

function numberWithCommas(x) {
    if (!x) return x;
    // First remove any existing commas and non-numeric characters
    x = x.toString().replace(/[^0-9.]/g, '');
    // Then add commas properly
    return x.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

/**
 * Updates the search criteria summary text
 */
function updateSearchCriteriaSummary() {
    console.log('updateSearchCriteriaSummary called - filters.category:', filters.category);
    let summary = '';
    // Address summary
    const addressParts = [];
    if (filters.street_number) addressParts.push(filters.street_number);
    if (filters.street_name) addressParts.push(filters.street_name);
    if (filters.street_type) addressParts.push(filters.street_type);
    if (filters.city || filters.state || filters.zipcode) {
        const locationParts = [];
        if (filters.city) locationParts.push(filters.city);
        if (filters.state) locationParts.push(filters.state);
        if (filters.zipcode) locationParts.push(filters.zipcode);
        addressParts.push(locationParts.join(', '));
    }
    if (addressParts.length > 0) {
        summary += 'Location: ' + addressParts.join(' ') + '\n';
    }
    
    // Handle searchTerms first (override location if present)
    if (filters.searchTerms) {
        summary = 'Search: ' + filters.searchTerms + '\n';
    }
    
    // Category - get the proper category display
    if (filters.category) {
        const categoryMap = {
            'for_sale': 'Residential for sale',
            'residential_sale': 'Residential for sale',
            'commercial_sale': 'Commercial for sale',
            'residential_rental': 'Residential for rent',
            'commercial_rental': 'Commercial for rent',
            'land_sale': 'Land for sale'
        };
        const categoryDisplay = categoryMap[filters.category] || filters.category;
        summary += 'Category: ' + categoryDisplay + '\n';
        console.log('updateSearchCriteriaSummary - Category set to:', categoryDisplay);
    }
    
    
    // Property Types - handle all category-specific types properly
    if (filters.sale_type && Array.isArray(filters.sale_type) && filters.sale_type.length > 0) {
        const uniqueTypes = [...new Set(filters.sale_type.filter(type => type && type.trim() !== ''))];
        if (uniqueTypes.length > 0) {
            summary += 'Property Type: ' + uniqueTypes.join(', ') + '\n';
        }
    } else if (filters.comm_type && Array.isArray(filters.comm_type) && filters.comm_type.length > 0) {
        const uniqueTypes = [...new Set(filters.comm_type.filter(type => type && type.trim() !== ''))];
        if (uniqueTypes.length > 0) {
            summary += 'Property Type: ' + uniqueTypes.join(', ') + '\n';
        }
    } else if (filters.type && Array.isArray(filters.type) && filters.type.length > 0) {
        const uniqueTypes = [...new Set(filters.type.filter(type => type && type.trim() !== ''))];
        if (uniqueTypes.length > 0) {
            summary += 'Property Type: ' + uniqueTypes.join(', ') + '\n';
        }
    }
    
    // Price range
    if (filters.min_price || filters.max_price) {
        summary += 'Price: ';
        if (filters.min_price && filters.max_price) {
            summary += '$' + numberWithCommas(filters.min_price) + '–$' + numberWithCommas(filters.max_price) + '\n';
        } else if (filters.min_price) {
            summary += 'From $' + numberWithCommas(filters.min_price) + '\n';
        } else if (filters.max_price) {
            summary += 'Up to $' + numberWithCommas(filters.max_price) + '\n';
        }
    }
    
    // Beds/Baths
    if (filters.beds || filters.attached_bath) {
        if (filters.beds) {
            summary += 'Beds: ' + (filters.beds === '0' ? 'Studio' : filters.beds + '+') + '\n';
        }
        if (filters.attached_bath) {
            summary += 'Attached Bath: ' + filters.attached_bath + '+\n';
        }
    }

    // More filters
    if (filters.keyword) {
        summary += 'Keywords: ' + filters.keyword + '\n';
    }
    if (filters.openhouse === 'true') {
        summary += 'Open House only\n';
    }
    
    // User type (listing type) - avoid duplicates and only update after Apply
    if (filters.user_type && filters.user_type.length > 0) {
        // Deduplicate and filter out empty values
        const uniqueUserTypes = [...new Set(filters.user_type.filter(type => type && type.trim() !== ''))];
        // If "All" is selected, show both agent and landlord only once
        if (uniqueUserTypes.length === 2 && uniqueUserTypes.includes('agent') && uniqueUserTypes.includes('landlord')) {
            summary += 'User Type: agent, landlord\n';
        } else if (uniqueUserTypes.length === 1) {
            summary += 'User Type: ' + uniqueUserTypes[0] + '\n';
        }
    }
    
    // Square footage  
    if (filters.min_sqft || filters.max_sqft) {
        summary += 'Sqft: ';
        if (filters.min_sqft && filters.max_sqft) {
            summary += numberWithCommas(filters.min_sqft) + '–' + numberWithCommas(filters.max_sqft) + ' sq ft\n';
        } else if (filters.min_sqft) {
            summary += 'From ' + numberWithCommas(filters.min_sqft) + ' sq ft\n';
        } else if (filters.max_sqft) {
            summary += 'Up to ' + numberWithCommas(filters.max_sqft) + ' sq ft\n';
        }
    }

    // Lot size
    if (filters.min_lot_size || filters.max_lot_size) {
        summary += 'Lot Size: ';
        const formatLotSize = (sqft) => {
            const sqftNum = parseFloat(sqft);
            if (sqftNum >= 43560) {
                const acres = (sqftNum / 43560).toFixed(2);
                return acres + (acres == 1 ? ' Acre' : ' Acres');
            }
            return numberWithCommas(sqft) + ' sq ft';
        };
        
        if (filters.min_lot_size && filters.max_lot_size) {
            summary += formatLotSize(filters.min_lot_size) + '–' + formatLotSize(filters.max_lot_size) + '\n';
        } else if (filters.min_lot_size) {
            summary += 'From ' + formatLotSize(filters.min_lot_size) + '\n';
        } else if (filters.max_lot_size) {
            summary += 'Up to ' + formatLotSize(filters.max_lot_size) + '\n';
        }
    }
    
    // Year built
    if (filters.min_year_built || filters.max_year_built) {
        summary += 'Year Built: ';
        if (filters.min_year_built && filters.max_year_built) {
            summary += filters.min_year_built + '–' + filters.max_year_built + '\n';
        } else if (filters.min_year_built) {
            summary += 'From ' + filters.min_year_built + '\n';
        } else if (filters.max_year_built) {
            summary += 'Up to ' + filters.max_year_built + '\n';
        }
    }

    // Amenities for residential rentals
    const amenities = [];
    if (filters.parking && filters.parking.length > 0) {
        amenities.push('Parking: ' + filters.parking.join(', '));
    }
    if (filters.laundry && filters.laundry.length > 0) {
        amenities.push('Laundry: ' + filters.laundry.join(', '));
    }
    if (filters.pets && filters.pets.length > 0) {
        amenities.push('Pets: ' + filters.pets.join(', '));
    }
    if (filters.utilities && filters.utilities.length > 0) {
        amenities.push('Utilities: ' + filters.utilities.join(', '));
    }
    if (amenities.length > 0) {
        summary += amenities.join('\n') + '\n';
    }
    
    $('.search-criteria-summary').text(summary.trim());
    console.log('updateSearchCriteriaSummary - Final summary:', summary.trim());
}

/**
 * Submits the save search form via AJAX
 */
function submitSaveSearch() {
    const keyword = $('#searchkeyword').val();
    const alertNotification = $('#alert_notification').val();
    const formData = $('.search-criteria-summary').text();
    const queryParam = $('#search-query-param').val();
    if (!keyword.trim()) {
        toastr.error("Please enter a search name.");
        return;
    }

    // Debug: Log current query parameters before saving
    // console.log('DEBUG: Save search - current query param:', queryParam);
    
    // Parse and debug the query parameters
    // const urlParams = new URLSearchParams(queryParam);
    // const debugParams = {
    //     category: urlParams.get('category'),
    //     type: urlParams.getAll('type[]'),
    //     comm_type: urlParams.getAll('comm_type[]'),
    //     sale_type: urlParams.getAll('sale_type[]'),
    //     property_types: urlParams.getAll('property_types[]')
    // };
    // console.log('DEBUG: Save search - parsed property type parameters:', debugParams);

    const payload = {
        name: keyword,
        alert: alertNotification,
        data: formData,
        queryParam: queryParam
    };
    console.log('Save search payload:', payload);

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
                if (alertNotification == 'no') {
                    toastr.success("Success!<br/> Your search has been saved");
                } else {
                    toastr.success("Success!<br/> Your search has been saved and you will now receive emails with any new properties.");
                }
                const toggleElement = document.getElementById('saveSearchToggle');
                if (toggleElement) {
                    toggleDropdown(toggleElement);
                }
                // Hide the success message after 3 seconds
                setTimeout(() => {
                    $('.criteria-saved-msg').hide();
                }, 3000);
            } else {
                if (data.redirect_url) {
                    location.href = data.redirect_url;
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

/**
 * Initialize the filters object from current URL parameters
 * This ensures save search captures ALL current search state
 */
function initializeFiltersFromURL() {
    console.log('Initializing filters from URL parameters...');
    const urlParams = new URLSearchParams(window.location.search);
    // Clear existing filters first
    Object.keys(filters).forEach(key => delete filters[key]);
    // Address fields
    if (urlParams.get('street_number')) filters.street_number = urlParams.get('street_number');
    if (urlParams.get('street_name')) filters.street_name = urlParams.get('street_name');
    if (urlParams.get('street_type')) filters.street_type = urlParams.get('street_type');
    if (urlParams.get('city')) filters.city = urlParams.get('city');
    if (urlParams.get('state')) filters.state = urlParams.get('state');
    if (urlParams.get('zipcode')) filters.zipcode = urlParams.get('zipcode');
    // Search terms (prioritize searchTerms if available)
    if (urlParams.get('searchTerms')) {
        filters.searchTerms = urlParams.get('searchTerms');
    }
    // Basic filters
    if (urlParams.get('category')) filters.category = urlParams.get('category');
    if (urlParams.get('min_price')) filters.min_price = urlParams.get('min_price');
    if (urlParams.get('max_price')) filters.max_price = urlParams.get('max_price');
    if (urlParams.get('beds')) filters.beds = urlParams.get('beds');
    if (urlParams.get('attached_bath')) filters.attached_bath = urlParams.get('attached_bath');
    if (urlParams.get('sortBy')) filters.sortBy = urlParams.get('sortBy');
    if (urlParams.get('page')) filters.page = urlParams.get('page');
    // Handle sale_type (can be single value or array) - only for sale categories
    const currentCategory = urlParams.get('category') || 'for_sale';
    const saleTypeValues = urlParams.getAll('sale_type[]');
    const singleSaleType = urlParams.get('sale_type');
    if (currentCategory.includes('sale') || currentCategory === 'for_sale') {
        if (saleTypeValues.length > 0) {
            filters.sale_type = saleTypeValues;
        } else if (singleSaleType && singleSaleType !== currentCategory) {
            filters.sale_type = singleSaleType;
        }
    }
    // More filters
    if (urlParams.get('keyword')) filters.keyword = urlParams.get('keyword');
    if (urlParams.get('openhouse')) filters.openhouse = urlParams.get('openhouse');
    if (urlParams.get('min_sqft')) filters.min_sqft = urlParams.get('min_sqft');
    if (urlParams.get('max_sqft')) filters.max_sqft = urlParams.get('max_sqft');
    if (urlParams.get('min_lot_size')) filters.min_lot_size = urlParams.get('min_lot_size');
    if (urlParams.get('max_lot_size')) filters.max_lot_size = urlParams.get('max_lot_size');
    if (urlParams.get('min_year_built')) filters.min_year_built = urlParams.get('min_year_built');
    if (urlParams.get('max_year_built')) filters.max_year_built = urlParams.get('max_year_built');
    // Array parameters
    // Around line 1105-1110, replace the user_type logic:
    const userTypeValues = urlParams.getAll('user_type[]');
    if (userTypeValues.length > 0) {
        // Only set user_type from URL if it's not already set by the form logic
        if (!filters.user_type || filters.user_type.length === 0) {
            filters.user_type = [...new Set(userTypeValues.filter(val => val && val.trim() !== ''))];
        }
    } else {
        // If no user_type in URL, set default to "All" (both agent and landlord)
        if (!filters.user_type || filters.user_type.length === 0) {
            filters.user_type = ['agent', 'landlord'];
        }
    }
    const parkingValues = urlParams.getAll('parking[]');
    if (parkingValues.length > 0) filters.parking = [...new Set(parkingValues.filter(val => val && val.trim() !== ''))];
    const laundryValues = urlParams.getAll('laundry[]');
    if (laundryValues.length > 0) filters.laundry = [...new Set(laundryValues.filter(val => val && val.trim() !== ''))];
    const petsValues = urlParams.getAll('pets[]');
    if (petsValues.length > 0) filters.pets = [...new Set(petsValues.filter(val => val && val.trim() !== ''))];
    const utilitiesValues = urlParams.getAll('utilities[]');
    if (utilitiesValues.length > 0) filters.utilities = [...new Set(utilitiesValues.filter(val => val && val.trim() !== ''))];
    // Handle category-specific property types - remove duplicates
    const commTypeValues = urlParams.getAll('comm_type[]');
    if (commTypeValues.length > 0 && currentCategory === 'commercial_sale') {
        filters.comm_type = [...new Set(commTypeValues.filter(val => val && val.trim() !== ''))];
    }
    const typeValues = urlParams.getAll('type[]');
    if (typeValues.length > 0 && (currentCategory.includes('rental') || currentCategory === 'type')) {
        filters.type = [...new Set(typeValues.filter(val => val && val.trim() !== ''))];
    }
    const propertyTypesValues = urlParams.getAll('property_types[]');
    if (propertyTypesValues.length > 0) {
        filters.property_types = [...new Set(propertyTypesValues.filter(val => val && val.trim() !== ''))];
    }
    console.log('Filters initialized from URL:', filters);
    // Update the query param input field immediately
    updateURLFromFilters();
}

/**
 * Initialize filters from current input values (for homepage searches)
 */
function initializeFiltersFromCurrentInputs() {
    console.log('Initializing filters from current input values...');
    // Clear existing filters first
    Object.keys(filters).forEach(key => delete filters[key]);
    // Get address fields from hidden inputs
    if ($('#street_number').val()) filters.street_number = $('#street_number').val();
    if ($('#street_name').val()) filters.street_name = $('#street_name').val();
    if ($('#street_type').val()) filters.street_type = $('#street_type').val();
    if ($('#city').val()) filters.city = $('#city').val();
    if ($('#state').val()) filters.state = $('#state').val();
    if ($('#zipcode').val()) filters.zipcode = $('#zipcode').val();
    // Get search terms from any search input
    let searchTermsValue = $('#searchTerms').val();
    if (!searchTermsValue) {
        const headerSearchInput = $('.search-input');
        if (headerSearchInput.length && headerSearchInput.val()) {
            searchTermsValue = headerSearchInput.val();
        }
    }
    if (searchTermsValue) {
        filters.searchTerms = searchTermsValue;
    }
    // Get category from selected radio button or hidden input
    const selectedRadio = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
    if (selectedRadio) {
        filters.category = selectedRadio;
    } else if ($('#category').val()) {
        filters.category = $('#category').val();
    }
    // Set default values if not already set
    if (!filters.sortBy) filters.sortBy = 'desc';
    if (!filters.page) filters.page = '1';
    console.log('Filters initialized from inputs:', filters);
    // Update the query param input field
    updateURLFromFilters();
}

function toggleFiltersBasedOnCategory(category) {
    // Get all filter containers
    const propertyTypeFilter = $('.propertyType-filter-container');
    const moreFilters = $('#moreFiltersContainer');
    const bedsBathsFilter = $('.beds-filter-container');
    
    // Show all filters by default
    propertyTypeFilter.removeClass('hide');
    moreFilters.removeClass('hide');
    bedsBathsFilter.removeClass('hide');
    
    // Hide specific filters for land_sale category
    if (category === 'land_sale') {
        propertyTypeFilter.addClass('hide');
        moreFilters.addClass('hide');
        bedsBathsFilter.addClass('hide');
    } else if (category === 'commercial_sale' || category === 'commercial_rental') {
        // Hide beds/baths filter for commercial categories
        bedsBathsFilter.addClass('hide');
        
        // Show only the relevant property type container
        propertyTypeFilter.addClass('hide');
        $(`.propertyType-filter-container.${category}`).removeClass('hide');
        
        // If the category doesn't have a specific container, show for_sale as default
        if ($(`.propertyType-filter-container.${category}`).length === 0) {
            $('.propertyType-filter-container.for_sale').removeClass('hide');
        }
    } else {
        // For other categories, show only the relevant property type container
        propertyTypeFilter.addClass('hide');
        $(`.propertyType-filter-container.${category}`).removeClass('hide');
        
        // If the category doesn't have a specific container, show for_sale as default
        if ($(`.propertyType-filter-container.${category}`).length === 0) {
            $('.propertyType-filter-container.for_sale').removeClass('hide');
        }
    }
}

// Initialize when DOM is ready
$(document).ready(function() {
    // Set up event listeners for all filter forms
    // Format price inputs with commas on blur
    $('#min_price, #max_price').on('blur', function() {
        let value = $(this).val().replace(/[^0-9.]/g, '');
        if (value && !isNaN(value)) {
            $(this).val(numberWithCommas(value));
        }
    });
    // Remove commas before form submission
    $('.priceFilter').on('submit', function(e) {
        e.preventDefault();
        $('#min_price, #max_price').each(function() {
            let value = $(this).val().replace(/[^0-9.]/g, '');
            $(this).val(value);
        });
        prepareSearchQueryParams('priceFilter');
        // Restore commas for display
        $('#min_price, #max_price').trigger('blur');
    });
    $('.bedsNBathFilter').on('submit', function(e) {
        e.preventDefault();
        prepareSearchQueryParams('bedsNBathFilter');
    });
    $('.propertyTypeFilter').on('submit', function(e) {
        e.preventDefault();
        prepareSearchQueryParams('propertyTypeFilter');
        applyAndSubmitFilter();
    });

    // Show the correct property type container based on initial URL category
    const urlParams = new URLSearchParams(window.location.search);
    const initialCategory = urlParams.get('category') || $('#category').val() || 'for_sale';
    
    // Use the toggle function to handle initial state
    toggleFiltersBasedOnCategory(initialCategory);

    // // Hide all property type containers first
    // $('.propertyType-filter-container').addClass('hide');
    
    // // Show the container for the current category
    // $(`.propertyType-filter-container.${initialCategory}`).removeClass('hide');
    
    // // If the category doesn't have a specific container, show for_sale as default
    // if ($(`.propertyType-filter-container.${initialCategory}`).length === 0) {
    //     $('.propertyType-filter-container.for_sale').removeClass('hide');
    // }
    
    // Update filters when individual checkboxes or inputs change
    $(document).on('change', '.propertyTypeFilter input[type="checkbox"], .moreFilters input[type="checkbox"], input[name="beds"], input[name="attached_bath"]', function() {
        const formClass = $(this).closest('.propertyTypeFilter').length ? 'propertyTypeFilter' : 
                          $(this).closest('.moreFilters').length ? 'moreFilters' : 'bedsNBathFilter';
        // Only update filters for moreFilters on Apply, not on change
        if (formClass === 'moreFilters') {
            // Do not update filters immediately for moreFilters
            return;
        }
        prepareSearchQueryParams(formClass);
    });
    // Ensure moreFilters only updates on submit
    
    // Update filters when text inputs change (with debounce)
    let debounceTimer;
    $(document).on('input', '#min_price, #max_price, #min_sqft, #max_sqft, #min_lot_size, #max_lot_size, #min_year_built, #max_year_built, #keyword', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const formClass = $(this).closest('.priceFilter').length ? 'priceFilter' : 'moreFilters';
            prepareSearchQueryParams(formClass);
        }, 500);
    });
    // Initialize filters with any existing values from all filter sections
    prepareSearchQueryParams('initialize');

    // Set up save search button click handler
    $('#saveSearchSubmit').on('click', submitSaveSearch);
    // Reset buttons
    $('#reset-price').on('click', function(e) {
        e.preventDefault();
        $('#min_price, #max_price').val('');
        prepareSearchQueryParams('priceFilter');
        applyAndSubmitFilter();
    });
    
    $('#reset-filters').on('click', function(e) {
        e.preventDefault();
        
        // Reset only more filters fields
        $('#moreFiltersContainer input[type="text"], #moreFiltersContainer input[type="number"]').val('');
        $('#moreFiltersContainer select').val('');
        $('#moreFiltersContainer input[type="checkbox"], #moreFiltersContainer input[type="radio"]').prop('checked', false);
        
        // Reset the first radio button in each group within more filters
        $('#moreFiltersContainer .radio-group input[type="radio"]:first').prop('checked', true);
        
        // Make sure "All" user type is checked by default
        $('#allUser').prop('checked', true);
        $('#byAgent, #byOwner').prop('checked', false);
        
        // Manually update only the more filters properties in the filters object
        filters.keyword = '';
        filters.openhouse = '';
        // filters.user_type = ['agent', 'landlord']; // Default to "All" (both agent and landlord)
        filters.parking = [];
        filters.laundry = [];
        filters.pets = [];
        filters.utilities = [];
        filters.min_sqft = '';
        filters.max_sqft = '';
        filters.min_lot_size = '';
        filters.max_lot_size = '';
        filters.min_year_built = '';
        filters.max_year_built = '';
        
        // Update URL and summary without affecting other filters
        updateURLFromFilters();

        // If your filter logic is tied to form submit, submit the form:
        $('.moreFilters').submit(); // This will trigger the same logic as "Apply"
    });
});

//end for save search search here

$(document).on("change", "#sortByDropdown", function() {
    // Skip if we're currently restoring a saved search
    if (isRestoringSavedSearch) {
        console.log('Skipping sort change - restoring saved search in progress');
        return;
    }
    const selectedSort = $('#sortByDropdown').val();
    $('#sortBy').val(selectedSort);
    console.log('Selected sort:', selectedSort);
    console.log('Hidden sortBy value:', $('#sortBy').val());
    applyAndSubmitFilter();
});

// Handle category radio button changes
$(document).on("change", ".sale-or-rent-dropdown .radio-group input[type='radio']", function() {
    // Skip if we're currently restoring a saved search
    if (isRestoringSavedSearch) {
        console.log('Skipping category change - restoring saved search in progress');
        return;
    }

    const selectedCategory = $(this).val();
    console.log('Category changed to:', selectedCategory);

    // Update the hidden category field
    $('#category').val(selectedCategory);

    // Update the dropdown button text
    const categoryLabel = $(this).next('label').text();
    $('.sale-or-rent-dropdown .dropdown-btn .btn-text').text(categoryLabel);

    // Update filters object
    filters.category = selectedCategory;
    
    // Set flag to prevent conflicts with search results summary during category change
    $('.search-criteria-summary').data('category-updating', true);
    
    // Immediately update the search query parameters to reflect the category change
    prepareSearchQueryParams('categoryChange');

    // Clear existing property type selections when category changes
    $('.propertyTypeFilter input[type="checkbox"]').prop('checked', false);
    
    // Use the toggle function to handle property type containers
    toggleFiltersBasedOnCategory(selectedCategory);
    
    // Call resetValue if it exists (from the blade file)
    if (typeof resetValue === 'function') {
        resetValue();
    }
    
    // Call updateDropdownTitle if it exists (from the blade file)
    if (typeof updateDropdownTitle === 'function') {
        updateDropdownTitle();
    }

    // Clear the flag to allow normal summary updates
    $('.search-criteria-summary').data('category-updating', false);
    // Apply the filter with the new category (this will update the summary)
    applyAndSubmitFilter();
});

async function cloneInputToSubmitFilterForm($sourceForm) {
    // alert('---4---');
    let $targetForm = $("#submitFilter");

    // Ensure page input exists
    if (!$('#page').length) {
        $targetForm.append(`<input type="hidden" name="page" id="page" value="1">`);
    } else {
        $('#page').val(1);
    }

    // Ensure sortBy input exists and is synced
    let sortByVal = $('#sortByDropdown').val() || 'desc';
    if (!$('#sortBy').length) {
        $targetForm.append(`<input type="hidden" name="sortBy" id="sortBy" value="${sortByVal}">`);
    } else {
        $('#sortBy').val(sortByVal);
    }

    $sourceForm.find("input, select").each(function() {
        let $input = $(this);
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
                if (value === null) {
                    $targetForm.find(`input[name='${name}'][value='${$input.val()}']`).remove();
                } else if (!$existing.length) {
                    $targetForm.append($("<input>", {
                        type: "hidden",
                        name,
                        value
                    }));
                }
            } else {
                if ($input.is(":checked")) {
                    if (!$existing.length) {
                        $targetForm.append($("<input>", {
                            type: 'hidden',
                            name,
                            value
                        }));
                    } else {
                        $existing.val(value);
                    }
                } else {
                    if (!$sourceForm.find(`input[name='${name}']:checked`).length) {
                        $targetForm.find(`input[name='${name}']`).remove();
                    }
                }
            }
        } else if ($existing.length) {
            $existing.val(value);
        } else if (value !== null) {
            $targetForm.append($("<input>", {
                type: "hidden",
                name,
                value
            }));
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
        labelText = "Baths:" + selectedBaths;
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

    appliedFiltersCount += $('#moreFiltersContainer input[type="text"], #moreFiltersContainer input[type="number"], #moreFiltersContainer select').filter(function() {
        if ($(this).is('select')) {
            let val = $(this).val();
            if (val === null) return false; // null means nothing selected
            return val !== '' && val !== '0' && val.toLowerCase() !== 'any';
        } else {
            return $(this).val() !== '';
        }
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
            if ($(this).attr('name') !== 'allBtn') { // Ignore 'All'
                let label = $(this).attr('data-label').trim();
                selectedValues.push(label);
            }
        });

        // Update the label
        if (selectedValues.length > 0) {
            let lastSelected = selectedValues[0]; // get LAST selected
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

// Update the hidden input field on pagination link click
$(document).on('click', '#paginationLinks a', function(e) {
    // alert('---5---');
    $('#sortBy').val($('#sortByDropdown').val());
    e.preventDefault();
    // Skip if we're currently restoring a saved search
    if (isRestoringSavedSearch) {
        console.log('Skipping pagination - restoring saved search in progress');
        return;
    }
    let page = $(this).attr('href').split('page=')[1]; // Extract the page number from URL
    $('#page').val(page);

    applyAndSubmitFilter(page);
});

function initMap() {
    const map = new google.maps.Map(document.getElementById('map'), {
        center: {
            lat: 41.8333491,
            lng: -71.4409135
        },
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
    geocoder.geocode({
        'address': address
    }, function(results, status) {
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
    const baseUrl = window.location.origin;
    const imageSrc = ad.media_img && ad.media_img.length > 0 ?
        `${baseUrl}/public/uploads/images/${ad.media_img[0].media_name}` :
        `${baseUrl}/public/uploads/images/placeholder.png`;

    return `
        <div style="float:left">
            <img src="${imageSrc}" width="250" height="165">
        </div>
        <br />$${formatNumber(ad.price)}
        ${ad.beds || ad.attached_bath ? '<br />' : ''}
        ${ad.beds ? `${ad.beds}bd` : ''}${ad.attached_bath ? ` | ${ad.attached_bath}ba` : ''}
        <br />${ad.street_num} ${ad.street_name} ${ad.street_type}, ${ad.city?.city_name}, ${ad.state?.state_name}
        ${ad.square_unit_space ? `<br />${ad.square_unit_space} sqft` : ''}
        <br /><br />
        <a target="_blank" href="${baseUrl}/real-estate/${ad.slug}">View Details</a>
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
// document.querySelectorAll(".js-click-store").forEach(el => {
// el.addEventListener('mouseover', openMarker, false);
// });
// }

// function openMarker() {
// markers.forEach(marker => {
// // console.log(marker);
// });
// }

function toggleDropdown(clickedElement) {
    // alert('---toggle---');
    let dropdown = clickedElement.closest(".custom-dropdown");
    let isOpen = dropdown.classList.contains("open");

    // Close all dropdowns before opening the selected one
    document.querySelectorAll(".custom-dropdown").forEach(function(drop) {
        drop.classList.remove("open");
    });

    // Toggle this dropdown
    if (!isOpen) {
        dropdown.classList.add("open");
    }
}

// Close dropdown when clicking outside
document.addEventListener("click", function(event) {
    if (!event.target.closest(".custom-dropdown")) {
        document.querySelectorAll(".custom-dropdown").forEach(function(drop) {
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

// Also handle property type checkboxes that might not be inside a form with propertyTypeFilter class
$(document).on('change', '.propertyType-filter-container input[type="checkbox"]', function() {
    prepareSearchQueryParams('propertyTypeFilter');
});