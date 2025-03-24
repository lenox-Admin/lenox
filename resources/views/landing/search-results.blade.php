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
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initAutocomplete"></script>
<script src="{{ asset('assets/js/gmap-autofill-address.js') }}"></script>

<script>
    // Load ads data
    const icon1 = "{{ asset('assets/img/house-icon.png') }}";
    const markers = [];
    const imageUrl = "{{ url('public/uploads/images') }}";
    // var ads = {};
</script>
<script src="{{ asset('assets/js/search-listing.js?version=1.0.0') }}"></script>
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
    });


    $('.sale-or-rent-dropdown .radio-group input[type="radio"]').on('change', async function () {
        let selectedValue = $(this).val();
        $('#category').val(selectedValue); // Update category input
        resetValue();
        updateDropdownTitle();
        await showHideFiltersOnCategory();
        applyAndSubmitFilter(); // Apply and submit the filter
    });

    function resetValue() {
        document.getElementById('min_price').value = null;
        document.getElementById('max_price').value = null;
        document.querySelectorAll('input[name="beds"]').forEach(radio => {
            radio.checked = false; // Uncheck all radios
        });
        document.querySelectorAll('.checkbox-group input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });
        document.getElementById('keyword').value = null;
        document.getElementById("checkbox1").checked = false;
        document.getElementById('min_sqft').value = null;
        document.getElementById('max_sqft').value = null;
        document.getElementById("min_lot_size").value = "";
        document.getElementById("max_lot_size").value = "";
        document.getElementById('min_year_built').value = null;
        document.getElementById('max_year_built').value = null;
        document.querySelectorAll('input[name="parking[]"]').forEach(checkbox => {
            checkbox.checked = false;
        });
        document.querySelectorAll('input[name="pets"]').forEach(checkbox => {
            checkbox.checked = false;
        });
        document.querySelectorAll('input[name="utilities"]').forEach(checkbox => {
            checkbox.checked = false;
        });
    }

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

        if (selectedCategory == 'commercial_rental' || selectedCategory == 'commercial_sale') {
            // Hide all property type containers and remove their inputs from the target form
            hideAndRemoveValue($('.beds-filter-container'));
        } else {
            // Hide and remove inputs for price and beds when "land_sale" is selected
            if (selectedCategory === 'land_sale') {
                hideAndRemoveValue($('.beds-filter-container, #moreFiltersContainer'))
            } else {
                $('.beds-filter-container, #moreFiltersContainer').removeClass('hide');
            }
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
            $('.residentialSaleMoreFilters').removeClass('hide');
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
                    $(this).prop('checked', false);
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
        e.preventDefault(); // Prevent the default link click action

        // Get the category value from the hidden input
        var categoryValue = document.getElementById('category').value;
        resetValue();
        // Redirect to the URL with the category as a GET parameter
        // var url = "{{ route('search.results') }}?category=" + encodeURIComponent(categoryValue);
        // window.location.href = url; // Redirect to the new URL
    });

    document.getElementById('reset-price').addEventListener('click', function(e) {
        document.getElementById('min_price').value = null;
        document.getElementById('max_price').value = null;
    });

</script>
@endsection