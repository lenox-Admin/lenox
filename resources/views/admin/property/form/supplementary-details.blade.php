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
                                        <p class="heading-line">Supplementary Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                @if (@$ad->sale_type == "Commercial_Sale")
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="stories">Number of Stories *</label>
                                                            <input type="text" data-type="number" class="form-control" name="stories" id="stories" 
                                                                placeholder="Enter Number of Stories" value="{{ $ad->stories ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter number of stories</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="comm_units">Number of Commercial Units *</label>
                                                            <input type="text" data-type="number" class="form-control" name="comm_units" id="comm_units" 
                                                                placeholder="Enter Number of Commercial Units" value="{{ $ad->comm_units ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter number of commercial units</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="res_units">Number of Residential Units *</label>
                                                            <input type="text" data-type="number" class="form-control" name="res_units" id="res_units" 
                                                                placeholder="Enter Number of Residential Units" value="{{ $ad->res_units ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter number of residential units</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="tenancy" class="form-label">Tenancy * </label>
                                                            <select class="form-control" id="tenancy" name="tenancy" required>
                                                                <option value="" disabled selected>Select Tenancy</option>
                                                                @foreach (["Single", "Multiple"] as $item)
                                                                    <option value="{{ $item }}" @if(@$ad->tenancy == $item) selected @endif>{{ $item }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">Please select tenancy.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="opercentage">Occupancy % *</label>
                                                            <input type="text" data-type="number" class="form-control" name="opercentage" id="opercentage" 
                                                                placeholder="Enter Occupancy %" value="{{ $ad->opercentage ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter occupancy %</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="caprate">Cap Rate % *</label>
                                                            <input type="text" data-type="number" class="form-control" name="caprate" id="caprate" 
                                                                placeholder="Enter Cap Rate %" value="{{ $ad->caprate ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter cap rate %</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="comm_use">Property Use *</label>
                                                            <input type="text" data-type="number" class="form-control" name="comm_use" id="comm_use" 
                                                                placeholder="Enter Property Use" value="{{ $ad->comm_use ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter cap rate %</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="building_class">Building Class *</label>
                                                            <input type="text" data-type="number" class="form-control" name="building_class" id="building_class" 
                                                                placeholder="Enter Building Class" value="{{ $ad->building_class ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter cap rate %</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="sqft_price">Location Description *</label>
                                                            <textarea name="location" class="form-control" id="location" cols="30" rows="4" required>{{ @$ad->location }}</textarea>
                                                            <div class="invalid-feedback">Please enter cap rate %</div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="land_status" class="form-label">Land Status</label>
                                                            <select class="form-control" id="land_status" name="land_status">
                                                                <option value="" disabled selected>Select land status</option>
                                                                @foreach (\App\Constants::LAND_STATUS as $key => $value)
                                                                    <option value="{{ $key }}" @if($ad->land_status == $key) selected @endif>{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="approved_lots" class="form-label">Number of Approved Lots</label>
                                                            <input type="text" data-type="number" class="form-control" id="approved_lots" name="approved_lots" placeholder="Enter Number of Approved Lots" value="{{ $ad->approved_lots ?? null }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="prop_zoning" class="form-label">Property Zoning</label>
                                                            <select class="form-control" id="prop_zoning" name="prop_zoning">
                                                                <option value="" disabled selected>Select property zoning</option>
                                                                @foreach (\App\Constants::PROPERTYZONING as $key => $value)
                                                                    <option value="{{ $key }}" @if($ad->prop_zoning == $key) selected @endif>{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="road" class="form-label">Road</label>
                                                            <select class="form-control" id="road" name="road">
                                                                <option value="" disabled selected>Select road</option>
                                                                @foreach (\App\Constants::ROAD_OPTIONS as $key => $value)
                                                                    <option value="{{ $key }}" @if($ad->road == $key) selected @endif>{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="topography" class="form-label">Topography</label>
                                                            <select class="form-control" id="topography" name="topography">
                                                                <option value="" disabled selected>Select topography</option>
                                                                @foreach (\App\Constants::TOPOGRAPHY as $key => $value)
                                                                    <option value="{{ $key }}" @if($ad->topography == $key) selected @endif>{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endif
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
