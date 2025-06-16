@extends('layout-new.main')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cropme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/profile-complete.css?version=1.0.1') }}">
@endsection

@section('main')
    <div class="container text-center padding-top" id="mainContainer">
        <h1 class="mt-6 pt-5 fw-900">Complete your profile</h1>
        {{-- <p class="fs-4">
        It appears this is your first time logging in. Let’s get you set up! <br>
        Please select your main area of interest today from the choices below.
    </p> --}}
        <div class="container">
            <form method="POST" enctype="multipart/form-data" id="completeProfileForm">
                @csrf
                <!-- Main Box -->
                <div class="custom-box">
                    @include('profile.include.profile-input', ['user_type' => 'agent'])

                    <!-- Tab 2: videos about me -->
                    <div class="tab row" id="aboutVideosID">
                        <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Step 2 of 4 </button>
                        <p class="center-line">Add up to 3 videos where you can <br> give helpful tips to customers
                            <span>We allow you to put up to three videos which you believe will help buyers know what to look for when either buying or selling a home. These videos will help brand you by letting people know your areas of expertise and why they need to call you! You can upload Youtube, Facebook, tiktok, Instagram or Vimeo videos</span>
                        </p>
                        <div class="company-container">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video2_title-input-id" class="form-label">Video 1: Title</label>
                                    <input type="text" class="form-control limit-20" id="video2_title-input-id" name="video2_title" placeholder="Enter title your video" maxlength="20">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video2-input-id" class="form-label">URL</label>
                                    <input type="text" class="form-control url-input" id="video2-input-id" name="video2" placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video3_title-input-id" class="form-label">Video 2: Title</label>
                                    <input type="text" class="form-control limit-20" id="video3_title-input-id" name="video3_title" placeholder="Enter title your video" maxlength="20">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video3-input-id" class="form-label">URL</label>
                                    <input type="text" class="form-control url-input" id="video3-input-id" name="video3" placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video4_title-input-id" class="form-label">Video 3: Title</label>
                                    <input type="text" class="form-control limit-20" id="video4_title-input-id" name="video4_title" placeholder="Enter title your video" maxlength="20">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video4-input-id" class="form-label">URL</label>
                                    <input type="text" class="form-control url-input" id="video4-input-id" name="video4" placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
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
                        <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Step 3 of 4 </button>
                        <p class="center-line">Add details about the properties <br> you’ve sold
                            <span>Enter up to 9 Properties which you have sold to show potential clients the types of properties <br> you have closed on in the past</span>
                        </p>
                        <div class="property-container">
                            <div class="addProperty" data-property-index="1">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div class="header-row">
                                            <h4 class="left-text">Property 1</h4>
                                            <div class="right-text remove-property-btn d-none">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        <label for="address-input-1" class="form-label">Address</label>
                                        <input type="text" class="form-control autocomplete" id="address-input-1" name="property[0][address]" placeholder="Please enter the street number, street, town, state, and zip code.">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="selling-input-1" class="form-label">Selling Price</label>
                                        <input type="text" data-type="number" class="form-control limit-9-digits" id="selling-input-1" name="property[0][selling_price]" placeholder="Your selling price in dollars" maxlength="13">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    {{-- <div class="form-group"> --}}
                                        <div>
                                            <label class="d-block">Who did you represent?</label>
                                        </div>
                                        <div class="form-group mt-4 mb-0 d-flex">
                                            <div class="radio-inline custom-radio">
                                                <label><input type="radio" name="property[0][representation]" value="buyer">Buyer</label>
                                            </div>
                                            <div class="radio-inline custom-radio">
                                                <label><input type="radio" name="property[0][representation]" value="seller">Seller</label>
                                            </div>
                                            <div class="radio-inline custom-radio">
                                                <label><input type="radio" name="property[0][representation]" value="Buyer & Seller">Both</label>
                                            </div>
                                        </div>
                                    {{-- </div> --}}
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div class="col-sm-12 file-input-container">
                                            <button class="choose-image-btn">Choose an image</button>
                                            <input type="file" class="hidden-file-input" name="property[0][image]">
                                            <span class="file-name">No file chosen</span>
                                            <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <div class="img-container" id="previewImg0"></div>
                                    <hr>
                                </div>
                            </div>
                            <div id="appendPropertyHere"></div>
                            <div class="col-sm-12">
                                <div class="form-group add-more">
                                    <div class="header-row">
                                        <button style="color: #DB4D44; font-size: 20px; font-weight: 500;" class="left-text" id="addMoreProperty">+ Add another property</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 4: Your Areas of Expertise -->
                    <div class="tab row">
                        <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Step 4 of 4 </button>
                        <p class="center-line">Your Areas of Expertise</p>
                        <div class="property-container">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Years Experience</label>
                                    <input type="text" class="form-control limit-0-99" name="years_bus" placeholder="Enter Year" maxlength="2" inputmode="numeric">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">License Number</label>
                                    <input type="text" class="form-control limit-license" name="license_number" placeholder="Enter License Number" maxlength="20">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Education <span>(Enter up to 3 degrees or certificates which you hold)</span></label>
                                    <div id="education-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control border-radius-100 limit-50" name="education" placeholder="Enter Value" maxlength="50">
                                            <button type="button" onclick="addField('education-container', 'education', 3)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Specialties <span>(Enter up to 3 Areas of real estate which you specialize in. These are text boxes)</span></label>
                                    <div id="specialties-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control border-radius-100 limit-50" name="asp" placeholder="Enter Value" maxlength="15">
                                            <button type="button" onclick="addField('specialties-container', 'asp', 3)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Areas <span>(Enter up to 6 Towns where you mainly focus your business. This is a text box)</span></label>
                                    <div id="areas-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control border-radius-100" name="tsa" placeholder="Enter Value" maxlength="15">
                                            <button type="button" onclick="addField('areas-container', 'tsa', 6)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button class="form-control next-btn" id="submit-btn">Complete Setup <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="property-container">
                        <div class="col-sm-12">
                            <div class="form-group add-later-btn text-center">
                                <a href="{{ route('new-dashboard') }}" class="later-btn">I'll do this later</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/js/cropme.min.js') }}"></script>
    <script src="{{ asset('assets/js/profile-setup.js?version=1.0.1') }}"></script>
    <script src="{{ asset('assets/js/profile-complete.js?version=1.0.1') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>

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
            });
        }
        // Update the file name when a file is selected
        $(document).on('change', '.hidden-file-input', function(e) {
            if(this.files[0]) {
                const file = this.files[0];
                const fileType = file.type;

                // Check if the file is an image
                if (!fileType.startsWith("image/")) {
                    toastr.error("Please upload a valid image file.");
                    $(this).val(""); // Clear the input
                    return;
                }

                // If it's an image, display the file name and show the remove icon
                const fileName = file.name;
                $(this).siblings(".file-name").text(fileName);
                $(this).siblings(".remove-file-icon").show();
            }
        });

        $(document).on('click', '.remove-file-icon', function(e) {
            const fileInput = $(this).siblings(".hidden-file-input");
            const fileNameElement = $(this).siblings(".file-name");
            fileInput.val(""); // Clear the file input
            fileNameElement.text("No file chosen");
            $(this).hide(); // Hide the remove icon
        });
    </script>
@endsection
