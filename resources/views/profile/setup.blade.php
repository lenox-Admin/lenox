@extends('layout-new.main')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
    <style>
        .select-landlord-owner-box {
            display: flex;
        }
        .select-landlord-owner-box .sub-box {
            align-items: center;
            justify-content: center;
        }
        label img {
            width: 150px;
        }
        .padding-top {
            padding-top: 50px;
        }

        @media (max-width: 992px) {
            .custom-box {
                padding: 25px 25px 25px 50px;
                width: 90%;
                margin-bottom: 5rem;
            }
        }

        @media (max-width: 992px) {
            label img {
                width: 115px;
            }
            form#completeProfileForm label img {
                width: 100%;
            }
        }
            
    </style>
@endsection

@section('main')

<div id="loading-overlay" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(255,255,255,0.8); z-index:9999; text-align:center; padding-top:20%;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div style="margin-top: 10px;">Please wait...</div>
</div>

<div class="container text-center padding-top" id="mainContainer">
    <h1 class="mt-6 pt-5 fw-900">Tell us a little about yourself</h1>
    <p class="fs-4">
        It appears this is your first time logging in. Let’s get you set up! <br>
        Please select your main area of interest today from the choices below.
    </p>
    <div class="container">
        <form action="" method="POST" id="submitForm">
            @csrf
            <!-- Main Box -->
            <div class="custom-box">
                <!-- Tab 1 -->
                <div class="tab row select-user-container">
                    <p class="center-line">I am looking to</p>
                    <div class="col-sm-4">
                        <label class="sub-box">
                            <input type="radio" name="user_type" value="saveuser" class="hidden-radio">
                            <img class="div-shadow" src="{{ asset('assets/img/profile-setup/buy_or_lease.png') }}" />
                            <h3>Buy or Lease</h3>
                            <p class="fw-300">a Property</p>
                        </label>
                    </div>
                    <div class="col-sm-4">
                        <label class="sub-box">
                            <input type="radio" name="user_type" value="seller_select" class="hidden-radio">
                            <img class="div-shadow" src="{{ asset('assets/img/profile-setup/woman_realtor.png') }}" />
                            <h3>Sell or Lease</h3>
                            <p class="fw-300">a Property</p>
                        </label>
                    </div>
                    <div class="col-sm-4">
                        <label class="sub-box">
                            <input type="radio" name="user_type" value="prof" class="hidden-radio">
                            <img class="div-shadow" src="{{ asset('assets/img/profile-setup/business_owner.png') }}" />
                            <h3>Advertise</h3>
                            <p class="fw-300">my business</p>
                        </label>
                    </div>
                </div>

                <!-- Tab 2 -->
                <div class="tab row select-user-container">
                    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
                    <p class="center-line">I am a</p>
                    <div class="select-landlord-owner-box">
                        <div class="col-sm-6 d-flex">
                            <label class="sub-box">
                                <input type="radio" name="user_type" value="landlord" class="hidden-radio">
                                <img class="div-shadow" src="{{ asset('assets/img/profile-setup/home_owner.png') }}" />
                                <h3 class="fw-500">
                                    Property Owner <br>
                                        or <br>
                                    Landlord
                                </h3>
                            </label>
                        </div>
                        <div class="col-sm-6 d-flex">
                            <label class="sub-box">
                                <input type="radio" name="user_type" value="agent" class="hidden-radio">
                                <img class="div-shadow mb-5" src="{{ asset('assets/img/profile-setup/woman_realtor.png') }}" />
                                <h3 class="fw-500">Real Estate Agent</h3>
                            </label>
                        </div>
                    </div>
                </div>

                @include('components.setup.agent-tab-details')

                @include('components.setup.landlord-tab-details')

                @include('components.setup.prof-tab-details')

                @include('components.setup.about-me')
            </div>
        </form>
    </div>
</div>


@endsection



@section('page-js')
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/js/profile-setup.js?version=1.0.1') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>

<script>
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace( 'description-textarea' );

    function formatPhoneNumber(input) {
        // Remove all non-numeric characters
        let value = input.value.replace(/\D/g, '');

        // Apply the phone number format (###-###-####)
        if (value.length <= 3) {
            input.value = value;
        } else if (value.length <= 6) {
            input.value = value.slice(0, 3) + '-' + value.slice(3);
        } else {
            input.value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
        }
    }
    // Add event listener to all elements with the input-phone class
    $(document).on('input', '.input-phone', function () {
        formatPhoneNumber(this);
    });

    function submitProfileForm($noValidate = false) {
        if(validateCurrentTab($('#submit-btn')) || $noValidate) {
            $('.input-phone').each(function () {
                $(this).val($(this).val().replace(/-/g, ''));
            });

            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }

            const userType = document.querySelector('input[name="user_type"]:checked')?.value;

            if (userType === 'agent' || userType === 'prof') {
                // CKEditor 200-character limit validation
                let $description = $('#description-textarea');
                let plainText = $description.val().replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ');

                // if (plainText.length > 200) {
                //     $description.addClass('is-invalid');
                //     $description.next('.invalid-feedback').text('Maximum 200 characters allowed.').show();
                //     $('html, body').animate({
                //         scrollTop: $description.offset().top - 500
                //     }, 500);
                //     return false;
                // } else {
                //     $description.removeClass('is-invalid');
                //     $description.next('.invalid-feedback').hide();
                // }
            }

            var form_data = $('#submitForm').serialize();

            $.ajax({
                url: '{{ route('profile.setup') }}',
                type: "POST",
                data: form_data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (data) {
                    if ($('input[name="user_type"]:checked').val() === "saveuser") {
                        window.location.href = "{{ route('new-dashboard') }}";
                    } else {
                        $('#mainContainer').html(data);
                        document.body.scrollTop = document.documentElement.scrollTop = 0;
                    }
                }
            });
        }
    }

    $('#submit-btn').on('click', function (e) {
        e.preventDefault();
        submitProfileForm();
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // === Optional: City → State autofill if user manually selects city ===
    

        document.querySelectorAll(".city-select").forEach(function (citySelect) {
            citySelect.addEventListener("change", function () {
                const selectedOption = citySelect.options[citySelect.selectedIndex];
                const stateNameFromOption = selectedOption.getAttribute("data-state");

                const stateSelect = this.closest(".row, .company-container, form, .tab-content")?.querySelector(".state-select");
                if (!stateSelect || !stateNameFromOption) return;

                Array.from(stateSelect.options).forEach((option) => {
                    option.selected = (option.value === stateNameFromOption);
                });
            });
        });


        initAutocomplete();

        // Prevent Enter key from submitting form when focused in autocomplete
        document.querySelectorAll(".autocomplete").forEach((input) => {
            input.addEventListener("keydown", function (event) {
                if (event.key === "Enter") {
                    event.preventDefault();
                }
            });
        });
    });

    function initAutocomplete() {
        document.querySelectorAll('input.autocomplete').forEach((input) => {
            let autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['geocode'],
                componentRestrictions: { country: 'us' }
            });

            autocomplete.setFields(['address_component']);

            autocomplete.addListener('place_changed', function () {
                const place = autocomplete.getPlace();
                if (place.address_components) {
                    updateAddressFields(place.address_components, input);
                }
            });
        });
    }

    function updateAddressFields(addressComponents, inputElement) {
        const container = inputElement.closest('.company-container') || inputElement.closest('.tab-content');
        if (!container) return;

        const streetNumberField = container.querySelector('input[name="street_num"]');
        const streetNameField = container.querySelector('input[name="street_name"]');
        const streetTypeField = container.querySelector('input[name="street_type"]');
        const unitNumberField = container.querySelector('input[name="unit_no"]');
        const zipField = container.querySelector('input[name="zip"]');
        const citySelect = container.querySelector('select.city-select');
        const stateSelect = container.querySelector('select.state-select');

        let fullRoute = "";
        let cityName = "";
        let stateName = "";

        // Clear previous values
        if (streetNumberField) streetNumberField.value = "";
        if (streetNameField) streetNameField.value = "";
        if (streetTypeField) streetTypeField.value = "";
        if (unitNumberField) unitNumberField.value = "";
        if (zipField) zipField.value = "";
        if (citySelect) citySelect.value = "";
        if (stateSelect) stateSelect.value = "";

        addressComponents.forEach(component => {
            const type = component.types[0];

            switch (type) {
                case 'street_number':
                    if (streetNumberField) streetNumberField.value = component.long_name;
                    break;
                case 'route':
                    fullRoute = component.long_name;
                    break;
                case 'sublocality_level_1':
                    if (unitNumberField) unitNumberField.value = component.long_name;
                    break;
                case 'locality':
                    cityName = component.long_name;
                    break;
                case 'administrative_area_level_1':
                    stateName = component.long_name;
                    break;
                case 'postal_code':
                    if (zipField) zipField.value = component.long_name;
                    break;
            }
        });

        // Set extracted city and state in dropdowns by matching both values
        if (citySelect && cityName && stateName) {
            const options = citySelect.querySelectorAll("option");
            for (const option of options) {
                const optCity = option.getAttribute("data-city");
                const optState = option.getAttribute("data-state");

                if (optCity === cityName && optState === stateName) {
                    option.selected = true;
                    break;
                }
            }
        }

        if (stateSelect && stateName) {
            for (const option of stateSelect.options) {
                if (option.value === stateName) {
                    option.selected = true;
                    break;
                }
            }
        }

        // Split street name and type
        if (fullRoute) {
            const parts = fullRoute.split(" ");
            const streetType = parts.length > 1 ? parts.pop() : "";
            const streetName = parts.join(" ");

            if (streetNameField) streetNameField.value = streetName;
            if (streetTypeField) streetTypeField.value = streetType;
        }
    }
</script>

<script>

let isAutoClick = false;

// Always bind this
$(document).ready(function () {
    $('input[name="user_type"]').on('click', function () {
        if (isAutoClick) return;

        const selectedValue = $(this).val();
        if (selectedValue === 'saveuser') {
            submitProfileForm(true);
            return;
        }
        // Avoid redirecting if already on final destination
        const currentPath = window.location.pathname;

        if (selectedValue === 'landlord' && !currentPath.includes('/owner-profile-setup')) {
            document.getElementById('loading-overlay').style.display = 'block';
            window.location.href = window.location.origin + '/owner-profile-setup';
        } else if (selectedValue === 'agent' && !currentPath.includes('/realestateagent-profile-setup')) {
            document.getElementById('loading-overlay').style.display = 'block';
            window.location.href = window.location.origin + '/realestateagent-profile-setup';
        } else if (selectedValue === 'prof' && !currentPath.includes('/business-profile-setup')) {
            document.getElementById('loading-overlay').style.display = 'block';
            window.location.href = window.location.origin + '/business-profile-setup';
        }
    });
});

// Trigger click based on param (auto setup)
window.onload = function () {
    const userTypeParam = new URLSearchParams(window.location.search).get('user_type');
    if (userTypeParam) {
        document.getElementById('loading-overlay').style.display = 'block';
        const radio = $('input[name="user_type"][value="' + userTypeParam + '"]');
        if (radio.length) {
            isAutoClick = true;
            if (userTypeParam === "landlord" || userTypeParam === "agent") {
                currentTab = 1;
            }
            radio.prop('checked', true).trigger('click');
            window.history.replaceState({}, '', '/dashboard/profile/setup');
            setTimeout(() => {
                document.getElementById('loading-overlay').style.display = 'none';
                isAutoClick = false;
            }, 500); // adjust delay as needed
        }
    }
};

</script>
@endsection
