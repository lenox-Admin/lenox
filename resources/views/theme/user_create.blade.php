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

                    {{-- {{ Form::open(['route'=>'user.store', 'role'=> 'form']) }} --}}
                    <form action="{{ route('user.store') }}" method="POST" role="form">
                        @csrf

                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <div class="form-group {{ $errors->has('first_name')? 'has-error':'' }} ">
                                <label>First Name *</label> 
                                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="First Name" tabindex="1" maxlength="10">

                                {!! $errors->has('first_name')? '<p class="help-block">'.$errors->first('first_name').'</p>':'' !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6">
                            <div class="form-group {{ $errors->has('last_name')? 'has-error':'' }} ">
                                <label>Last Name *</label>
                                <input type="text" name="last_name" id="last_name" class="form-control"  value="{{ old('last_name') }}" placeholder="Last Name" tabindex="2" maxlength="10">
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


            // Prevent form submission if phone number is invalid
            $('form').on('submit', function(e) {
                let phoneNum = $('#mobile').val().replace(/\D/g, '');
                if (phoneNum.length !== 11) {
                    e.preventDefault();
                    $('#mobile').closest('.form-group').find('.phone-error').remove();
                    $('#mobile').closest('.form-group').append('<p class="help-block phone-error" style="color: #a94442;">Please enter a valid phone number</p>');
                    $('#mobile').focus();
                }
            });
        });
    </script>
@endsection
