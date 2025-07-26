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
                                        <p class="heading-line">Land Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Size</p>
                                                </div>
                                                {{-- <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="lot_sqft">Lot Square Footage</label>
                                                        <input type="text" data-type="number" class="form-control" name="lot_sqft" id="lot_sqft" 
                                                            placeholder="Enter Lot Square Footage" value="{{ $ad->lot_sqft ?? null }}">
                                                        <div class="invalid-feedback">Please Enter Lot Square Footage</div>
                                                    </div>
                                                </div> --}}
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="prop_zoning" class="form-label">Zoning</label>
                                                        <input type="text" class="form-control" name="prop_zoning" id="prop_zoning" placeholder="Enter Zoning" value="{{ $ad->prop_zoning ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="lot_size" class="form-label">Lot Size *</label>
                                                        <div class="input-group ">
                                                            {{-- <input type="text" data-type="number" class="form-control" id="lot_size" name="lot_size" placeholder="Enter lot size" value="{{ $ad->lot_size ?? null }}"  required> --}}

                                                            <input type="text" data-allow-decimal="true" class="form-control" id="lot_size" name="lot_size" value="{{ rtrim(rtrim(number_format($ad->lot_size ?? '', 2, '.', ''), '0'), '.') }}" placeholder="Enter lot size" required>

                                                            <select class="form-control lot-size-unit" id="lot_size_unit" name="lot_size_unit">
                                                                <option value="sq_ft" selected>Sq Ft.</option>
                                                                <option value="acre" @if($ad->lot_size_unit == 'acre') selected @endif>Acre</option>
                                                            </select>
                                                        </div>
                                                        <div class="invalid-feedback">Please enter a valid lot size and unit.</div>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="lot_acres">Lot Acres</label>
                                                        <input type="text" data-type="number" class="form-control" name="lot_acres" id="lot_acres" 
                                                            placeholder="Enter Lot Acres" value="{{ $ad->lot_acres ?? null }}">
                                                        <div class="invalid-feedback">Please Enter Lot Acres</div>
                                                    </div>
                                                </div> --}}
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="lot_frontage">Frontage in FT</label>
                                                        <input type="text" data-type="number" class="form-control" name="lot_frontage" id="lot_frontage" 
                                                            placeholder="Enter Frontage" value="{{ $ad->lot_frontage ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="approved_lots" class="form-label">Number of Approved Lots</label>
                                                        <input type="text" data-type="number" class="form-control" id="approved_lots" name="approved_lots" placeholder="Enter Number of Approved Lots" value="{{ $ad->approved_lots ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Utilities Available</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="checkbox-group">
                                                        @foreach (\App\Constants::LAND_UTILITIES as $key => $value)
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
<script src="{{ asset('assets/js/property.js?version=1.0.1') }}"></script>

@endsection
