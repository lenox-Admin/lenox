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
                            <div class="col-lg-10 col-md-12 col-xs-12">
                                <div class="custom-box">
                                    <form action="{{ url()->current() }}" method="POST" id="propertyForm">
                                        @csrf
                                        <input type="hidden" name="nextStep" value="7">
                                        <p class="heading-line">Interior details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num_rooms" class="form-label">Number of Rooms </label>
                                                        <input type="number" class="form-control" id="num_rooms" name="num_rooms" placeholder="Enter number of rooms" value="{{ $ad->num_rooms ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="num_levels" class="form-label">Number of Levels </label>
                                                        <input type="number" class="form-control" id="num_levels" name="num_levels" value="{{ $ad->num_levels ?? null }}" placeholder="Enter number of levels">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="above" class="form-label">Above Grade Sq Footage *</label>
                                                        <input type="number" class="form-control" id="above" name="above" value="{{ $ad->above ?? null }}" placeholder="Enter above grade Sq Footage" required>
                                                        <div class="invalid-feedback">Please enter above grade Sq Footage.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="below" class="form-label">Below Grade Sq Footage</label>
                                                        <input type="number" class="form-control" id="below" name="below" value="{{ $ad->below ?? null }}" placeholder="Enter below grade Sq Footage">
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Basement</p>
                                                </div>
                
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="basement_type" class="form-label">Basement Type * </label>
                                                        <select class="form-control" id="basement_type" name="basement_type" required>
                                                            <option value="" disabled selected>Select Basement Type</option>
                                                            @foreach (\App\Constants::BASEMENT_TYPE as $key => $value)
                                                                <option value="{{ $key }}" @if($ad->basement_type == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select basement Type.</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="base_access" class="form-label">Basement Access</label>
                                                        <select class="form-control" id="base_access" name="base_access">
                                                            <option value="" disabled selected>Select Basement Access</option>
                                                            @foreach (\App\Constants::BASEMENT_ACCESS as $key => $value)
                                                                @php
                                                                    $isSelected = (!$loop->first && (@$ad->base_access != $key)) ?: 'selected';
                                                                @endphp
                                                                <option value="{{ $key }}" {{ $isSelected }}>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select basement access.</div>
                                                    </div>
                                                </div>
                
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Flooring Types</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="checkbox-group">
                                                        @foreach (\App\Constants::FINISHED_FLOOR as $key => $value)
                                                            <label for="{{ $key }}" class="checkbox-label">
                                                                <input type="checkbox" id="{{ $key }}" name="{{ $key }}" value="1" @if(@$ad->{$key} == 1) checked @endif>{{ $value }}
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Appliances</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="checkbox-group">
                                                        @foreach (\App\Constants::APPLIANCES as $key => $value)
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
<script>

</script>

@endsection
