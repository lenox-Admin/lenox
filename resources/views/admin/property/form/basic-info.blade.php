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
                            <input type="hidden" name="nextStep" value="4">
                            <p class="heading-line">Basic Info
                                {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                            </p>
                            <div class="property-container">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="title-input-id" class="form-label">Property Title * 
                                                <i class="fa fa-info-circle" title="The title is used to display the property on your dashboard. This will not be visible to buyers."></i>
                                            </label>
                                            <input type="text" class="form-control" id="title-input-id" name="title" placeholder="Enter your title" value="{{ $ad->title ?? null }}" required>
                                            <div class="invalid-feedback">Please enter property title.</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="price-input-id" class="form-label">Property Price * <span>(Number Only)</span> </label>
                                            <input type="text" data-type='number' class="form-control" id="price-input-id" name="price" placeholder="Enter price" value="{{ $ad->price ?? null }}" required>
                                            <div class="invalid-feedback">Please enter property price.</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            @if (@$ad->type == "condo")
                                                @php 
                                                    $typeArray = \App\Constants::CONDO_STYLE;
                                                    $fieldName = 'condo_style';
                                                @endphp
                                            @else
                                                @php 
                                                    $typeArray = \App\Constants::SINGLE_PROPERTY_STYLE;
                                                    $fieldName = 'style';
                                                @endphp
                                            @endif
                                            <label for="{{ $fieldName }}" class="form-label">Property Style </label>
                                            <select class="form-control" id="{{ $fieldName }}" name="{{ $fieldName }}">
                                                <option value="" disabled selected>Please select property style</option>
                                                @foreach ($typeArray as $key => $value)
                                                    <option value="{{ $key }}" @if ($ad->$fieldName == $key) selected @endif>{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select property style.</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="description-textarea" class="form-label">Description * <i class="fa fa-info-circle" title=""></i></label>
                                            <textarea name="description" class="form-control" id="description-textarea" cols="30" rows="10" required>{{ $ad->description ?? null }}</textarea>
                                            <div class="invalid-feedback">Please enter property description.</div>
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
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>

<script>
    CKEDITOR.replace( 'description-textarea' );
</script>

@endsection
