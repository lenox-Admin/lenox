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
                    <h1 class="title">Reset Password </h1>
                    <img class="logo-40" src="{{ asset('assets/img/logo-lenox2x.png') }}" alt="Real Estate .com" />
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3 col-xs-12">

                    <div class="login login-signup-box">

                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <div class="row row-sm-offset-3">
                            <div class="col-xs-12">

                            <form action="{{ url('/password/reset') }}" class="loginForm" method="post">
                            @csrf

                            <input type="hidden" name="token" value="{{ $token }}">

                            {{-- Email Field --}}
                            <div class="input-group w-100{{ $errors->has('email') ? ' has-error' : '' }}">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" 
                                    value="{{ old('email', $email) }}" 
                                    placeholder="Email Address" required autofocus>
                            </div>
                            {!! $errors->has('email') ? '<p class="help-block text-danger">' . $errors->first('email') . '</p>' : '' !!}
                            <span class="help-block"></span>

                            {{-- Password Field --}}
                            <div class="input-group w-100{{ $errors->has('password') ? ' has-error' : '' }}">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" 
                                    placeholder="Password" required>
                            </div>

                            {{-- Confirm Password Field --}}
                            <div class="input-group w-100{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                                <label>Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirmation" 
                                    placeholder="Confirm Password" required>
                            </div>
                            {!! $errors->has('password') ? '<p class="help-block text-danger">' . $errors->first('password') . '</p>' : '' !!}
                            <span class="help-block"></span>

                            <button class="btn btn-primary" type="submit">Reset Password</button>
                        </form>
                            
                                
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>
        
    </main>
@endsection
