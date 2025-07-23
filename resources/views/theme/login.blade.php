@extends('layout-new.main')

@section('title')
    Log-In | @parent
@endsection

@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <style>
        #forgotPasswordEmail .modal-dialog {
            transform: translateY(-70%);
            top: 50%;
        }
        @media (max-width: 992px) and (orientation: landscape) { 
             #forgotPasswordEmail .modal-dialog {
                transform: translateY(-70%);
                top: 80%;
        }
        }
        @media only screen and (max-width: 400px) {
             #forgotPasswordEmail .modal-dialog {
                transform: translateY(-70%);
                top: 60%;
        }
        }
    </style>
@endsection

@section('main')
    <main class="innerpage innerpage-content login-signup-page login-page">
        <div class="container">
            <div class="row">
                <div class="com-md-12 text-center">
                    <h1 class="title">Welcome Back! </h1>
                    <img class="logo-40" src="{{ asset('assets/img/logo-lenox2x.png') }}" alt="Real Estate .com" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2 col-xs-12">
                    <div class="login login-signup-box">

                        @if (session('registration_success'))
                            <div class="alert alert-success">{!! session('registration_success') !!}</div>
                        @endif

                        <div class="row row-sm-offset-3">
                            <div class="col-xs-12">
                                <form action="" class="loginForm" method="post" autocomplete="off">
                                    @csrf
                                    <input type="hidden" name="previous_url" value="{{ url()->previous() }}">

                                    <div class="input-group w-100{{ $errors->has('email') ? ' has-error' : '' }}">
                                        <label>Email</label>
                                        <input type="email" class="form-control" name="email"
                                               value="{{ old('email') }}" placeholder="email address">
                                    </div>
                                    {!! $errors->has('email') ? '<p class="help-block">' . $errors->first('email') . '</p>' : '' !!}
                                    <span class="help-block"></span>

                                    <div class="input-group w-100{{ $errors->has('password') ? ' has-error' : '' }}">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password" placeholder="Password">
                                    </div>
                                    {!! $errors->has('password') ? '<p class="help-block">' . $errors->first('password') . '</p>' : '' !!}
                                    <span class="help-block"></span>

                                    <div class="row remember-me">
                                        <div class="col-xs-12 col-sm-12">
                                            <p class="forgotPassword">
                                                <a href="#" data-toggle="modal" data-target="#forgotPasswordEmail">
                                                    @lang('app.forgot_password')</a>
                                            </p>
                                        </div>
                                    </div>

                                    <button class="btn btn-primary" type="submit">Login</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <h3 class="authTitle">Not Registered?
                        <a href="{{ route('user.create') }}" target="_self">Sign-Up</a>
                    </h3>
                </div>
            </div>
        </div>

        <!-- Forgot Password Modal -->
        <div class="modal fade" id="forgotPasswordEmail" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="forgotPasswordForm" action="{{ route('send_reset_link') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title">@lang('app.enter_email_to_reset_password')</h4>
                        </div>

                        <div class="modal-body">
                            <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                                <label for="email" class="control-label">@lang('app.email'):</label>
                                <input type="text" class="form-control" id="email" name="email"
                                       value="{{ old('email') }}" placeholder="@lang('app.email')">
                                <div id="email_info"></div>
                                @if($errors->has('email'))
                                    <p class="help-block text-danger">{{ $errors->first('email') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('app.close')</button>
                            <button type="button" class="btn btn-primary" id="send_reset_link">@lang('app.send_reset_link')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-1.11.2.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

        <script>
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };

            $(document).ready(function () {
                $('#send_reset_link').on('click', function () {
                    $('#forgotPasswordForm').submit();
                });

                $('#forgotPasswordForm').on('submit', function (e) {
                    e.preventDefault();

                    var form = $(this);
                    var url = "{{ route('send_reset_link') }}";

                    $('#email').removeClass('is-invalid');
                    $('#email_info').html('');

                    $.ajax({
                        type: "POST",
                        url: url,
                        data: form.serialize(),
                        success: function (response) {
                            $('#forgotPasswordEmail').modal('hide');
                            form[0].reset();

                            // ✅ Toastr Success Message
                            toastr.success('Password reset link sent successfully!');
                        },
                        error: function (xhr) {
                            if (xhr.status === 422) {
                                var errors = xhr.responseJSON.errors;
                                if (errors.email) {
                                    $('#email').addClass('is-invalid');
                                    $('#email_info').html('<span class="text-danger">' + errors.email[0] + '</span>');
                                }
                            } else {
                                toastr.error('Something went wrong. Please try again.');
                            }
                        }
                    });
                });
            });
        </script>
    </main>
@endsection
