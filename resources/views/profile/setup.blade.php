@extends('layout.main')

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
    </style>
@endsection

@section('main')

<div class="container text-center" id="mainContainer">
    <h1 class="mt-6 fw-900">Tell us a little about yourself</h1>
    <p class="fs-4">
        It appears this is your first time logging in. Let’s get you set up! <br>
        Please select your main area of interest today from the choices below.
    </p>
    <div class="container">
        <form action="" method="POST">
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

                <!-- Tab 3: My Company - Agent -->
                <div class="row" id="realtorFormTab">
                    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
                    <p class="center-line">My Company</p>
                    <div class="company-container">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="company-name-id" class="form-label">Company Name *</label>
                                <input type="text" class="form-control" id="company-name-id" name="company" placeholder="ex: Lenox Property" required>
                                <div class="invalid-feedback">Please enter a valid company name.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="autocomplete" class="form-label">Find Your Address</label>
                                <input id="autocomplete-realtor" class="form-control autocomplete" type="text" placeholder="Start typing an address (e.g., 1600 Amphitheatre Parkway)">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-number-id" class="form-label">Street Number *</label>
                                <input type="text" class="form-control" id="street-number-id" name="street_num" autocomplete="address-line1" placeholder="ex: 94" required>
                                <div class="invalid-feedback">Please enter a valid street number.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-name-id" class="form-label">Street Name *</label>
                                <input type="text" class="form-control" id="street-name-id" name="street_name" placeholder="ex: Washington St" required>
                                <div class="invalid-feedback">Please enter a valid street name.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-type-id" class="form-label">Street Type *</label>
                                <input type="text" id="street-type-id" class="form-control" name="street_type" placeholder="ex: Avenue" required>
                                <div class="invalid-feedback">Please select a street type.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="unit-num-id" class="form-label">Unit No</label>
                                <input type="text" class="form-control" id="unit-num-id" name="unit_no" placeholder="Enter Unit Number">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="zip-id" class="form-label">Zip *</label>
                                <input type="number" class="form-control" id="zip-id" name="zip" placeholder="ex: 10001" required>
                                <div class="invalid-feedback">Please enter a valid zip code.</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-6">
                                <label for="city-select-id" class="form-label">City *</label>
                                <select class="form-control" id="city-select-id" name="city" required>
                                    <option value="" disabled selected>Select a City</option>
                                    @foreach (\App\Constants::CITIES as $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a city.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="state-select-id" class="form-label">State *</label>
                                <select class="form-control" id="state-select-id" name="state" required>
                                    <option value="" disabled selected>Select a State</option>
                                    <option value="Rhode Island">Rhode Island</option>
                                </select>
                                <div class="invalid-feedback">Please select a state.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="office-phone-id" class="form-label">Office Phone *</label>
                                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" class="form-control input-phone" id="office-phone-id" name="office" placeholder="ex: (555) 555-1234" required>
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="website-id" class="form-label">Website *</label>
                                <input type="text" class="form-control url-input" id="website-id" name="website" placeholder="Enter your website URL" required>
                                <div class="invalid-feedback">Please enter a valid website URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: My Company - Landlord-->
                <div class="row" id="landlordFormTab">
                    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
                    <p class="center-line">My Address
                        <span>This is your residential address and not the address of the property you want to sell/lease</span>
                    </p>
                    <div class="company-container">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="autocomplete" class="form-label">Find Your Address</label>
                                <input id="autocomplete-landlord" class="form-control autocomplete" type="text" placeholder="Start typing an address (e.g., 1600 Amphitheatre Parkway)">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-number-id-1" class="form-label">Street Number</label>
                                <input type="text" class="form-control" id="street-number-id-1" name="street_num" autocomplete="address-line1" placeholder="ex: 94">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-name-id-1" class="form-label">Street Name</label>
                                <input type="text" class="form-control" id="street-name-id-1" name="street_name" placeholder="ex: Washington St">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-type-id-1" class="form-label">Street Type</label>
                                <input type="text" id="street-type-id-1" class="form-control" name="street_type" placeholder="ex: Avenue">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="unit-num-id-1" class="form-label">Unit No</label>
                                <input type="text" class="form-control" id="unit-num-id-1" name="unit_no" placeholder="Enter Unit Number">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="zip-id-1" class="form-label">Zip</label>
                                <input type="number" class="form-control" id="zip-id-1" name="zip" placeholder="ex: 10001">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="city-select-id-1" class="form-label">City</label>
                                <select class="form-control" id="city-select-id-1" name="city">
                                    <option value="" disabled selected>Select a City</option>
                                    @foreach (\App\Constants::CITIES as $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="state-select-id-1" class="form-label">State</label>
                                <select class="form-control" id="state-select-id-1" name="state">
                                    <option value="" disabled selected>Select a State</option>
                                    <option value="Rhode Island">Rhode Island</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="office-phone-id-1" class="form-label">Secondary No.</label>
                                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" class="form-control input-phone" id="office-phone-id-1" name="office" placeholder="ex: (555) 555-1234">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="website-id-1" class="form-label">Website</label>
                                <input type="text" class="form-control url-input" id="website-id-1" name="website" placeholder="Enter your website URL">
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: My Company - Business Owner-->
                <div class="row" id="businessOwnerFormTab">
                    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
                    <p class="center-line">My Business
                        <span>This is your business address and not the address of the property you want to sell/lease</span>
                    </p>
                    <div class="company-container">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="select-professional" class="form-label">What type of professional are you *</label>
                                <select class="form-control" id="select-professional" name="category" required>
                                    <option value="" disabled selected>Select a category</option>
                                    @foreach (\App\Constants::PROF_CATEGORY as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please enter a valid category.</div>
                            </div>
                        </div>

                        <div class="col-sm-12" id="subcat_wrap" style="display:none">
                            <div class="form-group">
                                <label for="subcat" class="form-label">Subcategory *</label>
                                <select class="form-control" id="subcat" name="subcat" required>
                                    <option value="">Subcategory Type</option>
                                    <option value="alarms">Alarm Companies</option>
                                    <option value="appliances">Appliances & Repair</option>
                                    <option value="carpets">Carpet Install/Cleaning</option>
                                    <option value="driveways">Driveway Paving/Sealing</option>
                                    <option value="eletricians">Electrical Contractors</option>
                                    <option value="fences">Fencing Contractors</option>
                                    <option value="garages">Garage Doors</option>
                                    <option value="gutters">Gutter Install/Cleaning</option>
                                    <option value="handymen">Handymen</option>
                                    <option value="theaters">Home Theater</option>
                                    <option value="hvac">HVAC Specialists</option>
                                    <option value="landscapers">Landscaping/Tree Service</option>
                                    <option value="painters">Painting Companies</option>
                                    <option value="pests">Pest Control</option>
                                    <option value="pools">Pool Companies</option>
                                    <option value="plumbers">Plumbing Companies</option>
                                    <option value="roofers">Roofing Companies</option>
                                    <option value="septic">Septic Services</option>
                                    <option value="siding">Siding Companies</option>
                                    <option value="tiles">Tile Contractors</option>
                                    <option value="windows">Window Contractors</option>
                                </select>
                                <div class="invalid-feedback">Please enter a valid sub category.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="company-name-id-2" class="form-label">Company Name *</label>
                                <input type="text" class="form-control" id="company-name-id-2" name="company" placeholder="ex: Lenox Property" required>
                                <div class="invalid-feedback">Please enter a valid company name.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="autocomplete" class="form-label">Find Your Address</label>
                                <input id="autocomplete-business" class="form-control autocomplete" type="text" placeholder="Start typing an address (e.g., 1600 Amphitheatre Parkway)">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-number-id-2" class="form-label">Street Number *</label>
                                <input type="text" class="form-control" id="street-number-id-2" name="street_num" autocomplete="address-line1" placeholder="ex: 94" required>
                                <div class="invalid-feedback">Please enter a valid street number.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-name-id-2" class="form-label">Street Name *</label>
                                <input type="text" class="form-control" id="street-name-id-2" name="street_name" placeholder="ex: Washington St" required>
                                <div class="invalid-feedback">Please enter a valid street name.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="street-type-id-2" class="form-label">Street Type *</label>
                                <input type="text" id="street-type-id-2" class="form-control" name="street_type" placeholder="ex: Avenue" required>
                                <div class="invalid-feedback">Please select a street type.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="unit-num-id-2" class="form-label">Unit No</label>
                                <input type="text" class="form-control" id="unit-num-id-2" name="unit_no" placeholder="Enter Unit Number">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="zip-id-2" class="form-label">Zip *</label>
                                <input type="number" class="form-control" id="zip-id-2" name="zip" placeholder="ex: 10001" required>
                                <div class="invalid-feedback">Please enter a valid zip code.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="city-select-id-2" class="form-label">City *</label>
                                <select class="form-control" id="city-select-id-2" name="city" required>
                                    <option value="" disabled selected>Select a City</option>
                                    @foreach (\App\City::getAllCities() as $item)
                                    <option value="{{ $item->city_name }}">{{ $item->city_name }}</option>
                                @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a city.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="state-select-id-2" class="form-label">State *</label>
                                <select class="form-control" id="state-select-id-2" name="state" required>
                                    <option value="" disabled selected>Select a State</option>
                                    <option value="Rhode Island">Rhode Island</option>
                                </select>
                                <div class="invalid-feedback">Please select a state.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="office-phone-id-2" class="form-label">Office Phone *</label>
                                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" class="form-control input-phone" id="office-phone-id-2" name="office" placeholder="ex: (555) 555-1234" required>
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="website-id-2" class="form-label">Website</label>
                                <input type="text" class="form-control url-input" id="website-id-2" name="website" placeholder="Enter your website URL">
                                <div class="invalid-feedback">Please enter a valid website URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                                <div class="form-group">
                                <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: About Me -->
                <div class="tab row">
                    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
                    <p class="center-line">About Me
                        <span>Enter your social media accounts to share your listings with one click to help get the word out.</span>
                    </p>
                    <div class="company-container">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="title-input-id" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title-input-id" name="title" placeholder="Enter your title ex. Owner, Property Manager, Friend of the owner">
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="description-textarea" class="form-label">Description</label>
                                <textarea name="description" class="form-control" id="description-textarea" name="description" cols="30" rows="10"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="fb-input-id" class="form-label">Facebook</label>
                                <input type="text" class="form-control url-input" name="facebook" id="fb-input-id" placeholder="Enter Facebook URL">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="insta-input-id" class="form-label">Instagram</label>
                                <input type="text" class="form-control url-input" name="instagram" id="insta-input-id" placeholder="Enter Instagram URL">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="twitter-input-id" class="form-label">Twitter</label>
                                <input type="text" class="form-control url-input" name="twitter" id="twitter-input-id" placeholder="Enter Twitter URL">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pintrest-input-id" class="form-label">Pinterest</label>
                                <input type="text" class="form-control url-input" name="pintrest" id="pintrest-input-id" placeholder="Enter Pinteerest URL">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="linkedin-input-id" class="form-label">Linkedin</label>
                                <input type="text" class="form-control url-input" name="linkedin" id="linkedin-input-id" placeholder="Enter Linkedin URL">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="tiktok-input-id" class="form-label">TikTok</label>
                                <input type="text" class="form-control url-input" name="tiktok" id="tiktok-input-id" placeholder="Enter TikTok URL">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <button class="form-control next-btn" id="submit-btn">Submit <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


@endsection

@section('page-js')
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/js/profile-setup.js?version=1.0.1') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAgXZt6_tFRNYQg505VTZFiDuUEIa3j954&libraries=places"></script>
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
    $('#submit-btn').on('click', function (e) {
        e.preventDefault(); // Prevent the default form submission behavior
        // Update CKEditor instances
        if(validateCurrentTab($(this))) {
            $('.input-phone').each(function () {
                $(this).val($(this).val().replace(/-/g, ''));
            });

            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
            var form_data = $(this).closest('form').serialize();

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
    });
   
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        initAutocomplete();

        // Prevent form submission when pressing Enter in autocomplete fields
        document.querySelectorAll(".autocomplete").forEach((input) => {
            input.addEventListener("keydown", function (event) {
                if (event.key === "Enter") {
                    event.preventDefault(); // Prevent form submission
                }
            });
        });
    });
    function initAutocomplete() {
        document.querySelectorAll('input.autocomplete').forEach((input) => {
            let autocomplete = new google.maps.places.Autocomplete(input, { types: ['geocode'] });

            autocomplete.setFields(['address_component']);

            autocomplete.addListener('place_changed', function () {
                const place = autocomplete.getPlace();
                if (place.address_components) {
                    updateAddressFields(place.address_components, input);
                }
            });
        });
    }

    // Update address fields based on the correct input field
    function updateAddressFields(addressComponents, inputElement) {
        // Determine which tab's fields to update based on the closest parent container
        let container = inputElement.closest('.company-container');

        if (!container) return;

        let streetNumberField = container.querySelector('input[name="street_num"]');
        let streetNameField = container.querySelector('input[name="street_name"]');
        let streetTypeField = container.querySelector('input[name="street_type"]');
        let unitNumberField = container.querySelector('input[name="unit_no"]');
        let zipField = container.querySelector('input[name="zip"]');
        let cityField = container.querySelector('select[name="city"]');
        let stateField = container.querySelector('select[name="state"]');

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

    // Ensure Google Places API initializes when the document is loaded
    document.addEventListener("DOMContentLoaded", function () {
        initAutocomplete();
    });
</script>
@endsection
