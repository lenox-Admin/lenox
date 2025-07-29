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
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initAutocomplete"></script>

<script>
    let selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    const state = urlParams.get('state');
    const city = urlParams.get('city');
    const category = urlParams.get('category');
    const minPrice = urlParams.get('min_price');
    const maxPrice = urlParams.get('max_price');
    const beds = urlParams.get('beds');
    const attachedBath = urlParams.get('attached_bath');
    const saleType = urlParams.get('sale_type');
    const keyword = urlParams.get('keyword');
    const minSqft = urlParams.get('min_sqft');
    const maxSqft = urlParams.get('max_sqft');
    const minLotSize = urlParams.get('min_lot_size');
    const maxLotSize = urlParams.get('max_lot_size');
    const minYearBuilt = urlParams.get('min_year_built');
    const maxYearBuilt = urlParams.get('max_year_built');
    const userType = urlParams.get('user_type[]');
    const parking = urlParams.get('parking[]');
    const laundry = urlParams.get('laundry[]');
    const pets = urlParams.get('pets[]');
    const utilities = urlParams.get('utilities[]');
    const commType = urlParams.get('comm_type[]');
    const type = urlParams.get('type[]');
    const propertyTypes = urlParams.getAll('property_types');

    if (selectedCategory == 'for_sale' || selectedCategory == 'residential_sale') {
        $("#min_price").val(minPrice);
        $("#max_price").val(maxPrice);
        $('input[name="beds"][value="'+ beds +'"]').prop('checked', true);
        $('input[name="attached_bath"][value="'+ attachedBath +'"]').prop('checked', true);
        $('input[name="sale_type[]"][value="'+ saleType +'"]').prop('checked', true);
        $('#keyword').val(keyword);
        $('input[name="user_type[]"][value="'+ userType +'"]').prop('checked', true);
        $("#min_sqft").val(minSqft);
        $("#max_sqft").val(maxSqft);
        $('#min_lot_size').val(minLotSize);
        $('#max_lot_size').val(maxLotSize);
        $('#min_year_built').val(minYearBuilt);
        $('#max_year_built').val(maxYearBuilt);
        propertyTypes.forEach(type => {
            $('input[name="sale_type[]"][value="'+ type +'"]').prop('checked', true);
        });
        if (propertyTypes.includes('all')) {
            $('input[name="allBtn"][value="all"]').prop('checked', true);
        }
    }
    if (selectedCategory == 'commercial_sale') {
        $("#min_price").val(minPrice);
        $("#max_price").val(maxPrice);
        $('input[name="comm_type[]"][value="'+ commType +'"]').prop('checked', true);
        $('#keyword').val(keyword);
        $('input[name="user_type[]"][value="'+ userType +'"]').prop('checked', true);
        $("#min_sqft").val(minSqft);
        $("#max_sqft").val(maxSqft);
        $('#min_lot_size').val(minLotSize);
        $('#max_lot_size').val(maxLotSize);
        $('#min_year_built').val(minYearBuilt);
        $('#max_year_built').val(maxYearBuilt);
        propertyTypes.forEach(type => {
            $('input[name="comm_type[]"][value="'+ type +'"]').prop('checked', true);
        });
        if (propertyTypes.includes('all')) {
            $('input[name="allBtn"][value="all"]').prop('checked', true);
        }
    }
    if (selectedCategory == 'residential_rental') {
        $("#min_price").val(minPrice);
        $("#max_price").val(maxPrice);
        $('input[name="beds"][value="'+ beds +'"]').prop('checked', true);
        $('input[name="attached_bath"][value="'+ attachedBath +'"]').prop('checked', true);
        $('input[name="type[]"][value="'+ type +'"]').prop('checked', true);
        $('#keyword').val(keyword);
        $('input[name="user_type[]"][value="'+ userType +'"]').prop('checked', true);
        $('input[name="parking[]"][value="'+ parking +'"]').prop('checked', true);
        $('input[name="laundry[]"][value="'+ laundry +'"]').prop('checked', true);
        $('input[name="pets[]"][value="'+ pets +'"]').prop('checked', true);
        $('input[name="utilities[]"][value="'+ utilities +'"]').prop('checked', true);
        propertyTypes.forEach(type => {
            $('input[name="type[]"][value="'+ type +'"]').prop('checked', true);
        });
        if (propertyTypes.includes('all')) {
            $('input[name="allBtn"][value="all"]').prop('checked', true);
        }
    }
    if (selectedCategory == 'commercial_rental') {
        $("#min_price").val(minPrice);
        $("#max_price").val(maxPrice);
        $('input[name="type[]"][value="'+ type +'"]').prop('checked', true);
        $('#keyword').val(keyword);
        $('input[name="user_type[]"][value="'+ userType +'"]').prop('checked', true);
        $("#min_sqft").val(minSqft);
        $("#max_sqft").val(maxSqft);
        $('#min_lot_size').val(minLotSize);
        $('#max_lot_size').val(maxLotSize);
        $('#min_year_built').val(minYearBuilt);
        $('#max_year_built').val(maxYearBuilt);
        propertyTypes.forEach(type => {
            $('input[name="type[]"][value="'+ type +'"]').prop('checked', true);
        });
        if (propertyTypes.includes('all')) {
            $('input[name="allBtn"][value="all"]').prop('checked', true);
        }
    }
    if (selectedCategory == 'land_sale') {
        $("#min_price").val(minPrice);
        $("#max_price").val(maxPrice);
    }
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

</script>
<script src="{{ asset('assets/js/search-listing.js?version=1.0.2') }}"></script>
<script>

    $(document).on('click', ".save_as_favorite", function(){
        var selector = $(this);
        var slug = selector.data('slug');

        $.ajax({
            type : 'POST',
            url : '{{ route('save_favorite_ad') }}',
            data : { slug : slug, action: 'add',  _token : '{{ csrf_token() }}' },
            success : function (data) {
                if (data.status == 1){
                    selector.find('.modern-save-indicator').html(data.msg);
                }else {
                    if (data.redirect_url){
                        location.href= data.redirect_url;
                    }
                }
            }
        });
    });

    $(document).ready(function () {
        updateDropdownTitle();
        showHideFiltersOnCategory();
        // $('.priceFilter, .bedsNBathFilter, .propertyTypeFilter, .moreFilters').submit();
    });


    $('.sale-or-rent-dropdown .radio-group input[type="radio"]').on('change', async function () {
        let selectedValue = $(this).val();
        $('#category').val(selectedValue); // Update category input
        const urlParams = new URLSearchParams(window.location.search);
        const saleType = urlParams.get('sale_type');
        $('#sale_type').val(saleType); // Update sale_type input
        resetValue();
        updateDropdownTitle();
        await showHideFiltersOnCategory();
        applyAndSubmitFilter(); // Apply and submit the filter
    });

    function resetValue() {
        $('#min_price, #max_price, #keyword, #min_sqft, #max_sqft, #min_lot_size, #max_lot_size, #min_year_built, #max_year_built').val('');
        $('#page').val(1);
        $('input[name="beds"], input[name="attached_bath"]').prop('checked', false);
        $('.checkbox-group input[type="checkbox"], input[name="parking[]"], input[name="pets[]"], input[name="utilities[]"]').prop('checked', false);
        $('#checkbox1').prop('checked', false);
        $("#max_lot_size option").removeAttr("disabled");
        let selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
        $("#submitFilter input[type='hidden']").each(function () {
            if ($(this).attr("name") !== "category" && $(this).attr("name") !== "user_type[]" && !$(this).hasClass('keep-values')) {
                $(this).remove();
        }});

        if (selectedCategory === 'residential_rental' || selectedCategory === 'residential_sale') {
                let queryParams = getQueryParams();
                if (queryParams.sale_type) {
                let saleTypes = Array.isArray(queryParams.sale_type) ? queryParams.sale_type : [queryParams.sale_type];
                $('input[name="sale_type[]"]').each(function () {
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

    $('input[name="sale_type[]"]').on('change', function () {
        let checkedValues = $('input[name="sale_type[]"]:checked').map(function () {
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
        $('.sale-or-rent-dropdown').each(function () {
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
            .each(function () {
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
        allCheckbox.addEventListener('change', function () {
            let checkboxGroup = this.closest('.checkbox-group');
            let checkboxes = checkboxGroup.querySelectorAll('input[type="checkbox"]:not(#all)');

            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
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