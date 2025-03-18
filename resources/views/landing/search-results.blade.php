@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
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
{{-- <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&loading=async"></script> --}}
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initAutocomplete"></script>

<script>
    // Load ads data
    const icon1 = "{{ asset('assets/img/house-icon.png') }}";
    const markers = [];
    const imageUrl = "{{ url('public/uploads/images') }}";
    // var ads = {};
</script>
<script src="{{ asset('assets/js/search-listing.js') }}"></script>
<script src="{{ asset('assets/js/gmap-autofill-address.js') }}"></script>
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
        updatePropertyTypeDropdown();
    });


    $('.sale-or-rent-dropdown .radio-group input[type="radio"]').on('change', function () {
        let selectedValue = $(this).val();
        $('#category').val(selectedValue); // Update category input
        updateDropdownTitle();
        updatePropertyTypeDropdown();
        applyAndSubmitFilter(); // Apply and submit the filter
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

    function updatePropertyTypeDropdown() {
        let selectedCategory = $('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked').val();
        let $commercialGroup = $('.property-type .commercial-options');
        let $residentialGroup = $('.property-type .residential-options');

        if (!$commercialGroup.length || !$residentialGroup.length) return;

        if (selectedCategory === 'commercial_sale' || selectedCategory === 'commercial_rental') {
            $commercialGroup.show();
            $residentialGroup.hide();
        } else {
            $commercialGroup.hide();
            $residentialGroup.show();
        }
    }


    document.querySelectorAll('.checkbox-group input[type="checkbox"][id="all"]').forEach(allCheckbox => {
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
</script>
@endsection