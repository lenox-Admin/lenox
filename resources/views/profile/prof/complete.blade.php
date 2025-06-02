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
                    @include('profile.include.profile-input', ['user_type' => 'prof'])

                    <!-- Tab 2: videos about me -->
                    <div class="tab row" id="aboutVideosID">
                        <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Step 2 of 3 </button>
                        <p class="center-line">Your work & helpfult tips
                            <span>Enter up to 20 pictures of either your work or <br>
                                your company which will give people an understanding of your work or culture</span>
                        </p>
                        <div class="company-container">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="input-20-video">Upload up to 20 photos which show your work</label>
                                    <div class="file-input-container">
                                        <button class="choose-image-btn">Choose Files</button>
                                        <input type="file" class="hidden-file-input fileInput form-control" name="upto20photos[]" multiple>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="img-container"></div>
                            </div>
                            <div class="col-md-12">
                                <p class="center-line">
                                    <span>Put up to three videos which you believe will help consumers know what to look for
                                        when thinking about your industry. These educational videos will help brand you by
                                        letting people know your areas of expertise and why they need to call you! You can
                                        upload Youtube, Facebook, tiktok, Instagram or Vimeo videos</span>
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video2_title-input-id" class="form-label">Video 1: Title</label>
                                    <input type="text" class="form-control limit-20" id="video2_title-input-id"
                                        name="video2_title" placeholder="Enter title your video">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video2-input-id" class="form-label">URL</label>
                                    <input type="text" class="form-control url-input" id="video2-input-id" name="video2"
                                        placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video3_title-input-id" class="form-label">Video 2: Title</label>
                                    <input type="text" class="form-control limit-20" id="video3_title-input-id"
                                        name="video3_title" placeholder="Enter title your video">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video3-input-id" class="form-label">URL</label>
                                    <input type="text" class="form-control url-input" id="video3-input-id" name="video3"
                                        placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video4_title-input-id" class="form-label">Video 3: Title</label>
                                    <input type="text" class="form-control limit-20" id="video4_title-input-id"
                                        name="video4_title" placeholder="Enter title your video">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="video4-input-id" class="form-label">URL</label>
                                    <input type="text" class="form-control url-input" id="video4-input-id" name="video4"
                                        placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right"
                                            aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: About Me -->
                    <div class="tab row">
                        <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Step 3 of 3 </button>
                        <p class="center-line">Business Information
                            <span>Additional info about this section can be added here</span>
                        </p>
                        <div class="company-container">
                            <div class="col-sm-10">
                                <div class="form-group">
                                    <label for="video2-input-id" class="form-label mb-3">Select all the payment types you
                                        accept</label>
                                    <div class="row">
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="visa">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/visa.svg') }}" alt=""
                                                    style="width: 80%">
                                            </label>
                                        </div>
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="mastercard">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/mastercard.svg') }}" alt="">
                                            </label>
                                        </div>
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="zelle">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/zelle.svg') }}" alt="">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="paypal">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/paypal.svg') }}" alt="">
                                            </label>
                                        </div>
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="venmo">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/venmo.svg') }}" alt="">
                                            </label>
                                        </div>
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="cashapp">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/cashapp.svg') }}" alt="">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="cash">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/cash.svg') }}" alt="">
                                            </label>
                                        </div>
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="checks">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/cheque.svg') }}" alt="">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Years in business</label>
                                    <input type="number" class="form-control limit-0-99" name="years_bus"
                                        placeholder="Enter Year" min="0" max="99" step="1" inputmode="numeric" >
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Specialties <span>(Enter up to 3 Areas of your business which
                                            you specialize in)</span></label>
                                    <div id="specialties-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control border-radius-100 limit-50" name="asp"
                                                placeholder="Enter Value">
                                            <button type="button"
                                                onclick="addField('specialties-container', 'asp', 3)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Areas served <span>(Enter up to 6 towns you primarily
                                            serve)</span></label>
                                    <div id="areas-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control border-radius-100 limit-100" name="tsa"
                                                placeholder="Enter Value">
                                            <button type="button"
                                                onclick="addField('areas-container', 'tsa', 6)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="day-selector">
                                        <label style="flex:1">Days</label>
                                        <div class="day-option monday" data-day="Monday">M</div>
                                        <div class="day-option" data-day="Tuesday">T</div>
                                        <div class="day-option" data-day="Wednesday">W</div>
                                        <div class="day-option" data-day="Thursday">T</div>
                                        <div class="day-option" data-day="Friday">F</div>
                                        <div class="day-option" data-day="Saturday">S</div>
                                        <div class="day-option" data-day="Sunday">S</div>
                                    </div>

                                    <div class="hours-selector">
                                        <div class="day-hours hide" data-day="Monday">
                                            <label>Monday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[mh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[mh][to]">
                                        </div>

                                        <div class="day-hours hide" data-day="Tuesday">
                                            <label>Tuesday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[th][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[th][to]">
                                        </div>
                                        <div class="day-hours hide" data-day="Wednesday">
                                            <label>Wednesday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[wh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[wh][to]">
                                        </div>
                                        <div class="day-hours hide" data-day="Thursday">
                                            <label>Thursday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[rh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[rh][to]">
                                        </div>
                                        <div class="day-hours hide" data-day="Friday">
                                            <label>Friday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[fh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[fh][to]">
                                        </div>
                                        <div class="day-hours hide" data-day="Saturday">
                                            <label>Saturday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[sh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[sh][to]">
                                        </div>
                                        <div class="day-hours hide" data-day="Sunday">
                                            <label>Sunday</label>
                                            <input type="time" class="from-hour" value="09:00"
                                                name="working_hours[uh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" value="18:00"
                                                name="working_hours[uh][to]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button class="form-control next-btn" id="submit-btn">Complete Setup <i
                                            class="fa fa-chevron-right" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group add-later-btn text-center">
                            <a href="{{ route('new-dashboard') }}" class="later-btn">I'll do this later</a>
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
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <script>
        $(document).ready(function() {

            // On load page first we disable all time inputs
            $('.day-hours').addClass('hide');
            $('.from-hour, .to-hour').prop('disabled', true);

            $('.card-checkbox input[type="checkbox"]').on('change', function() {
                // Find the closest .card-checkbox and toggle the 'selected' class
                $(this).closest('.card-checkbox').toggleClass('selected', this.checked);
            });

            // To show time selection on selecting day
            $('.day-option').on('click', function() {
                $(this).toggleClass('selected');
                const day = $(this).data('day');
                const hoursSelector = $('.day-hours[data-day="' + day + '"]');
                const fromHourInput = hoursSelector.find('.from-hour');
                const toHourInput = hoursSelector.find('.to-hour');

                if ($(this).hasClass('selected')) {
                    hoursSelector.removeClass('hide');
                    // Enable the inputs when the day is selected
                    fromHourInput.prop('disabled', false);
                    toHourInput.prop('disabled', false);
                } else {
                    hoursSelector.addClass('hide');
                    // Disable the inputs when the day is not selected
                    fromHourInput.prop('disabled', true);
                    toHourInput.prop('disabled', true);
                }
            });

            // click monday by default
            $('.monday').click();

            const $fileInput = $('.fileInput'); // The file input element
            const $fileList = $(".img-container"); // The container where images are shown

            let imageSequence = 1;

            // Handle file input change
            $fileInput.on('change', function() {
                const files = $(this)[0].files;

                $.each(files, function(_, file) {
                    if (file.type.startsWith('image/')) {
                        // Avoid duplicates by checking if the file already exists in selectedFiles
                        const isDuplicate = selectedFiles.some(f => f.name === file.name && f
                            .size === file.size && f.lastModified === file.lastModified);

                        if (!isDuplicate) {
                            var count = _ + 1; // Starts from 1
                            selectedFiles.push(file);
                            const currentSequence = imageSequence; // Save current sequence for this file
                            imageSequence++; // Increment for next one


                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const imageElement = `
                        <div class="col-sm-4 position-relative mb-5 image-item" data-index="${selectedFiles.length - 1}">
                            <div class="image-wrap">
                                <button class="delete-icon">
                                    <i class="fa fa-trash" title="Remove"></i>
                                </button>
                                <img src="${e.target.result}" class="img-fluid" alt="Uploaded Image">
                            </div>
                            <br/>
                            <input type="text" class="form-control" name="title_${currentSequence}" placeholder="Enter title">
                        </div>
                        `;
                                $fileList.append(imageElement);
                            };
                            reader.readAsDataURL(file);
                        } else {
                            toastr.error(`${file.name} is already added.`);
                        }
                    } else {
                        toastr.error(`${file.name} is not a valid image file.`);
                    }
                });

                // Enable sorting of the images
                $fileList.sortable({
                    placeholder: "sortable-placeholder",
                    cursor: "move",
                    update: function() {
                        updateFileInputOrder(); // Update the file input based on new order
                    }
                });
            });

            // On delete button click, remove the image
            $fileList.on('click', '.delete-icon', function() {
                const $imageItem = $(this).closest('.image-item');
                const indexToRemove = $imageItem.data('index');

                // Remove from selectedFiles array
                selectedFiles.splice(indexToRemove, 1);
                $imageItem.remove();

                // Update indices of remaining images
                $fileList.find('.image-item').each(function(index) {
                    $(this).data('index', index);
                });

                // Update file input after deletion
                updateFileInputOrder();
            });

            // Function to update selectedFiles array and sync with file input
            function updateFileInputOrder() {
                const newDataTransfer = new DataTransfer();
                selectedFiles.forEach(file => newDataTransfer.items.add(file));
                $fileInput[0].files = newDataTransfer.files;
            }

        });
    </script>
@endsection
