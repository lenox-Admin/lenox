@extends('layout-new.main')
@section('title') Register | @parent @endsection
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <style>

        .otp-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .otp-error-message {
            color: #DB4D44;
            font-size: 14px;
            margin: 0;
            flex-grow: 1;
        }

        .text-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 15px;
        }

        #resendOtpBtn {
            color: #021A47;
            text-decoration: none;
            cursor: pointer;
            margin: 0;
            padding: 0;
            background: none;
            border: none;
            font-weight: bold;
        }

        #resendOtpBtn:hover {
            color: #0A0B5B;
            text-decoration: underline;
        }

        #otpModal .modal-dialog {
            width: 565px;
            margin: 0 auto;
            top: 50%;
            transform: translateY(-50%) !important;
        }
        #otpModal .modal-dialog .modal-header {
            padding: 15px 30px !important;
            border-bottom: 1px solid #e5e5e5;
        }
        #otpModal .modal-dialog .modal-header h5 {
            font-size: 24px;
            line-height: 36px;
            font-weight: 400;
            color: #000;
            width: auto;
            float: left;
        }
        #otpModal .modal-dialog .modal-header .close {
            margin-top: 5px;
            opacity: 1;
        }
        .otp-input {
            width: 40px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            border: 2px solid #ccc;
            border-radius: 5px;
            margin: 0 5px;
        }
        .otp-input.error {
            border-color: #ff0000;
        }
        #otpSection {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .countdown {
            color: #666;
            font-size: 0.9em;
        }
        .authTitle {
            text-align: center;
            margin-top: 20px;
        }

        .otp-digit {
            width: 75px;
            height: 52px;
            text-align: center;
            font-size: 20px;
            border: 1px solid #1C3880;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 400;
        }

        .otp-digit.error {
            border-color: #DB4D44;
        }
        #backToRegistrationBtn {
            font-weight: 700;
            font-size: 16px;
            color: #0A0B5B;
            padding: 14px;
            text-align: center;
            padding-bottom: 10px;
        }
        a#backToRegistrationBtn span img {
            margin-top: -2px;
            margin-right: 5px;
        }
        #otpModal .modal-body {
            padding: 30px 30px 20px;
        }
        #otpModal .modal-body p {
            font-size: 20px;
            line-height: 30px;
            color: #000;
            font-weight: 400;
            margin: 0;
        }
        #otpModal .modal-dialog .otp-inputs {
            gap: 6px;
            margin-top: 30px;
        }

        #otpModal .modal-dialog .resend-otp {
            font-size: 16px;
            color: #666;
        }
        #otpModal .modal-dialog .verifyOtpBtn {
            margin-top: 30px;
            width: 100%;
            background: #021A47;
        }
        @media only screen and (max-width: 767px) {
            #otpModal .modal-dialog {
                width: 90%;
                margin: 0 auto;
                top: 120px;
                transform: inherit !important;
            }
            #otpModal .modal-dialog .otp-inputs {
                gap: 0px;
            }
            .otp-digit {
                width: 45px;
                height: 40px;
                padding: 14px 8px;
                border-radius: 12px;
            }
        }

    </style>
@endsection

@section('main')
<main class="innerpage innerpage-content login-signup-page login-page">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1 col-xs-12 text-center">
                <h1 class="title">Create an Account</h1>
                <img class="logo-40" src="{{ asset('assets/img/logo-lenox2x.png') }}" alt="Real Estate .com" />
                <p>Sign up to post your properties, advertise your business or save properties that you are looking to either buy or lease.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1 col-xs-12">
                <div class="login login-signup-box">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="registrationForm" action="{{ route('user.store') }}" method="POST" role="form">
                        @csrf
                        <input type="hidden" name="mobile_verified" id="mobileVerified" value="0">
                        <input type="hidden" id="mobileVerified" name="mobileVerified" value="0">


                        <div id="registrationSection">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-6">
                                    <div class="form-group {{ $errors->has('first_name')? 'has-error':'' }} ">
                                        <label>First Name *</label> 
                                        <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="First Name" tabindex="1">
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-6">
                                    <div class="form-group {{ $errors->has('last_name')? 'has-error':'' }} ">
                                        <label>Last Name *</label>
                                        <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Last Name" tabindex="2">
                                        {!! $errors->has('last_name')? '<p class="help-block">'.$errors->first('last_name').'</p>':'' !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-6">
                                    <div class="form-group {{ $errors->has('email')? 'has-error':'' }}">
                                        <label>Email *</label>
                                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', request('email')) }}" placeholder="Email Address" tabindex="3">
                                        {!! $errors->has('email')? '<p class="help-block">'.$errors->first('email').'</p>':'' !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-6">
                                    <div class="form-group {{ $errors->has('mobile')? 'has-error':'' }}">
                                        <label>Mobile *</label>
                                        <input type="text" name="mobile" id="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="1-XXX-XXX-XXXX" tabindex="4">
                                        {!! $errors->has('mobile')? '<p class="help-block">'.$errors->first('mobile').'</p>':'' !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-6">
                                    <div class="form-group {{ $errors->has('password')? 'has-error':'' }}">
                                        <label>Password *</label>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="Password" tabindex="5">
                                        {!! $errors->has('password')? '<p class="help-block">'.$errors->first('password').'</p>':'' !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-6">
                                    <div class="form-group {{ $errors->has('password_confirmation')? 'has-error':'' }}">
                                        <label>Confirm Password *</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Password Confirmation" tabindex="6">
                                        {!! $errors->has('password_confirmation')? '<p class="help-block">'.$errors->first('password_confirmation').'</p>':'' !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row {{ $errors->has('agree')? 'has-error':'' }}">
                                <div class="col-md-12 agree-text">
                                    <p>By registering I agree to 1-800RealEstate.com's <a href="{{ route('single_page', 'terms-and-conditions') }}" target="_blank">Terms and Conditions</a>, <a href="{{ url('') }}/page/listing-terms-conditions" target="_blank">Listing Terms of Service</a> and <a href="{{ route('single_page', 'privacy-policy') }}" target="_blank">Privacy Policy</a>.</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                    <button type="button" id="sendOtpBtn" class="btn btn-primary">Sign Up</button>
                                </div>
                            </div>
                        </div>

                        <!-- OTP Modal -->
                        <div class="modal fade" id="otpModal" tabindex="-1" role="dialog" aria-labelledby="otpModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content p-3 rounded-lg" style="border-radius: 15px;">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title font-weight-bold" id="otpModalLabel">Enter verification code</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span style="font-size: 1.5rem;" aria-hidden="true"><img src="{{ asset('assets/img/icon-close.png') }}" alt="Icon close"></span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>We’ve sent you a 6 digit OTP to your phone number<br>
                                    <p id="maskedNumber">*********15</p>
                                    </p>

                                    <div class="d-flex justify-content-center mb-3 otp-inputs">
                                        <input type="text" class="form-control otp-digit mx-1" id="otp1" maxlength="1">
                                        <input type="text" class="form-control otp-digit mx-1" id="otp2" maxlength="1">
                                        <input type="text" class="form-control otp-digit mx-1" id="otp3" maxlength="1">
                                        <input type="text" class="form-control otp-digit mx-1" id="otp4" maxlength="1">
                                        <input type="text" class="form-control otp-digit mx-1" id="otp5" maxlength="1">
                                        <input type="text" class="form-control otp-digit mx-1" id="otp6" maxlength="1">
                                    </div>

                                    {{-- <div id="otpErrorMessage" class="otp-error-message"></div>

                                    <div class="text-right">
                                        <span id="resendText" class="text-muted">Resend OTP (<span id="resendTimer">30</span>s)</span>
                                        <p id="resendOtpBtn" class="resend-otp" style="display: none; cursor: pointer;">Resend OTP</p>
                                    </div> --}}

                                    <div class="otp-footer">
                                        <div id="otpErrorMessage" class="otp-error-message"></div>
                                        <div class="text-right">
                                            <span id="resendText" class="text-muted">Resend OTP (<span id="resendTimer">30</span>s)</span>
                                            <button id="resendOtpBtn" class="resend-otp" style="display: none;">Resend OTP</button>
                                        </div>
                                    </div>


                                    <div class="text-danger small mt-1" id="otpError" style="display:none;"></div>

                                    <button id="verifyOtpBtn" class="btn btn-primary verifyOtpBtn">Verify OTP</button>
                                    <a href="#" class="d-block mt-3 text-primary" id="backToRegistrationBtn"><span><img src="{{ asset('assets/img/arrow-narrow-left-blue.png') }}" alt="Icon"></span> Back to change phone number</a>
                                    {{-- <button id="backToRegistrationBtn" class="btn btn-link mt-2">
                                        <span style="font-weight: bold; font-size: 18px;">⟵</span> Back to change phone number
                                    </button> --}}
                                </div>
                                </div>
                            </div>
                        </div>
                        
                    </form>
                </div>
                <h3 class="authTitle">Already Registered? <a href="{{ route('login') }}">Login</a></h3>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-js')
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {

    // Toastr options
    var toastr_options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    // Format mobile input as 1-XXX-XXX-XXXX
    $('#mobile').val('1-');
    
    $('#mobile').on('input', function() {
        let input = $(this).val().replace(/\D/g, '');
        if (input.startsWith('1')) input = input.substring(1);
        let formatted = '1-';
        if (input.length > 0) formatted += input.slice(0, 3);
        if (input.length >= 4) formatted += '-' + input.slice(3, 6);
        if (input.length >= 7) formatted += '-' + input.slice(6, 10);
        $(this).val(formatted);
    });

    // Prevent deleting the initial "1-"
    $('#mobile').on('keydown', function(e) {
        const cursorPos = this.selectionStart;
        if (cursorPos <= 2 && (e.key === 'Backspace' || e.key === 'Delete')) {
            e.preventDefault();
        }
    });

    // OTP input handling for modal
    $('.otp-digit').keyup(function() {
        if (this.value.length === 1) {
            $(this).next('.otp-digit').focus();
        }
        $(this).removeClass('error');
    });

    // Change number link
    $('#changeNumber').click(function(e) {
        e.preventDefault();
        $('#otpModal').modal('hide');
    });

    // Send OTP button
    $('#sendOtpBtn').click(function() {
        let valid = validateRegistrationForm();
        
        if (valid) {
            sendOtp();
        }
    });


    $('#verifyOtpBtn').click(function (e) {
        e.preventDefault();
        
        // Clear previous errors
        $('#otpErrorMessage').hide().text('');
        $('.otp-digit').removeClass('error');

        const mobile = $('#mobile').val().trim();
        const email = $('#email').val().trim();
        const otp = $('.otp-digit').map(function () {
            return $(this).val();
        }).get().join('');

        // Validate OTP
        if (otp.length !== 6) {
            $('#otpErrorMessage').text('Please enter a complete 6-digit OTP code').show();
            $('.otp-digit').addClass('error').first().focus();
            return;
        }

        $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Verifying...');

        $.ajax({
            url: '{{ route("verify.otp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                mobile: mobile,
                otp: otp,
                email: email
            },
            success: function (response) {
                if (response.success) {
                    $('#mobileVerified').val('1');
                    // Hide the header
                    $('#otpModal .modal-header').hide();
                    
                    // Show simple success message
                    $('#otpModal .modal-body').html(`
                        <div style="padding: 50px 20px; text-align: center;">
                            <p style="font-size: 18px; margin: 0;">Your mobile number has been successfully verified</p>
                        </div>
                    `);
                    
                    // Automatically submit after 1 second
                    setTimeout(function() {
                        $('#otpModal').modal('hide');
                        $('#registrationForm').submit();
                    }, 2000);
                    
                } else {
                    $('#otpErrorMessage').text(response.message || 'Please enter a valid OTP').show();
                    $('.otp-digit').addClass('error').val('').first().focus();
                }
            },
            error: function (xhr) {
                $('#otpErrorMessage').text(xhr.responseJSON?.message || 'Failed to verify OTP. Please try again.').show();
                $('.otp-digit').addClass('error').first().focus();
            },
            complete: function () {
                $('#verifyOtpBtn').prop('disabled', false).text('Verify OTP');
            }
        });
    });

    // $('#verifyOtpBtn').click(function (e) {
    //     e.preventDefault();

    //     const mobile = $('#mobile').val().trim();
    //     const otp = $('.otp-digit').map(function () {
    //         return $(this).val();
    //     }).get().join('');

    //     // Validate OTP
    //     if (otp.length !== 6) {
    //         toastr.error('Please enter a complete 6-digit OTP code', 'Error', toastr_options);
    //         $('.otp-digit').addClass('error').first().focus();
    //         return;
    //     }

    //     $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Verifying...');

    //     $.ajax({
    //         url: '{{ route("verify.otp") }}',
    //         type: 'POST',
    //         data: {
    //             _token: '{{ csrf_token() }}',
    //             mobile: mobile,
    //             otp: otp
    //         },
    //         success: function (response) {
    //             if (response.success) {
    //                 $('#mobileVerified').val('1');
    //                 toastr.success(response.message || 'OTP verified successfully!', 'Success', toastr_options);
                    
    //                 setTimeout(function () {
    //                     $('#otpModal').modal('hide');
    //                     $('#registrationForm').submit();
    //                 }, 1500);
    //             } else {
    //                 toastr.error(response.message || 'Invalid OTP code', 'Error', toastr_options);
    //                 $('.otp-digit').addClass('error').val('').first().focus();
    //             }
    //         },
    //         error: function (xhr) {
    //             toastr.error(xhr.responseJSON?.message || 'Failed to verify OTP. Please try again.', 'Error', toastr_options);
    //             $('.otp-digit').addClass('error').first().focus();
    //         },
    //         complete: function () {
    //             $('#verifyOtpBtn').prop('disabled', false).text('Verify OTP');
    //         }
    //     });
    // });

    $(document).on('click', '#backToRegistrationBtn', function(e) {
        e.preventDefault();

        // Hide OTP modal
        $('#otpModal').modal('hide');

        // Optional: clear OTP inputs and error messages
        $('.otp-digit').val('').removeClass('error');
        $('#otpError').hide().text('');
    });

    function validateRegistrationForm() {
        let valid = true;
        $('.help-block').remove();

        function showError(selector, message) {
            $(selector).closest('.form-group').addClass('has-error');
            $(selector).after('<p class="help-block" style="color:#a94442">' + message + '</p>');
            valid = false;
        }

        // Validate first name
        if ($('#first_name').val().trim() === '') {
            showError('#first_name', 'Please enter your first name.');
        }

        // Validate last name
        if ($('#last_name').val().trim() === '') {
            showError('#last_name', 'Please enter your last name.');
        }

        const firstName = $('#first_name').val().trim();
        const lastName = $('#last_name').val().trim();
        const fullNameLength = (firstName + lastName).length;

        if (fullNameLength > 20) {
            showError('#first_name', 'Combined First and Last Name should not exceed 20 characters.');
            showError('#last_name', ''); // Optional: also highlight last name
            return false; // Stop form submission
        }

        // Validate email
        const emailVal = $('#email').val().trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailVal === '') {
            showError('#email', 'Please enter your email.');
        } else if (!emailPattern.test(emailVal)) {
            showError('#email', 'Please enter a valid email address.');
        }

        // Validate mobile (1-XXX-XXX-XXXX format)
        const mobileVal = $('#mobile').val();
        if (mobileVal === '' || mobileVal === '1-') {
            showError('#mobile', 'Please enter your mobile number.');
        } else if (!/^1-\d{3}-\d{3}-\d{4}$/.test(mobileVal)) {
            showError('#mobile', 'Please enter a valid mobile number in 1-XXX-XXX-XXXX format.');
        }

        // Validate password
        const passwordVal = $('#password').val();
        if (passwordVal === '') {
            showError('#password', 'Please enter a password.');
        }

        // Validate confirm password
        if ($('#password_confirmation').val().trim() !== $('#password').val().trim()) {
            showError('#password_confirmation', 'Passwords do not match.');
        }

        if (!valid) {
            $('html, body').animate({ scrollTop: $('.has-error').first().offset().top - 100 }, 300);
        }

        return valid;
    }

    function sendOtp() {
        const mobile = $('#mobile').val();
        const cleanMobile = mobile.replace(/\D/g, '');

        if (!cleanMobile.match(/^1\d{10}$/)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Number',
                text: 'Currently we only support US/Canada numbers (1-XXX-XXX-XXXX)'
            });
            return;
        }
        
        // Clear previous errors
        $('.help-block').remove();
        $('.form-group').removeClass('has-error');
        
        // Validate before sending
        if (!validateRegistrationForm()) {
            return;
        }

        // Validate mobile number length (1 + 10 digits)
        if (cleanMobile.length !== 11) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Number',
                text: 'Please enter a valid 10-digit US phone number (including the 1 prefix)'
            });
            return;
        }

        $('#sendOtpBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');
        
        console.log('Sending OTP to:', mobile); // Debug log
        
        $.ajax({
            url: '{{ route("send.otp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                mobile: mobile // Send formatted number (1-XXX-XXX-XXXX)
            },
            success: function(response) {
                console.log('OTP Response:', response); // Debug log
                
                if (response.success) {
                    // Show OTP modal
                    $('#otpModal').modal('show');
                    $('.otp-digit').first().focus();
                    
                    // Reset OTP fields
                    $('.otp-digit').val('');
                    
                    // Mask the phone number (shows last 2 digits)
                    const lastTwoDigits = cleanMobile.slice(-2);
                    $('#maskedNumber').text('*********' + lastTwoDigits);
                    
                    // Start countdown timer
                    startCountdown();
                    toastr.success('A 6-digit code has been sent to your mobile', 'OTP Sent', toastr_options);
                    
                    // Swal.fire({
                    //     icon: 'success',
                    //     title: 'OTP Sent',
                    //     text: 'A 6-digit code has been sent to your mobile',
                    //     timer: 3000,
                    //     showConfirmButton: false
                    // });
                } else {
                    let errorMsg = response.message || 'Failed to send OTP';
                    
                    // Handle specific error cases
                    if (response.errors && response.errors.mobile) {
                        errorMsg = response.errors.mobile[0];
                    }

                    toastr.error(errorMsg, 'Error', toastr_options);
                    
                    // Swal.fire({
                    //     icon: 'error',
                    //     title: 'Error',
                    //     text: errorMsg
                    // });
                }
            },
            error: function(xhr) {
                console.error('OTP Error:', xhr); // Debug log
                
                let errorMessage = 'Failed to send OTP. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                toastr.error(errorMessage, 'Error', toastr_options);
                
                // Swal.fire({
                //     icon: 'error',
                //     title: 'Error',
                //     text: errorMessage
                // });
            },
            complete: function() {
                $('#sendOtpBtn').prop('disabled', false).text('Sign Up');
            }
        });
    }

    function startCountdown() {
        let timeLeft = 30;
        
        // Hide the resend button and show the countdown text
        $('#resendOtpBtn').hide();
        $('#resendText').show();
        $('#resendTimer').text(timeLeft);
        
        // Clear any existing timer
        if (typeof window.otpTimer !== 'undefined') {
            clearInterval(window.otpTimer);
        }
        
        window.otpTimer = setInterval(function() {
            timeLeft--;
            $('#resendTimer').text(timeLeft);
            
            if (timeLeft <= 0) {
                clearInterval(window.otpTimer);
                // Hide the countdown text and show the resend button
                $('#resendText').hide();
                $('#resendOtpBtn').show().css('cursor', 'pointer');
            }
        }, 1000);
    }

    // Initialize the click handler for resend button (do this once when page loads)
    $(document).ready(function() {
        $('#resendOtpBtn').click(function(e) {
            e.preventDefault();
            sendOtp();
        });
    });
    
});
</script>

@endsection