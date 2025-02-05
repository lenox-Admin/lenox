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
                                        <input type="hidden" name="nextStep" value="6">
                                        <p class="heading-line">Ameneties
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Heating and cooling</p>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="heating_type" class="form-label">Heating Type * </label>
                                                        <select class="form-control" id="heating_type" name="heating_type" required>
                                                            <option value="" disabled selected>Select Heating Type</option>
                                                            @foreach (\App\Constants::HEATING_TYPE as $key => $value)
                                                                <option value="{{ $key }}" @if($ad->heating_type == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select heating type.</div>
                                                    </div>
                                                </div>
                
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="cooling" class="form-label">Cooling Type * </label>
                                                        <select class="form-control" id="cooling" name="cooling" required>
                                                            <option value="" disabled selected>Select Cooling Type</option>
                                                            @foreach (\App\Constants::COOLING_TYPE as $key => $value)
                                                                <option value="{{ $key }}" @if ($ad->cooling == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select cooling type.</div>
                                                    </div>
                                                </div>
                
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="heating_fuel" class="form-label">Heating Fuel * </label>
                                                        <select class="form-control" id="heating_fuel" name="heating_fuel" required>
                                                            <option value="" disabled selected>Select Heating Fuel</option>
                                                            @foreach (\App\Constants::HEATING_FUEL as $key => $value)
                                                                <option value="{{ $key }}" @if ($ad->heating_fuel == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select Heating Fuel.</div>
                                                    </div>
                                                </div>
                
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="hw_fuel" class="form-label">Hot Water Fuel * </label>
                                                        <select class="form-control" id="hw_fuel" name="hw_fuel" required>
                                                            <option value="" disabled selected>Select Water Fuel</option>
                                                            @foreach (\App\Constants::HOT_WATER_FUEL as $key => $value)
                                                                <option value="{{ $key }}" @if ($ad->hw_fuel == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select hot water fuel.</div>
                                                    </div>
                                                </div>
                                                
                
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Garage and Parking</p>
                                                </div>
                
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="garage_type" class="form-label">Garage Type</label>
                                                        <select class="form-control" id="garage_type" name="garage_type">
                                                            <option value="" disabled selected>Select Garage Type</option>
                                                            @foreach (\App\Constants::GARAGE_TYPE as $key => $value)
                                                                <option value="{{ $key }}" @if ($ad->garage_type == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num_garage" class="form-label">No. of Garage Spaces</label>
                                                        <select class="form-control" id="num_garage" name="num_garage">
                                                            <option value="" disabled selected>Select No. of Garage Spaces</option>
                                                            @foreach (range(1,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->num_garage == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num_park" class="form-label">No. of Parking Spaces</label>
                                                        <select class="form-control" id="num_park" name="num_park">
                                                            <option value="" disabled selected>Select No. of Parking Spaces</option>
                                                            @foreach (range(1,15) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->num_park == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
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
<script src="{{ asset('assets/js/property.js') }}"></script>

@endsection
