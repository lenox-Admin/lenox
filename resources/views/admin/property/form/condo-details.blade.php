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
                                        <p class="heading-line">Condo Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num-of-bedrooms" class="form-label">Number of Bedrooms * </label>
                                                        <select class="form-control" id="num-of-bedrooms" name="beds" required>
                                                            <option value="" disabled selected>Select number of bedrooms</option>
                                                            @foreach (range(0,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->beds == $item) selected @endif>{{ ($loop->first) ? 'Studio' : $item  }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select number of bedrooms.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num-of-bathrooms" class="form-label">Number of Bathrooms * </label>
                                                        <select class="form-control" id="num-of-bathrooms" name="attached_bath" required>
                                                            <option value="" disabled selected>Select number of bathrooms</option>
                                                            @foreach (range(1,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->attached_bath == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select number of bathrooms.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num-of-half-bathrooms" class="form-label">Number of half bathrooms * </label>
                                                        <select class="form-control" id="num-of-half-bathrooms" name="half_bath" required>
                                                            <option value="" disabled selected>Select number of half bathrooms</option>
                                                            @foreach (range(0,10) as $item)
                                                                <option value="{{ $item }}" @if(@$ad->half_bath == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select number of half bathrooms.</div>
                                                    </div>
                                                </div>
                
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="square_unit_space">How big is the space? (Total Finished Sq. FT) *</label>
                                                        <input type="text" data-type="number" class="form-control" name="square_unit_space" id="square_unit_space" 
                                                            placeholder="Sq. Footage" value="{{ $ad->square_unit_space ?? null }}" required>
                                                        <div class="invalid-feedback">Please enter a valid space</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">HOA details</p>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="condo_fee" class="form-label">HOA Fee *</label>
                                                        <input type="text" data-type="number" class="form-control" id="condo_fee" name="condo_fee" placeholder="Enter HOA Fee" value="{{ $ad->condo_fee ?? null }}" required>
                                                        <div class="invalid-feedback">Please enter HOA Fee.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="assoc_fee" class="form-label">HOA Fee Frequency * </label>
                                                        <select class="form-control" id="assoc_fee" name="assoc_fee" required>
                                                            <option value="" disabled selected>Select HOA Fee Frequency</option>
                                                            @foreach (["Per Month", "Quarterly", "Annually"] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->assoc_fee == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select HOA Fee Frequency.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Extended details</p>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="complex_name" class="form-label">Complex Name</label>
                                                        <input type="text" class="form-control" id="complex_name" name="complex_name" placeholder="Enter Complex Name" value="{{ $ad->complex_name ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="total_units" class="form-label">Total Units in Complex</label>
                                                        <input type="text" class="form-control" id="total_units" name="total_units" placeholder="Enter Total Units in Complex" value="{{ $ad->total_units ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="pool_type" class="form-label">Pool</label>
                                                        <select class="form-control" id="pool_type" name="pool_type">
                                                            <option value="" disabled selected>Select Pool Type</option>
                                                            @foreach (["Above Ground", "Inground", "Indoor", "None"] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->pool_type == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="reg_adult" class="form-label">Registered Adult Community</label>
                                                        <select class="form-control" id="reg_adult" name="reg_adult">
                                                            <option value="" disabled selected>Select Registered Adult Community</option>
                                                            @foreach (["Yes", "No"] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->reg_adult == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="timeshare" class="form-label">Timeshare</label>
                                                        <select class="form-control" id="timeshare" name="timeshare">
                                                            <option value="" disabled selected>Select Timeshare</option>
                                                            @foreach (["Yes", "No"] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->timeshare == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="prop_mgmt" class="form-label">Property Management</label>
                                                        <select class="form-control" id="prop_mgmt" name="prop_mgmt">
                                                            <option value="" disabled selected>Select Property Management</option>
                                                            @foreach (["Yes", "No"] as $item)
                                                                <option value="{{ $item }}" @if(@$ad->prop_mgmt == $item) selected @endif>{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Pets</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="checkbox-group">
                                                        @foreach (\App\Constants::PETS as $key => $value)
                                                            <label for="{{ $key }}" class="checkbox-label">
                                                                <input type="checkbox" id="{{ $key }}" name="{{ $key }}" value="1" @if(@$ad->{$key} == 1) checked @endif>{{ $value }}
                                                            </label>
                                                        @endforeach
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
