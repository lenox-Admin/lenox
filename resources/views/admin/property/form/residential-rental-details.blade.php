@extends('layout-new.main')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
@endsection

@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            <div class="main-content pt-3">
                <div id="page-wrapper">
                    <div class="container-fluid">
                        <div class="row">
                            @include('admin.property.include.sidebar')
                            <!-- Main Content -->
                            <div class="col-sm-10">
                                <div class="custom-box">
                                    <form action="{{ url()->current() }}" method="POST" id="propertyForm">
                                        @csrf
                                        <p class="heading-line">Residential Rental Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num-of-bedrooms" class="form-label">Number of Bedrooms * </label>
                                                        <select class="form-control" id="num-of-bedrooms" name="beds" required>
                                                            <option value="" disabled selected>Select number of bedrooms</option>
                                                            @foreach (range(0, 10) as $item)
                                                                <option value="{{ $item }}" 
                                                                    @if($ad->beds !== null && @$ad->beds == $item) 
                                                                        selected 
                                                                    @endif>
                                                                    {{ ($loop->first) ? 'Studio' : $item }}
                                                                </option>
                                                            @endforeach                                                         
                                                        </select>
                                                        <div class="invalid-feedback">Please select number of bedrooms.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num-of-bathrooms" class="form-label">Number of full bathrooms * </label>
                                                        <select class="form-control" id="num-of-bathrooms" name="attached_bath" required>
                                                            <option value="" disabled selected>Select number of full bathrooms</option>
                                                            @foreach (range(1,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->attached_bath == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select number of full bathrooms.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num-of-half-bathrooms" class="form-label">Number of half bathrooms</label>
                                                        <select class="form-control" id="num-of-half-bathrooms" name="half_bath">
                                                            <option value="" disabled selected>Select number of half bathrooms</option>
                                                            @foreach (range(0, 10) as $item)
                                                                <option value="{{ $item }}" 
                                                                    @if($ad->half_bath !== null && @$ad->half_bath == $item) 
                                                                        selected 
                                                                    @endif>
                                                                    {{ $item }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="utilities" class="form-label">Utilities</label>
                                                        <select class="form-control" id="utilities" name="utilities">
                                                            <option value="" disabled selected>Select Utilities</option>
                                                            @foreach (\App\Constants::UTILITIES as $key => $value)
                                                                <option value="{{ $key }}" @if($ad->utilities == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="square_unit_space">How big is the space? (Total Finished Sq. FT)</label>
                                                        <input type="text" data-type="number" class="form-control" name="square_unit_space" id="square_unit_space" 
                                                            placeholder="Sq. Footage" value="{{ $ad->square_unit_space ?? null }}">
                                                    </div>
                                                </div>
                                                @include('admin.property.include.buttons')
                                            </div>
                                        </div>
                                    </form>
                                </div>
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
<script src="{{ asset('assets/js/property.js?version=1.0.1') }}"></script>

@endsection
