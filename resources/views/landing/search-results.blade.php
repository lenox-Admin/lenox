@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <style>
        .pac-container {
            z-index: 9999 !important;
            position: absolute !important;
        }
    </style>
@endsection
@section('main')
    <main>
        @include('components.landing.search-filters-widget')
        <section>
            <div class="container-fluid">
                <div class="row" id="searchResults">
                    {{-- @include('components.landing.search-results') --}}
                </div>
            </div>
        </section>
    </main>
@endsection
@section('page-js')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

    <script src="{{ asset('assets/js/jquery.bxslider.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.backstretch.js') }}"></script>
    <script src="{{ asset('assets/js/gmap-autofill-address.js') }}"></script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initAutocomplete">
    </script>

    <script>
        // Comprehensive saved search restoration function
        function restoreSavedSearchFilters() {
            const queryString = window.location.search;
            const urlParams = new URLSearchParams(queryString);
            // Extract all parameters from URL
            const params = {
                // Address fields
                street_number: urlParams.get('street_number'),
                street_name: urlParams.get('street_name'),
                street_type: urlParams.get('street_type'),
                city: urlParams.get('city'),
                state: urlParams.get('state'),
                zipcode: urlParams.get('zipcode'),
                // Basic filters
                category: urlParams.get('category'),
                min_price: urlParams.get('min_price'),
                max_price: urlParams.get('max_price'),
                beds: urlParams.get('beds'),
                attached_bath: urlParams.get('attached_bath'),
                sale_type: urlParams.get('sale_type'),
                // More filters
                keyword: urlParams.get('keyword'),
                searchTerms: urlParams.get('searchTerms'),
                openhouse: urlParams.get('openhouse'),
                min_sqft: urlParams.get('min_sqft'),
                max_sqft: urlParams.get('max_sqft'),
                min_lot_size: urlParams.get('min_lot_size'),
                max_lot_size: urlParams.get('max_lot_size'),
                min_year_built: urlParams.get('min_year_built'),
                max_year_built: urlParams.get('max_year_built'),
                            // Array parameters - using getAll() to get all values
            user_type: urlParams.getAll('user_type[]'),
            parking: urlParams.getAll('parking[]'),
            laundry: urlParams.getAll('laundry[]'),
            pets: urlParams.getAll('pets[]'),
            utilities: urlParams.getAll('utilities[]'),
            comm_type: urlParams.getAll('comm_type[]'),
            type: urlParams.getAll('type[]'),
            property_types: urlParams.getAll('property_types[]'),
            sale_type_array: urlParams.getAll('sale_type[]'),
            
            // Special flags
            all_property_types: urlParams.get('all_property_types')
        };
            console.log('Restoring saved search with params:', params);
            // Restore searchTerms first (priority over individual address fields)
            if (params.searchTerms) {
                $('#searchTerms').val(params.searchTerms);
                console.log('Restored searchTerms:', params.searchTerms);
            } else {
                // Only restore individual address fields if no searchTerms
                if (params.street_number) $('#street_number').val(params.street_number);
                if (params.street_name) $('#street_name').val(params.street_name);
                if (params.street_type) $('#street_type').val(params.street_type);
                if (params.city) $('#city').val(params.city);
                if (params.state) $('#state').val(params.state);
                if (params.zipcode) $('#zipcode').val(params.zipcode);
            }
            // Restore category selection - update both radio button and hidden field
            if (params.category) {
                $('input[name="sale_type"][value="' + params.category + '"]').prop('checked', true);
                $('#category').val(params.category);
                
                // Show/hide appropriate property type containers based on category
                if (typeof toggleFiltersBasedOnCategory === 'function') {
                    toggleFiltersBasedOnCategory(params.category);
                }
                
                console.log('Restored category:', params.category);
            }
            // Handle sale_type parameter - could be single value or array from property types
            if (params.sale_type) {
                // If sale_type is a single specific property type (not 'for_sale'), 
                // check the corresponding property type checkbox
                if (params.sale_type !== 'for_sale') {
                    $('input[name="sale_type[]"][value="' + params.sale_type + '"]').prop('checked', true);
                    console.log('Restored specific sale_type:', params.sale_type);
                } else {
                    // Handle generic 'for_sale' - set category radio button
                    if (!params.category) {
                        $('input[name="sale_type"][value="for_sale"]').prop('checked', true);
                        $('#category').val('for_sale');
                    }
                }
            }
            // Handle sale_type array (property types)
            if (params.sale_type_array && params.sale_type_array.length > 0) {
                // Debug: Show all available sale_type checkboxes
                const allSaleTypeCheckboxes = $('input[name="sale_type[]"]');
                console.log('Available sale_type checkboxes:', allSaleTypeCheckboxes.length);
                allSaleTypeCheckboxes.each(function() {
                    console.log(' - value:', $(this).val(), 'visible:', $(this).is(':visible'));
                });
                params.sale_type_array.forEach(function(type) {
                    // Try both exact match and case-insensitive match
                    let checkbox = $('input[name="sale_type[]"][value="' + type + '"]');
                    if (checkbox.length === 0) {
                        // Try case-insensitive match
                        checkbox = $('input[name="sale_type[]"]').filter(function() {
                            return $(this).val().toLowerCase() === type.toLowerCase();
                        });
                    }
                    if (checkbox.length === 0) {
                        // Try with capital first letter
                        const capitalizedType = type.charAt(0).toUpperCase() + type.slice(1);
                        checkbox = $('input[name="sale_type[]"][value="' + capitalizedType + '"]');
                    }
                    checkbox.prop('checked', true);
                    console.log('Restored sale_type array item:', type, 'found checkboxes:', checkbox.length,
                        'checked:', checkbox.is(':checked'), 'value used:', checkbox.val());
                });
            }
            // Restore price filters - clean values and format for display
            if (params.min_price) {
                const cleanMinPrice = params.min_price.toString().replace(/[^0-9.]/g, '');
                $('#min_price').val(cleanMinPrice ? numberWithCommas(cleanMinPrice) : '');
            }
            if (params.max_price) {
                const cleanMaxPrice = params.max_price.toString().replace(/[^0-9.]/g, '');
                $('#max_price').val(cleanMaxPrice ? numberWithCommas(cleanMaxPrice) : '');
            }
            // Restore beds/baths
            if (params.beds) {
                $('input[name="beds"][value="' + params.beds + '"]').prop('checked', true);
            }
            if (params.attached_bath) {
                $('input[name="attached_bath"][value="' + params.attached_bath + '"]').prop('checked', true);
            }
            // Restore keyword and search terms
            if (params.keyword) $('#keyword').val(params.keyword);
            if (params.searchTerms) $('#searchTerms').val(params.searchTerms);
            
            // Restore sort dropdown
            const sortBy = urlParams.get('sortBy');
            if (sortBy) {
                $('#sortByDropdown').val(sortBy);
                $('#sortBy').val(sortBy);
                console.log('Restored sort order:', sortBy);
            }
            
            // Restore open house checkbox
            if (params.openhouse === 'true') {
                $('input[name="openhouse"]').prop('checked', true);
            }
            // Restore square footage text inputs - clean values and format for display
            if (params.min_sqft) {
                const cleanMinSqft = params.min_sqft.toString().replace(/[^0-9.]/g, '');
                $('#min_sqft').val(cleanMinSqft ? numberWithCommas(cleanMinSqft) : '');
            }
            if (params.max_sqft) {
                const cleanMaxSqft = params.max_sqft.toString().replace(/[^0-9.]/g, '');
                $('#max_sqft').val(cleanMaxSqft ? numberWithCommas(cleanMaxSqft) : '');
            }
            // Restore lot size (select dropdowns) ONLY if present in saved search
            if (params.min_lot_size) {
                $('#min_lot_size').val(params.min_lot_size);
                console.log('Restored min_lot_size:', params.min_lot_size);
            }
            if (params.max_lot_size) {
                $('#max_lot_size').val(params.max_lot_size);
                console.log('Restored max_lot_size:', params.max_lot_size);
            }
            // Restore year built number inputs
            if (params.min_year_built) $('#min_year_built').val(params.min_year_built);
            if (params.max_year_built) $('#max_year_built').val(params.max_year_built);
            // Restore array-based filters
            // User type (listing type)
            if (params.user_type && params.user_type.length > 0) {
                params.user_type.forEach(function(value) {
                    $('input[name="user_type[]"][value="' + value + '"]').prop('checked', true);
                });
            }
            // Parking
            if (params.parking && params.parking.length > 0) {
                params.parking.forEach(function(value) {
                    $('input[name="parking[]"][value="' + value + '"]').prop('checked', true);
                });
            }
            // Laundry
            if (params.laundry && params.laundry.length > 0) {
                params.laundry.forEach(function(value) {
                    $('input[name="laundry[]"][value="' + value + '"]').prop('checked', true);
                });
            }
            // Pets
            if (params.pets && params.pets.length > 0) {
                params.pets.forEach(function(value) {
                    $('input[name="pets[]"][value="' + value + '"]').prop('checked', true);
                });
            }
            // Utilities
            if (params.utilities && params.utilities.length > 0) {
                params.utilities.forEach(function(value) {
                    $('input[name="utilities[]"][value="' + value + '"]').prop('checked', true);
                });
            }
            // *** COMPREHENSIVE PROPERTY TYPE RESTORATION ***
            const currentCategory = params.category || 'for_sale';
            let categoryContainerSelector = `.propertyType-filter-container.${currentCategory}`;
            
            // If category-specific container doesn't exist, use for_sale as fallback
            if ($(categoryContainerSelector).length === 0) {
                categoryContainerSelector = '.propertyType-filter-container.for_sale';
            }
            
            console.log('Restoring property types for category:', currentCategory, 'using selector:', categoryContainerSelector);
            
            // Function to check property type checkbox with fallbacks
            function checkPropertyTypeCheckbox(containerSelector, inputName, value) {
                let selector = `${containerSelector} input[name="${inputName}"][value="${value}"]`;
                let checkbox = $(selector);
                
                if (checkbox.length === 0) {
                    // Try case-insensitive match
                    checkbox = $(`${containerSelector} input[name="${inputName}"]`).filter(function() {
                        return $(this).val().toLowerCase() === value.toLowerCase();
                    });
                }
                
                if (checkbox.length === 0) {
                    // Try with capital first letter
                    const capitalizedValue = value.charAt(0).toUpperCase() + value.slice(1);
                    checkbox = $(`${containerSelector} input[name="${inputName}"][value="${capitalizedValue}"]`);
                }
                
                if (checkbox.length > 0) {
                    checkbox.prop('checked', true);
                    console.log(`✓ Restored ${inputName}: ${value} (found: ${checkbox.length})`);
                } else {
                    console.log(`✗ Could not find checkbox for ${inputName}: ${value}`);
                }
                return checkbox.length > 0;
            }
            
            // Helper function to get the correct input name for each category
            function getInputNameForCategory(category) {
                switch(category) {
                    case 'residential_rental':
                        return 'type[]';
                    case 'commercial_rental':
                    case 'commercial_sale':
                        return 'comm_type[]';
                    case 'residential_sale':
                    case 'for_sale':
                    case 'land_sale':
                    default:
                        return 'sale_type[]';
                }
            }
            
            // Restore property types based on category and parameter type
            let restoredCount = 0;
            
            // For residential_rental: use type[] parameters
            if (currentCategory === 'residential_rental' && params.type && params.type.length > 0) {
                console.log('Restoring residential rental property types:', params.type);
                params.type.forEach(function(value) {
                    if (checkPropertyTypeCheckbox(categoryContainerSelector, 'type[]', value)) {
                        restoredCount++;
                    }
                });
            }
            
            // For commercial_rental and commercial_sale: use comm_type[] parameters
            if ((currentCategory === 'commercial_rental' || currentCategory === 'commercial_sale') && 
                params.comm_type && params.comm_type.length > 0) {
                console.log('Restoring commercial property types:', params.comm_type);
                params.comm_type.forEach(function(value) {
                    if (checkPropertyTypeCheckbox(categoryContainerSelector, 'comm_type[]', value)) {
                        restoredCount++;
                    }
                });
            }
            
            // For residential_sale, for_sale, and land_sale: use sale_type[] parameters
            if ((currentCategory === 'residential_sale' || currentCategory === 'for_sale' || currentCategory === 'land_sale') && 
                params.sale_type_array && params.sale_type_array.length > 0) {
                console.log('Restoring sale property types:', params.sale_type_array);
                params.sale_type_array.forEach(function(value) {
                    if (checkPropertyTypeCheckbox(categoryContainerSelector, 'sale_type[]', value)) {
                        restoredCount++;
                    }
                });
            }
            
            // Legacy: Handle property_types[] parameter (fallback)
            if (restoredCount === 0 && params.property_types && params.property_types.length > 0) {
                console.log('Using legacy property_types parameter:', params.property_types);
                const inputName = getInputNameForCategory(currentCategory);
                params.property_types.forEach(function(value) {
                    if (value === 'all') {
                        $(`${categoryContainerSelector} input[name="allBtn"][value="all"]`).prop('checked', true);
                        restoredCount++;
                    } else {
                        if (checkPropertyTypeCheckbox(categoryContainerSelector, inputName, value)) {
                            restoredCount++;
                        }
                    }
                });
            }
            
            // Handle single sale_type parameter (when it's a specific property type, not category)
            if (restoredCount === 0 && params.sale_type && params.sale_type !== 'for_sale' && params.sale_type !== currentCategory) {
                console.log('Restoring single sale_type as property type:', params.sale_type);
                const inputName = getInputNameForCategory(currentCategory);
                checkPropertyTypeCheckbox(categoryContainerSelector, inputName, params.sale_type);
            }
            
            // Handle "All" property types selection
            if (params.all_property_types === 'true') {
                console.log('Restoring "All" property types selection for category:', currentCategory);
                const allCheckbox = $(`${categoryContainerSelector} input[name="allBtn"][value="all"]`);
                if (allCheckbox.length > 0) {
                    allCheckbox.prop('checked', true);
                    // Trigger the change event to automatically check all individual property types
                    setTimeout(function() {
                        allCheckbox.trigger('change');
                        console.log('Triggered "All" checkbox change event');
                    }, 10);
                }
            }
            
            console.log(`Property type restoration completed. Restored ${restoredCount} property types for category: ${currentCategory}`);
            
            console.log('Saved search restoration completed');
            // Ensure correct property type container is visible after restoration
            console.log('Ensuring property type container is visible for category:', currentCategory);
            
            // Use the toggle function to show/hide appropriate containers
            if (typeof toggleFiltersBasedOnCategory === 'function') {
                toggleFiltersBasedOnCategory(currentCategory);
                console.log('Used toggleFiltersBasedOnCategory for category:', currentCategory);
            } else {
                // Fallback: manual container management
                $('.propertyType-filter-container').addClass('hide');
                // Show containers for all categories that have property types
                if (currentCategory === 'for_sale') {
                    $('.propertyType-filter-container.for_sale').removeClass('hide');
                } else if (currentCategory === 'residential_sale') {
                    $('.propertyType-filter-container.residential_sale').removeClass('hide');
                } else if (currentCategory === 'commercial_sale') {
                    $('.propertyType-filter-container.commercial_sale').removeClass('hide');
                } else if (currentCategory === 'residential_rental') {
                    $('.propertyType-filter-container.residential_rental').removeClass('hide');
                } else if (currentCategory === 'commercial_rental') {
                    $('.propertyType-filter-container.commercial_rental').removeClass('hide');
                } else if (currentCategory === 'land_sale') {
                    // Land sale typically doesn't have property types, so hide all
                    $('.propertyType-filter-container').addClass('hide');
                } else {
                    // Default fallback
                    $('.propertyType-filter-container.for_sale').removeClass('hide');
                }
                console.log('Used fallback container management for category:', currentCategory);
            }
            // Debug: Final state of checkboxes after restoration
            setTimeout(function() {
                const checkedSaleTypes = $('input[name="sale_type[]"]:checked');
                console.log('Final checkbox state after restoration - checked sale_type[]:', checkedSaleTypes
                    .length);
                checkedSaleTypes.each(function() {
                    const container = $(this).closest('.propertyType-filter-container');
                    console.log(' - checked:', $(this).val(), 'container:', container.attr('class'),
                        'visible:', !container.hasClass('hide'));
                });
            }, 50);
        }
        // Add numberWithCommas function for restoration
        function numberWithCommas(x) {
            if (!x) return x;
            // First remove any existing commas and non-numeric characters
            x = x.toString().replace(/[^0-9.]/g, '');
            // Then add commas properly
            return x.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
        // Get selected category for backwards compatibility
        let selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
        // Extract basic parameters for location display (backwards compatibility)
        const urlParams = new URLSearchParams(window.location.search);
        const state = urlParams.get('state');
        const city = urlParams.get('city');
        // Note: Restoration will be called in document.ready for proper timing
        const icon1 = "{{ asset('assets/img/house-icon.png') }}";
        const markers = [];
        const imageUrl = "{{ url('public/uploads/images') }}";

        if (state && city) {
            $('#searchkeyword').val(city + ', ' + state);
        } else if (state) {
            $('#searchkeyword').val(state);
        } else if (city) {
            $('#searchkeyword').val(city);
        } else {
            $('#searchkeyword').val('Rhodes Island');
        }
        // Document ready function for saved search restoration
        $(document).ready(function() {
            // Check if we have saved search parameters
            const urlParams = new URLSearchParams(window.location.search);
            const hasSearchParams = urlParams.toString().length > 0;
            // First update UI and show appropriate filters
            if (typeof updateDropdownTitle === 'function') updateDropdownTitle();
            if (typeof showHideFiltersOnCategory === 'function') showHideFiltersOnCategory();
            if (hasSearchParams) {
                // Set flag to prevent other searches during restoration
                if (typeof isRestoringSavedSearch !== 'undefined') {
                    isRestoringSavedSearch = true;
                    console.log('Set isRestoringSavedSearch = true');
                }
                // Show loading indicator while restoring
                $('#searchResults').html(
                    '<div style="text-align: center; padding: 50px;"><div style="font-size: 16px; color: #666;">Loading...</div></div>'
                    );
                // For saved searches: restore immediately and apply filters
                console.log('Restoring saved search parameters...');
                restoreSavedSearchFilters();
                // IMPORTANT: Initialize the filters object with current URL parameters
                // This ensures save search captures ALL parameters, not just applied filters
                if (typeof initializeFiltersFromURL === 'function') {
                    initializeFiltersFromURL();
                } else {
                    console.warn('initializeFiltersFromURL function not available, calling after delay');
                    setTimeout(function() {
                        if (typeof initializeFiltersFromURL === 'function') {
                            initializeFiltersFromURL();
                        }
                    }, 100);
                }
                // Apply filters with a small delay to ensure checkboxes are checked
                console.log('Applying saved search filters...');
                setTimeout(function() {
                    console.log('Executing delayed search after checkbox restoration...');
                    if (typeof applyAndSubmitFilter === 'function') {
                        applyAndSubmitFilter('saved_search_restore');
                    }
                }, 200);
                // Clear flag after a small delay to ensure restoration is complete
                setTimeout(function() {
                    if (typeof isRestoringSavedSearch !== 'undefined') {
                        isRestoringSavedSearch = false;
                        console.log('Set isRestoringSavedSearch = false');
                    }
                }, 2000);
            } else {
                // If no URL parameters, initialize from current input values
                console.log('No URL parameters found, initializing from current inputs...');
                if (typeof initializeFiltersFromCurrentInputs === 'function') {
                    initializeFiltersFromCurrentInputs();
                }
            }
        });
    </script>
    <script src="{{ asset('assets/js/search-listing.js?version=1.2.3') }}"></script>
    <script>
        $(document).on('click', ".save_as_favorite", function() {
            var selector = $(this);
            var slug = selector.data('slug');

            $.ajax({
                type: 'POST',
                url: '{{ route('save_favorite_ad') }}',
                data: {
                    slug: slug,
                    action: 'add',
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    if (data.status == 1) {
                        selector.find('.modern-save-indicator').html(data.msg);
                    } else {
                        if (data.redirect_url) {
                            location.href = data.redirect_url;
                        }
                    }
                }
            });
        });



        // Note: Category radio button change handler moved to search-listing.js for better consistency

        function resetValue() {
            $('#min_price, #max_price, #keyword, #min_sqft, #max_sqft, #min_lot_size, #max_lot_size, #min_year_built, #max_year_built')
                .val('');
            $('#page').val(1);
            $('input[name="beds"], input[name="attached_bath"]').prop('checked', false);
            $('.checkbox-group input[type="checkbox"], input[name="parking[]"], input[name="pets[]"], input[name="utilities[]"]')
                .prop('checked', false);
            $('#checkbox1').prop('checked', false);
            $("#max_lot_size option").removeAttr("disabled");
            let selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
            $("#submitFilter input[type='hidden']").each(function() {
                if ($(this).attr("name") !== "category" && $(this).attr("name") !== "user_type[]" && !$(this)
                    .hasClass('keep-values')) {
                    $(this).remove();
                }
            });

            if (selectedCategory === 'residential_rental' || selectedCategory === 'residential_sale') {
                let queryParams = getQueryParams();
                if (queryParams.sale_type) {
                    let saleTypes = Array.isArray(queryParams.sale_type) ? queryParams.sale_type : [queryParams.sale_type];
                    $('input[name="sale_type[]"]').each(function() {
                        if (saleTypes.includes($(this).val())) {
                            $(this).prop('checked', true);
                        }
                    });
                }
            } else {
                let newUrl = new URL(window.location.href);
                let params = newUrl.searchParams;
                params.delete('sale_type');
                $('#sale_type').val('');
                window.history.replaceState(null, '', newUrl.pathname + '?' + params.toString());
            }
        }

        function getQueryParams() {
            let params = new URLSearchParams(window.location.search);
            let queryParams = {};
            for (let pair of params.entries()) {
                let key = pair[0];
                let value = pair[1];
                if (queryParams[key]) {
                    queryParams[key] = [].concat(queryParams[key], value);
                } else {
                    queryParams[key] = value;
                }
            }
            return queryParams;
        }

        $('input[name="sale_type[]"]').on('change', function() {
            let checkedValues = $('input[name="sale_type[]"]:checked').map(function() {
                return this.value;
            }).get();

            let newUrl = new URL(window.location.href);
            if (checkedValues.length) {
                newUrl.searchParams.set('sale_type', checkedValues.join(','));
            } else {
                newUrl.searchParams.delete('sale_type');
            }

            // Update URL without reloading
            window.history.replaceState(null, '', newUrl.toString());
        });

        function updateDropdownTitle() {
            $('.sale-or-rent-dropdown').each(function() {
                let $dropdown = $(this);
                let $selectedRadio = $dropdown.find('.radio-group input[type="radio"]:checked');
                let $dropdownToggle = $dropdown.find('.custom-dropdown-toggle');
                let $dropdownTitle = $dropdown.find('.dropdown-title');

                if ($selectedRadio.length) {
                    let text = $selectedRadio.val().includes("sale") ? "For Sale" : "For Rent";
                    $dropdownToggle.html(text + '<span class="custom-caret"></span>');
                    $dropdownTitle.text(text);
                }
            });
        }

        async function showHideFiltersOnCategory() {
            let selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
            $('#filter-price-info').hide();
            if (selectedCategory == 'commercial_rental' || selectedCategory == 'commercial_sale') {
                // Hide all property type containers and remove their inputs from the target form
                if (selectedCategory == 'commercial_rental') {
                    $('#filter-price-info').show();
                }
                $('#min_sqft').attr('name', 'min_building_size');
                $('#max_sqft').attr('name', 'max_building_size');
                hideAndRemoveValue($('.beds-filter-container'));
            } else {
                // Hide and remove inputs for price and beds when "land_sale" is selected
                if (selectedCategory === 'land_sale') {
                    hideAndRemoveValue($('.beds-filter-container, #moreFiltersContainer'))
                } else {
                    $('.beds-filter-container, #moreFiltersContainer').removeClass('hide');
                }
                $('#min_sqft').attr('name', 'min_sqft');
                $('#max_sqft').attr('name', 'max_sqft');
            }

            if (selectedCategory === 'residential_rental') {
                $('.residentialMoreFilters').removeClass('hide');
                hideAndRemoveValue($('#lotSizeFilter, #sqFtFilter, #yearBuiltFilter'));
            } else {
                // Hide all property type containers and remove their inputs from the target form
                hideAndRemoveValue($('.residentialMoreFilters'));
                $('#lotSizeFilter, #sqFtFilter, #yearBuiltFilter').removeClass('hide');
            }

            if (selectedCategory === 'residential_sale') {
                $('.residentialSaleMoreFilters').removeClass('hide');;
            } else {
                // Hide all property type containers and remove their inputs from the target form
                hideAndRemoveValue($('.residentialSaleMoreFilters'));
            }

            // Hide all property type containers and remove their inputs from the target form
            hideAndRemoveValue($('.propertyType-filter-container'));

            // Show selected category and keep its inputs in the target form
            $('.propertyType-filter-container.' + selectedCategory).removeClass('hide');
        }

        function hideAndRemoveValue(element) {
            let $targetForm = $("#submitFilter");
            element.addClass('hide')
                .find('input')
                .each(function() {
                    // Uncheck checkboxes, clear other inputs, and remove hidden values
                    if ($(this).is(':checkbox') || $(this).is(':radio')) {
                        // $(this).prop('checked', false);
                    } else {
                        $(this).val('');
                    }
                    $targetForm.find(`input[name="${$(this).attr('name')}"]`).remove();
                });
        }

        document.querySelectorAll('.checkbox-group input[type="checkbox"][value="all"]').forEach(allCheckbox => {
            allCheckbox.addEventListener('change', function() {
                let checkboxGroup = this.closest('.checkbox-group');
                let checkboxes = checkboxGroup.querySelectorAll('input[type="checkbox"]:not(#all)');

                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            let minSelect = document.querySelector("#min_lot_size");
            let maxSelect = document.querySelector("#max_lot_size");

            function disableInvalidMaxOptions() {
                let minValue = parseFloat(minSelect.value) || 0;

                maxSelect.querySelectorAll("option").forEach(option => {
                    let maxValue = parseFloat(option.value) || 0;
                    option.disabled = maxValue <= minValue;
                });
            }

            minSelect.addEventListener("change", disableInvalidMaxOptions);
            disableInvalidMaxOptions(); // Run on load
        });

        document.getElementById('reset-filters').addEventListener('click', function(e) {
            e.preventDefault(); // Stop default link behavior

            // Only reset More Filters checkboxes & fields inside #moreFiltersContainer
            $('#moreFiltersContainer input[type="checkbox"]').prop('checked', false);
            $('#moreFiltersContainer input[type="text"], #moreFiltersContainer select').val('');

            // Remove corresponding hidden inputs if you are adding any to the form dynamically
            const moreFilterNames = ['parking[]', 'laundry[]', 'pets[]', 'utilities[]', 'user_type[]'];

            moreFilterNames.forEach(name => {
                $("#submitFilter").find(`input[name="${name}"]`).remove();
            });

            // Submit the form programmatically
            document.querySelector('form.moreFilters').submit();
            location.reload();
        });

        document.getElementById('reset-price').addEventListener('click', function(e) {
            $('#min_price, #max_price').val('');
        });
    </script>
@endsection