@extends('layout-new.main')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/css/profile-complete.css?version=1.0.1') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
@endsection

@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            <!-- Main Content -->
            <div class="col-sm-12">
                    <div class="container text-center">
                    <!-- Main Box -->
                    <div class="success-custom-box">
                        <div class="row">
                            <div class="col-sm-12 mb-8">
                                <img class="div-shadow" src="{{ asset('assets/images/green-check.png') }}" />
                                <h4>
                                    Congratulations. <br> Your property has been added. </h4>
                            </div>
                            <div class="col-sm-5">
                                @if (!empty($ad))
                                    <a href="{{ route('single_ad', $ad->slug) }}" class="form-control later-btn">View property</a>
                                @else
                                    <a href="{{ route('my_ads')}}" class="form-control later-btn">View property</a>
                                @endif
                            </div>
                            <div class="col-sm-7">
                                <a href="{{ route('new-dashboard.property.create', 'address') }}" class="form-control complete-btn">Add another property</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-js')

@endsection
