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
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&loading=async"></script>
<script>
    // Load ads data
    const icon1 = "{{ asset('assets/img/house-icon.png') }}";
    const markers = [];
    const imageUrl = "{{ url('public/uploads/images') }}";
    // var ads = {};
</script>
<script src="{{ asset('assets/js/search-listing.js') }}"></script>
<script>
    $(document).on('click', ".save_as_favorite", function(){
        var selector = $(this);
        var slug = selector.data('slug');
 
        $.ajax({
            type : 'POST',
            url : '{{ route('save_ad_as_favorite') }}',
            data : { slug : slug, action: 'add',  _token : '{{ csrf_token() }}' },
            success : function (data) {
                if (data.status == 1){
                    selector.html(data.msg);
                }else {
                    if (data.redirect_url){
                        location.href= data.redirect_url;
                    }
                }
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        updateDropdownTitle();
        updatePropertyTypeDropdown();
    });

    document.querySelectorAll('.sale-or-rent-dropdown .radio-group input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function () {
            updateDropdownTitle();
            updatePropertyTypeDropdown();
        });
    });

    // Function to update dropdown title
    function updateDropdownTitle() {
        document.querySelectorAll('.sale-or-rent-dropdown').forEach(dropdown => {
            let selectedRadio = dropdown.querySelector('.radio-group input[type="radio"]:checked');
            let dropdownToggle = dropdown.querySelector('.custom-dropdown-toggle');
            let dropdownTitle = dropdown.querySelector('.dropdown-title');

            if (selectedRadio) {
                if (selectedRadio.value.includes("sale")) {
                    dropdownToggle.innerHTML = 'For Sale<span class="custom-caret"></span>';
                    dropdownTitle.textContent = 'For Sale';
                } else if (selectedRadio.value.includes("rent")) {
                    dropdownToggle.innerHTML = 'For Rent<span class="custom-caret"></span>';
                    dropdownTitle.textContent = 'For Rent';
                }
            }
        });
    }

    // Function to show/hide property types
    function updatePropertyTypeDropdown() {
        let selectedCategory = document.querySelector('.sale-or-rent-dropdown .radio-group input[type="radio"]:checked')?.value;
        
        let commercialGroup = document.querySelector('.property-type .commercial-options');
        let residentialGroup = document.querySelector('.property-type .residential-options');

        if (!commercialGroup || !residentialGroup) return; // Prevent errors if elements don't exist

        if (selectedCategory === 'commercial_sale' || selectedCategory === 'commercial_rental') {
            commercialGroup.style.display = 'block';
            residentialGroup.style.display = 'none';
        } else {
            commercialGroup.style.display = 'none';
            residentialGroup.style.display = 'block';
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