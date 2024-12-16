@extends('layout.main')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cropme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/profile-complete.css') }}">
@endsection

@section('main')
    <div class="container text-center" id="mainContainer">
        <h1 class="mt-6 fw-900">Complete your profile</h1>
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
                        <p class="center-line">Your work
                            <span>Additional info about this section can be added here</span>
                        </p>
                        <div class="company-container">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label for="input-20-video">Upload up to 20 photos which show your work</label>
                                    <div class="col-sm-12 image-container">
                                        <button class="choose-image-btn">Choose Files</button>
                                        <input type="file" class="hidden-file-input fileInput form-control" name="photo6[]" multiple>
                                    </div>
                                    <ul class="fileList"></ul>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label for="video2-input-id" class="form-label">Video 1 URL</label>
                                    <input type="text" class="form-control url-input" id="video2-input-id" name="video2" placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label for="video3-input-id" class="form-label">Video 2 URL</label>
                                    <input type="text" class="form-control url-input" id="video3-input-id" name="video3" placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label for="video4-input-id" class="form-label">Video 3 URL</label>
                                    <input type="text" class="form-control url-input" id="video4-input-id" name="video4" placeholder="Enter your video">
                                    <div class="invalid-feedback">Please enter video URL.</div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12"> 
                                    <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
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
                            <div class="form-group">
                                <div class="col-sm-10">
                                    <label for="video2-input-id" class="form-label mb-3">Select all the payment types you accept</label>
                                    <div class="row">
                                        <div class="col-sm-4 mb-3">
                                            <label class="card-checkbox">
                                                <input type="checkbox" value="1" name="visa">
                                                <i class="fa fa-check"></i>
                                                <img src="{{ asset('assets/images/visa.svg') }}" alt="" style="width: 80%">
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
                            <div class="form-group">
                                <div class="col-sm-12">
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
                                        <div class="day-hours" data-day="Monday">
                                            <label>Monday</label>
                                            <input type="time" class="from-hour" name="working_hours[mh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[mh][to]">
                                        </div>

                                        <div class="day-hours" data-day="Tuesday">
                                            <label>Tuesday</label>
                                            <input type="time" class="from-hour" name="working_hours[th][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[th][to]">
                                        </div>
                                        <div class="day-hours" data-day="Wednesday">
                                            <label>Wednesday</label>
                                            <input type="time" class="from-hour" name="working_hours[wh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[wh][to]">
                                        </div>
                                        <div class="day-hours" data-day="Thurday">
                                            <label>Thurday</label>
                                            <input type="time" class="from-hour" name="working_hours[rh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[rh][to]">
                                        </div>
                                        <div class="day-hours" data-day="Friday">
                                            <label>Friday</label>
                                            <input type="time" class="from-hour" name="working_hours[fh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[fh][to]">
                                        </div>
                                        <div class="day-hours" data-day="Saturday">
                                            <label>Saturday</label>
                                            <input type="time" class="from-hour" name="working_hours[sh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[sh][to]">
                                        </div>
                                        <div class="day-hours" data-day="Friday">
                                            <label>Friday</label>
                                            <input type="time" class="from-hour" name="working_hours[uh][from]">
                                            <span>To</span>
                                            <input type="time" class="to-hour" name="working_hours[uh][to]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12"> 
                                    <button class="form-control next-btn" id="submit-btn">Complete Setup <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group add-later-btn text-center">
                        <div class="col-sm-12">
                            <a href="http://1-800.lenoxproperty.local/dashboard" class="later-btn">I'll do this later</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/js/cropme.min.js') }}"></script>
    <script src="{{ asset('assets/js/profile-setup.js') }}"></script>
    <script src="{{ asset('assets/js/profile-complete.js') }}"></script>

    <script>
        document.querySelectorAll('.card-checkbox input[type="checkbox"]').forEach((checkbox) => {
            checkbox.addEventListener('change', function() {
                if (checkbox.checked) {
                    checkbox.closest('.card-checkbox').classList.add('selected');
                } else {
                    checkbox.closest('.card-checkbox').classList.remove('selected');
                }
            });
        });

        $(document).ready(function() {
            $('.day-option').click(function() {
                $(this).toggleClass('selected');
                const day = $(this).data('day');
                const hoursSelector = $('.day-hours[data-day="' + day + '"]');

                if ($(this).hasClass('selected')) {
                    hoursSelector.css({"display":"flex"});
                } else {
                    hoursSelector.css({"display":"none"});
                }
            });

            $('.monday').click();
            $('.fileInput').on('change', function() {
                const files = $(this)[0].files;
                const fileList = $(this).closest('.form-group').find('.fileList');
                console.log(fileList);
                
                fileList.empty();

                $.each(files, function(index, file) {
                    fileList.append(`<li>${file.name}</li>`);
                });
            });
        });
    </script>
@endsection
