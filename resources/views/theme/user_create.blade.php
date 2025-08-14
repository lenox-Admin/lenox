@extends('layout-new.main')
@section('title') Register | @parent @endsection
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection
@section('main')
<main class="innerpage innerpage-content login-signup-page login-page">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1 col-xs-12 text-center">
                <h1 class="title">Create an Account</h1>
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Real Estate .com" />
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

                    <form action="{{ route('user.store') }}" method="POST" role="form" id="registrationForm">
                        @csrf

                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label>First Name *</label> 
                                    <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="First Name" tabindex="1">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label>Last Name *</label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Last Name" tabindex="2">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label>Email *</label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', request('email')) }}" placeholder="Email Address" tabindex="3">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label>Mobile *</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="Mobile Phone" tabindex="4">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label>Password *</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" tabindex="5">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label>Confirm Password *</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Password Confirmation" tabindex="6">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 agree-text">
                                <p>By registering I agree to 1-800RealEstate.com's <a href="{{ route('single_page', 'terms-and-conditions') }}" target="_blank">Terms and Conditions</a>, <a href="{{ url('') }}/page/listing-terms-conditions" target="_blank">Listing Terms of Service</a> and <a href="{{ route('single_page', 'privacy-policy') }}" target="_blank">Privacy Policy</a>.</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12"><input type="submit" value="Sign Up" class="btn btn-primary" tabindex="19"></div>
                        </div>
                    </form>
                </div>
                <h3 class="authTitle text-center">Already Registered? <a href="{{ route('login') }}">Login</a></h3>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-js')
    <script>
        $(document).ready(function() {
            // Set initial value when page loads
            $('#mobile').val('1-');

            // When user types
            $('#mobile').on('input', function() {
                let input = $(this).val().replace(/\D/g, '');

                // Remove first "1" if user typed it themselves
                if (input.startsWith('1')) {
                    input = input.substring(1);
                }

                let formatted = '1-';

                if (input.length > 0) {
                    formatted += input.slice(0, 3);
                }
                if (input.length >= 4) {
                    formatted += '-' + input.slice(3, 6);
                }
                if (input.length >= 7) {
                    formatted += '-' + input.slice(6, 10);
                }

                $(this).val(formatted);
            });

            // Prevent deleting the "1-"
            $('#mobile').on('keydown', function(e) {
                const cursorPos = this.selectionStart;

                // Block backspace/delete if cursor is at or before "1-"
                if (cursorPos <= 2 && (e.key === 'Backspace' || e.key === 'Delete')) {
                    e.preventDefault();
                }
            });

            // Form validation
            function validateRegistrationForm() {
                let valid = true;
                $('.help-block').remove();
                $('.form-group').removeClass('has-error');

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

                // Validate mobile
                const mobileVal = $('#mobile').val();
                if (mobileVal === '' || mobileVal === '1-') {
                    showError('#mobile', 'Please enter your mobile number.');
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

            // Attach validation to form submission
            $('#registrationForm').on('submit', function(e) {
                if (!validateRegistrationForm()) {
                    e.preventDefault();
                }
            });

        });
    </script>
@endsection