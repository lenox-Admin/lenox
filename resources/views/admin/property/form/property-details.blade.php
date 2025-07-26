@extends('layout-new.main')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
<style>
    .remove-property-btn {
        font-size: 18px;
        width: auto;
        border: none !important;
    }
    .remove-property-btn:hover {
        background: none;
    }

    .add-more button{
        border: none !important;
        background: none;
        font-weight: bold;
    }
    .addFeatures.show-remove .remove-property-btn {
        visibility: visible !important; /* Show the button when needed */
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
                                        <p class="heading-line">Property Details
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                @if (@$ad->sale_type == "Commercial_Rental")
                                                    @include('admin.property.form.commercial-rental.property-details')
                                                @elseif (@$ad->sale_type == "Commercial_Sale")
                                                    @include('admin.property.form.commercial-sale.property-details')
                                                @else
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

                                                    @if (@$ad->sale_type == "Multi-Family")
                                                    @include('admin.property.form.multi-family.property-details')
                                                    @else 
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
                                                                <div class="invalid-feedback">Please select number of half bathrooms.</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Size</p>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="square_unit_space">How big is the space? (Total Finished Sq. FT) *</label>
                                                                <input type="text" data-type="number" class="form-control" name="square_unit_space" id="square_unit_space" 
                                                                    placeholder="Sq. Footage" value="{{ $ad->square_unit_space ?? null }}" required>
                                                                <div class="invalid-feedback">Please enter a valid space</div>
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
                                                    @endif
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
    <script src="{{ asset('assets/js/property.js?version=1.0.1') }}"></script>
@endsection
