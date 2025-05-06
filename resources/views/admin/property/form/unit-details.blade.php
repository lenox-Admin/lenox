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
                                        <p class="heading-line">Add Unit Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="total_units" class="form-label">Number of Units *</label>
                                                        <select class="form-control" id="total_units" name="total_units" required>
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
                                                <div id="appendUnitDetails">
                                                    @php
                                                        function checkIfUnitDataAvailable($ad, $unitNumber) {
                                                            $unitNumber = ($unitNumber == 1) ? '' : $unitNumber;
                                                            return (!empty($ad->{"multi_beds$unitNumber"}) || !empty($ad->{"multi_baths$unitNumber"}) || !empty($ad->{"multi_half$unitNumber"})
                                                             || !empty($ad->{"multi_sqft$unitNumber"}) || !empty($ad->{"multi_rent$unitNumber"}) || !empty($ad->{"multi_lease$unitNumber"}) );
                                                        }
                                                    @endphp
                                                    @foreach (range(1,4) as $unitNumber)
                                                        @php
                                                            $key = ($unitNumber == 1) ? '' : $unitNumber;
                                                        @endphp
                                                        @if (checkIfUnitDataAvailable($ad, $unitNumber))
                                                            <div class="unit-section" data-unit="{{ $unitNumber }}">
                                                                <div class="col-sm-12">
                                                                    <div class="d-flex justify-content-between">
                                                                        <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Unit {{ $unitNumber }}</p>
                                                                        @if ($unitNumber > 1)    
                                                                            <div class="d-flex align-items-center" style="gap:15px">
                                                                                <span>Copy</span>
                                                                                @for ($i = 1; $i < $unitNumber; $i++)
                                                                                    <div class="checkbox-group mt-3">
                                                                                        <label for="copy-unit-data-{{ $i }}-{{ $unitNumber }}" class="checkbox-label" style="width:100% !important">
                                                                                            <input type="checkbox" class="copy-unit-data" onclick="copyUnitData(this)" data-source="{{ $i }}" data-target="{{ $unitNumber }}" id="copy-unit-data-{{ $i }}-{{ $unitNumber }}">Unit {{ $i }}
                                                                                        </label>
                                                                                    </div>
                                                                                @endfor
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <div class="form-group">
                                                                        <label for="multi_type_{{ $unitNumber }}" class="form-label">Unit Type</label>
                                                                        <select class="form-control" id="multi_type_{{ $unitNumber }}" name="unit_details[{{ $unitNumber }}][multi_type]">
                                                                            <option value="" disabled selected>Select Unit Type</option>
                                                                            @foreach (['residential', 'commercial'] as $item)
                                                                                <option value="{{ $item }}" @if(@$ad->{"multi_type$key"} == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="form-group">
                                                                        <label for="multi_beds_{{ $unitNumber }}" class="form-label">Beds</label>
                                                                        <select class="form-control" id="multi_beds_{{ $unitNumber }}" name="unit_details[{{ $unitNumber }}][multi_beds]">
                                                                            <option value="" disabled="" selected="">Select Beds</option>
                                                                            @foreach (array_merge(['Studio'], range(1,10)) as $item)
                                                                                <option value="{{ $item }}" @if(@$ad->{"multi_beds$key"} == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="form-group">
                                                                        <label for="multi_sqft_{{ $unitNumber }}">Square Footage</label>
                                                                        <input type="text" data-type="number" class="form-control" value="{{ @$ad->{"multi_sqft$key"} }}" name="unit_details[{{ $unitNumber }}][multi_sqft]" id="multi_sqft_{{ $unitNumber }}" placeholder="Enter Sq. Footage">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="form-group">
                                                                        <label for="multi_baths_{{ $unitNumber }}" class="form-label">Full Bathrooms</label>
                                                                        <select class="form-control" id="multi_baths_{{ $unitNumber }}" name="unit_details[{{ $unitNumber }}][multi_baths]">
                                                                            <option value="" disabled="" selected="">Select Full Bathrooms</option>
                                                                            @foreach (range(1,10) as $item)
                                                                                <option value="{{ $item }}" @if(@$ad->{"multi_baths$key"} == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="form-group">
                                                                        <label for="multi_rent_{{ $unitNumber }}">Rent</label>
                                                                        <input type="text" data-type="number" class="form-control" value="{{ @$ad->{"multi_rent$key"} }}" name="unit_details[{{ $unitNumber }}][multi_rent]" id="multi_rent_{{ $unitNumber }}" placeholder="Enter Rent">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="form-group">
                                                                        <label for="multi_lease_{{ $unitNumber }}" class="form-label">Lease</label>
                                                                        <select class="form-control" id="multi_lease_{{ $unitNumber }}" name="unit_details[{{ $unitNumber }}][multi_lease]">
                                                                            <option value="" disabled="" selected="">Select Lease</option>
                                                                            @foreach (['vacant', 'owner', 'relative', 'leased', 'no lease'] as $item)
                                                                                <option value="{{ $item }}" @if(@$ad->{"multi_lease$key"} == $item) selected @endif>{{ ucfirst($item) }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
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
<script src="{{ asset('assets/js/property.js?version=1.0.0') }}"></script>

@endsection
