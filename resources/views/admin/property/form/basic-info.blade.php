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
                                        <p class="heading-line">Basic Info
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="title-input-id" class="form-label">Property Title * 
                                                            <i class="fa fa-info-circle" title="Title will not show up on the website. This is how it will be labeled in your dashboard."></i>
                                                        </label>
                                                        <input type="text" class="form-control" id="title-input-id" name="title" placeholder="Enter Your Title" value="{{ $ad->title ?? null }}" required>
                                                        <div class="invalid-feedback">Please enter property title.</div>
                                                    </div>
                                                </div>
                                               
                                                @if ($ad->sale_type == 'Commercial_Rental')
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="price-input-id" class="form-label"> Rental Price * <span>(Number Only)</span> </label>
                                                            <div class="input-group ">
                                                                <input type="text" data-type="number" class="form-control" id="price-input-id" name="price" placeholder="Enter Price" value="{{ $ad->price ?? null }}" required>
                                                                <select class="form-control lot-size-unit" id="price_unit" name="price_unit">
                                                                    <option value="sq_ft" selected>Per Sq Ft.</option>
                                                                    <option value="monthly" @if ($ad->price_unit == 'monthly') selected @endif>Monthly Total</option>
                                                                </select>
                                                            </div>
                                                            <div class="invalid-feedback">Please enter price.</div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            @php
                                                                $priceLabel = ($ad->sale_type == 'Commercial_Rental') ? "Rental Price" : 'Property Price';
                                                            @endphp
                                                            <label for="price-input-id" class="form-label"> {{ $priceLabel }} * <span>(Number Only)</span> </label>
                                                            <input type="text" data-type="number" class="form-control" id="price-input-id" name="price" placeholder="Enter Price" value="{{ $ad->price ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter price.</div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if ($ad->sale_type != 'Multi-Family')
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        @php
                                                            $typeArray = \App\Constants::PROPERTY_STYLE['Single-Family'];
                                                            $fieldName = 'style';
                                                            $label = "Property Style";
                                                        @endphp
                                                        @switch(@$ad->sale_type)
                                                            @case("Condo")
                                                                @php
                                                                    $typeArray = \App\Constants::PROPERTY_STYLE[$ad->sale_type];
                                                                    $fieldName = 'condo_style';
                                                                    $label = "Property Style";
                                                                @endphp
                                                                @break
                                                            @case("Rental")
                                                            @case("Commercial_Rental")
                                                                @php
                                                                    $typeArray = \App\Constants::PROPERTY_TYPE[$ad->sale_type];
                                                                    $fieldName = 'type';
                                                                    $label = "Property Type";
                                                                @endphp
                                                                @break
                                                            @case("Commercial_Sale")
                                                                @php
                                                                    $typeArray = \App\Constants::PROPERTY_TYPE[$ad->sale_type];
                                                                    $fieldName = 'comm_type';
                                                                    $label = "Property Type";
                                                                @endphp
                                                                @break
                                                            @case("land_sale")
                                                                @php
                                                                    $typeArray = \App\Constants::PROPERTY_TYPE[$ad->sale_type];
                                                                    $fieldName = 'land_type';
                                                                    $label = "Land Type";
                                                                @endphp
                                                                @break                                                  
                                                        @endswitch
                                                        <label for="{{ $fieldName }}" class="form-label"> {{ $label }}* </label>
                                                        <select class="form-control" id="{{ $fieldName }}" name="{{ $fieldName }}" required>
                                                            <option value="" disabled selected>Please Select {{ $label }}</option>
                                                            @foreach ($typeArray as $key => $value)
                                                                <option value="{{ $key }}" @if ($ad->$fieldName == $key) selected @endif>{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please select {{ strtolower($label) }}.</div>
                                                    </div>
                                                </div>
                                                @endif
                                                @if ($ad->sale_type == 'Commercial_Sale')
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="comm_sub" class="form-label">Property Subtype</label>
                                                            <select class="form-control" id="comm_sub" name="comm_sub">
                                                                <option value="" disabled selected>Please select property subtype</option>
                                                                @foreach (\App\Constants::COMMERCIAL_SALE_SUB_TYPE as $key => $value)
                                                                    @php
                                                                        $isSelected = (@$ad->comm_sub != $key) ?: 'selected';
                                                                    @endphp
                                                                    <option value="{{ $key }}" {{ $isSelected }}>{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if ($ad->sale_type == 'Commercial_Rental')
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="year_built">Year Built</label>
                                                            <input type="number" class="form-control validate-year" min="0" maxlength="4" name="year_built" id="year_built" 
                                                                placeholder="Enter Year Built" value="{{ $ad->year_built ?? null }}">
                                                            <div class="invalid-feedback">Please enter a valid year built.</div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="description-textarea" class="form-label">Description * <i class="fa fa-info-circle" title="A well written description is crucial for attracting potential buyers."></i></label>
                                                        <textarea name="description" class="form-control" id="description-textarea" cols="30" rows="10" required>{{ $ad->description ?? null }}</textarea>
                                                        <div class="invalid-feedback">Please enter property description.</div>
                                                    </div>
                                                </div>
                                                @if ($ad->sale_type == 'Condo')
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
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>

<script>
    CKEDITOR.replace( 'description-textarea' );
</script>

@endsection
