@extends('layout-new.main')
@section('title')
    Log-In | @parent
@endsection
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

@section('main')
    <main class="innerpage innerpage-content login-signup-page login-page">
        <div class="container">
            <div class="row">
                <div class="com-md-12 text-center">
                    <h1 class="title">Welcome Back! </h1>
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Real Estate .com" />
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3 col-xs-12">

                    <div class="login login-signup-box">

                        @if (session('registration_success'))
                            <div class="alert alert-success">{!! session('registration_success') !!}</div>
                        @endif

                        <div class="row row-sm-offset-3">
                            <div class="col-xs-12">

                                <form action="" class="loginForm" method="post" autocomplete="off"> @csrf

                                    <input type="hidden" name="previous_url" value="{{ url()->previous() }}">

                                    <div class="input-group w-100{{ $errors->has('email') ? 'has-error' : '' }}">
                                        <label>Email</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ old('email') }}" placeholder="email address">

                                    </div>
                                    {!! $errors->has('email') ? '<p class="help-block">' . $errors->first('email') . '</p>' : '' !!}
                                    <span class="help-block"></span>

                                    <div class="input-group w-100{{ $errors->has('password') ? 'has-error' : '' }}">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password" placeholder="Password">
                                    </div>
                                    {!! $errors->has('password') ? '<p class="help-block">' . $errors->first('password') . '</p>' : '' !!}

                                    <span class="help-block"></span>

                                    <div class="row remember-me">
                                        <div class="col-xs-12 col-sm-6">
                                            <label class="checkbox">
                                                <input type="checkbox" value="remember-me">Remember Me
                                            </label>
                                        </div>
                                        <div class="col-xs-12 col-sm-6">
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
                    <h3 class="authTitle">Not Registered? <a href="{{ route('user.create') }}" target="_self">Sign-Up</a>
                    </h3>
                </div>
            </div>
        </div>



        <div class="modal fade" id="forgotPasswordEmail" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <form action="{{ route('send_reset_link') }}" method="post"> @csrf

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title">@lang('app.enter_email_to_reset_password')</h4>
                        </div>
                        <div class="modal-body">

                            <div class="form-group">
                                <label for="email" class="control-label">@lang('app.email'):</label>
                                <input type="text" class="form-control" id="email" name="email">
                                <div id="email_info"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('app.close')</button>
                            <button type="submit" class="btn btn-primary" id="send_reset_link">@lang('app.send_reset_link')</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <script>
        var options = {
            closeButton: true
        };
        @if (session('error'))
            toastr.error('{{ session('error') }}', 'Error!', options)
        @endif
    </script>
@endsection
