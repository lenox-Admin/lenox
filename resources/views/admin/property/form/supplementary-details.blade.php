@extends('layout.main')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/property.css') }}">
@endsection

@section('main')
    @if (!$lUser->is_basic())
        @include('admin.sidebar_menu')
    @endif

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
                                            <input type="number" class="form-control" id="approved_lots" name="approved_lots" placeholder="Enter Number of Approved Lots" value="{{ $ad->approved_lots ?? null }}">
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
                                    @include('admin.property.include.buttons')
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-js')
<script src="{{ asset('assets/js/property.js') }}"></script>

@endsection
