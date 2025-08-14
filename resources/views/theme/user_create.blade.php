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

                    {{-- {{ Form::open(['route'=>'user.store', 'role'=> 'form']) }} --}}
                    <form action="{{ route('user.store') }}" method="POST" role="form">
                        @csrf

                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <div class="form-group {{ $errors->has('first_name')? 'has-error':'' }} ">
                                <label>First Name *</label> 
                                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="First Name" tabindex="1">

                                {!! $errors->has('first_name')? '<p class="help-block">'.$errors->first('first_name').'</p>':'' !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <div class="form-group {{ $errors->has('last_name')? 'has-error':'' }} ">
                                <label>Last Name *</label>
                                <input type="text" name="last_name" id="last_name" class="form-control"  value="{{ old('last_name') }}" placeholder="Last Name" tabindex="2">
                                {!! $errors->has('last_name')? '<p class="help-block">'.$errors->first('last_name').'</p>':'' !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <div class="form-group {{ $errors->has('password')? 'has-error':'' }}">
                                <label>Email *</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', request('email')) }}" placeholder="Email Address" tabindex="3">
 
                                {!! $errors->has('email')? '<p class="help-block">'.$errors->first('email').'</p>':'' !!}

                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <div class="form-group {{ $errors->has('password_confirmation')? 'has-error':'' }}">
                                <label>Mobile *</label>
                                <input type="text" name="mobile" id="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="Mobile Phone" tabindex="4">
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
                    <div class="row  {{ $errors->has('agree')? 'has-error':'' }}">
                        <div class="col-md-12 agree-text">
                            <p>By registering I agree to 1-800RealEstate.com’s <a href="{{ route('single_page', 'terms-and-conditions') }}" target="_blank">Terms and Conditions</a> , <a href="{{ url('') }}/page/listing-terms-conditions" target="_blank">Listing Terms of Service</a> and <a href="{{ route('single_page', 'privacy-policy') }}" target="_blank">Privacy Policy</a>.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12"><input type="submit" value="Sign Up" class="btn btn-primary" tabindex="19"></div>
                    </div>
                    </div>
                    {{-- {{ Form::close() }} --}}
                </form>
                </div>  
            </div>
            <h3 class="authTitle">Already Registered? <a href="{{ route('login') }}">Login</a></h3> 
        </div>
</main>
@endsection

@section('page-js')
    <script>
        $(document).ready(function() {
            // Set initial mobile value
            $('#mobile').val('1-');

            // Mobile formatting as user types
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
                if (cursorPos <= 2 && (e.key === 'Backspace' || e.key === 'Delete')) {
                    e.preventDefault();
                }
            });

            // Show error helper function
            function showError(selector, message) {
                const $field = $(selector);
                $field.closest('.form-group').find('.custom-error').remove();
                if (message) {
                    $field.closest('.form-group').append(
                        '<p class="help-block custom-error" style="color: #a94442;">' + message + '</p>'
                    );
                }
            }

            // Form submission validation
            $('form').on('submit', function(e) {
                let isValid = true;

                // Clear old errors
                $('.custom-error').remove();

                const firstName = $('#first_name').val().trim();
                const lastName = $('#last_name').val().trim();
                const email = $('#email').val().trim();
                const mobile = $('#mobile').val().replace(/\D/g, '');
                const password = $('#password').val();
                const confirmPassword = $('#password_confirmation').val();

                // First Name required
                if (!firstName) {
                    showError('#first_name', 'First name is required.');
                    isValid = false;
                }

                // Last Name required
                if (!lastName) {
                    showError('#last_name', 'Last name is required.');
                    isValid = false;
                }

                // Full Name combined length check
                const fullNameLength = (firstName + lastName).length;
                if (fullNameLength > 20) {
                    showError('#first_name', 'Combined First and Last Name should not exceed 20 characters.');
                    showError('#last_name', '');
                    isValid = false;
                }

                // Email required
                if (!email) {
                    showError('#email', 'Email is required.');
                    isValid = false;
                }

                // Mobile required + length check
                if (mobile.length !== 11) {
                    showError('#mobile', 'Please enter a valid phone number.');
                    isValid = false;
                }

                // Password required
                if (!password) {
                    showError('#password', 'Password is required.');
                    isValid = false;
                }

                // Confirm password required & match check
                if (!confirmPassword) {
                    showError('#password_confirmation', 'Please confirm your password.');
                    isValid = false;
                } else if (password && confirmPassword && password !== confirmPassword) {
                    showError('#password_confirmation', 'Passwords do not match.');
                    isValid = false;
                }

                // Stop form submission if any errors
                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection