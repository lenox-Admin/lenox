@extends('layout-new.main')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
    <style>
        .form-group {
            margin-bottom: 24px !important;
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
                                        <input type="hidden" name="sale_type" value="{{ @$ad->sale_type }}" id="sale_type">
                                        <p class="heading-line">Select your property type
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}} 
                                        </p>
                                        @php
                                            $isDisabled = (request()->routeIs('new-dashboard.property.edit')) ? 'disabled' : null;
                                        @endphp
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-1" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'residential_rental' && @$ad->sale_type == 'Rental') checked @endif
                                                                value="residential_rental" data-sale-type="Rental" id="property-type-radio-1">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/residential-for-rent.png') }}" />
                                                            <h4>Residental Property for Rent</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-2" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'residential_sale'  && @$ad->sale_type == 'Condo') checked @endif
                                                                value="residential_sale" data-sale-type="Condo" id="property-type-radio-2">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/condo.png') }}" />
                                                            <h4>Condo For Sale</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-3" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'residential_sale' && @$ad->sale_type == 'Single-Family') checked @endif
                                                                value="residential_sale" data-sale-type="Single-Family" id="property-type-radio-3">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/residential-for-sale.png') }}" />
                                                            <h4>Single-Family Home for Sale</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-4" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'residential_sale' && @$ad->sale_type == 'Multi-Family') checked @endif
                                                                value="residential_sale" data-sale-type="Multi-Family" id="property-type-radio-4">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/multi-family.png') }}" />
                                                            <h4>Multi-Family Home for Sale</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-6" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'commercial_rental' && @$ad->sale_type == 'Commercial_Rental') checked @endif
                                                                value="commercial_rental" data-sale-type="Commercial_Rental" id="property-type-radio-6">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/commercial-for-rent.png') }}" />
                                                            <h4>Commercial Property for Lease</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-7" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'commercial_sale' && @$ad->sale_type == 'Commercial_Sale') checked @endif
                                                                value="commercial_sale" data-sale-type="Commercial_Sale" id="property-type-radio-7">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/commercial-for-sale.png') }}" />
                                                            <h4>Commercial Property for Sale</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="property-type-radio-8" class="property-type-radio">
                                                            <input type="radio" name="category" 
                                                                @if (@$ad->category == 'land_sale' && @$ad->sale_type == 'land_sale') checked @endif
                                                                value="land_sale" data-sale-type="land_sale"  id="property-type-radio-8">
                                                            <img class="div-shadow" src="{{ asset('assets/img/property-types/land-for-sale.png') }}" />
                                                            <h4>Land for Sale</h4>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            @include('admin.property.include.buttons')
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
<script>
    $('.property-type-radio input[type="radio"]').on('change', function () {
        // Remove the 'selected' class from all elements
        $('.property-type-radio').removeClass('selected');

        // Add the 'selected' class to the closest parent of the checked radio
        if ($(this).is(':checked')) {
            $(this).closest('.property-type-radio').addClass('selected');
            $('#sale_type').val($(this).data('sale-type'));            
        }
    });

    // @if((request()->routeIs('new-dashboard.property.edit')))
    //     $('input[type="radio"]').prop('disabled', true);
    // @endif
    
</script>

@endsection
