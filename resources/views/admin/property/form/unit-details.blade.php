@extends('layout-new.main')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
<style>
    .unit-section .checkbox-group {
        margin-bottom: 0;
    }
</style>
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
                                        <input type="hidden" name="nextStep" value="5">
                                        <p class="heading-line">Add Unit Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="total_units" class="form-label">Number of Units</label>
                                                        <select class="form-control" id="total_units" name="total_units">
                                                            @foreach (range(1,4) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->total_units == $item || $loop->first) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Multi Family Unit Information</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="checkbox-group">
                                                        <label for="all-unit-same" class="checkbox-label" style="width: 100% !important">
                                                            <input type="checkbox" id="all-unit-same" name="all_units_same" value="1">All Units are same
                                                        </label>
                                                    </div>
                                                </div>
                                                <div id="appendUnitDetails"></div>
                                                {{-- <div class="col-sm-12 d-flex justify-content-between">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Unit 1</p>
                                                    <div class="checkbox-group mt-3">
                                                        <label for="all-unit-same" class="checkbox-label" style="width: 100% !important">
                                                            <input type="checkbox" id="all-unit-same" value="1">Unit 1
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="multi_type" class="form-label">Unit Type</label>
                                                        <select class="form-control" id="multi_type" name="multi_type">
                                                            <option value="" disabled selected>Select Unit Type</option>
                                                            @foreach (['residential', 'commercial'] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->beds == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="multi_beds" class="form-label">Beds</label>
                                                        <select class="form-control" id="multi_beds" name="multi_beds">
                                                            <option value="" disabled selected>Select Beds</option>
                                                            @foreach (array_merge(['Studio'], range(1,10)) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->multi_beds == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="multi_sqft">Square Footage</label>
                                                        <input type="number" class="form-control" name="multi_sqft" id="multi_sqft" 
                                                            placeholder="Enter Sq. Footage" value="{{ $ad->multi_sqft ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="multi_baths" class="form-label">Full Bathrooms</label>
                                                        <select class="form-control" id="multi_baths" name="multi_baths">
                                                            <option value="" disabled selected>Select Full Bathrooms</option>
                                                            @foreach (range(1,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->multi_baths == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="multi_half" class="form-label">Half Bathrooms</label>
                                                        <select class="form-control" id="multi_half" name="multi_half">
                                                            <option value="" disabled selected>Select Half Bathrooms</option>
                                                            @foreach (range(1,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->multi_half == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="multi_rent">Rent</label>
                                                        <input type="number" class="form-control" name="multi_rent" id="multi_rent" 
                                                            placeholder="Enter Rent" value="{{ $ad->multi_rent ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="multi_half" class="form-label">Half Bathrooms</label>
                                                        <select class="form-control" id="multi_half" name="multi_half">
                                                            <option value="" disabled selected>Select Half Bathrooms</option>
                                                            @foreach (['vacant', 'owner', 'relative', 'leased', 'no lease'] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->multi_half == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div> --}}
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
