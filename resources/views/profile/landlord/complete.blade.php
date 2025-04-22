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
                    @include('profile.include.profile-input', ['user_type' => 'landlord'])
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-js')
    <script src="{{ asset('assets/js/profile-setup.js?version=1.0.1') }}"></script>
    <script src="{{ asset('assets/js/profile-complete.js?version=1.0.1') }}"></script>
    <script src="{{ asset('assets/js/cropme.min.js') }}"></script>
@endsection
