@extends('layout-new.main')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">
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
                                        <p class="heading-line">Media
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="drag-box">
                                                        <span class="loader" style="display: none;"></span>
                                                        <div class="drag-box-inner">
                                                            <p>Drag & Drop here to upload images
                                                                <span>Upload a JPG or PNG (Max 2MB)<br> (Recommended 1200x800px, oversized images will be resized).</span>
                                                                {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                                            </p>
                                                            <div class="d-flex justify-content-center mt-6">
                                                                <div class="form-group mb-0">
                                                                    <button class="form-control next-btn select-image-btn">Browse</i></button>
                                                                        <input type="file" name="property_images" id="profile-upload" class="hidden-file-input" accept="image/*"
                                                                            style="display: none;" multiple>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if(!empty($isEdit))
                                                    <div class="property-edit-page">
                                                @endif
                                                <div class="col-sm-12 row">
                                                    <div class="img-container row">
                                                        @foreach($ad->media_img->sortBy('image_order') as $img)
                                                            <div class="col-sm-3 position-relative mb-5">
                                                                <div class="image-wrap ad-image" data-id="{{ $img->id }}">
                                                                    <button class="delete-icon">
                                                                        <i class="fa fa-trash" data-file-name="{{ $img->media_name }}" title="Remove"></i>
                                                                    </button>
                                                                    <img src="{{ media_url($img, true) }}" class="img-fluid" alt="Uploaded Image">
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @if(!empty($isEdit))
                                                    </div>
                                                @endif
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Videos</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="property_video_url">Property Video URL
                                                            <i class="fa fa-info-circle" title="A property Video will greatly enhance your listing. You can upload Youtube, Facebook, tiktok, Instagram or Vimeo videos."></i>
                                                        </label>
                                                        <input type="text" class="form-control url-input" name="property_video_url" id="property_video_url" 
                                                            placeholder="Enter Property Video URL" value="{{ $ad->property_video_url ?? null }}">
                                                        <div class="invalid-feedback">Please enter a valid url</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="neighborhood_video_url">Neighborhood Video URL
                                                            <i class="fa fa-info-circle" title="You can either include someone else’s neighborhood Video or create your own to help brand yourself."></i>
                                                        </label>
                                                        <input type="text" class="form-control url-input" name="neighborhood_video_url" id="neighborhood_video_url" 
                                                            placeholder="Enter Neighborhood Video URL" value="{{ $ad->neighborhood_video_url ?? null }}">
                                                        <div class="invalid-feedback">Please enter a valid url</div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Matterport</p>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="matterport">Matterport Key</label>
                                                        <input type="text" class="form-control" name="matterport" id="matterport" 
                                                            placeholder="Ex: hku7BWZ4g8A" value="{{ $ad->matterport ?? null }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <p style="color: #000; font-weight: 500;">By submitting a property you agree to our <a target="_blank" href="{{ url('') }}/page/terms-and-conditions">Terms and conditions</a>, <a target="_blank" href="{{ url('') }}/page/listing-terms-conditions">Listing Terms</a> and agree to follow <a target="_blank" href="{{ url('/page/fair-housing') }}">Fair Housing</a> practices. You also agree that you are authorized to post the information, photos and videos.</p>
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
<script src="{{ asset('assets/js/drag-drop-upload.js') }}"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script>
    let uploadUrl = "{{ route('new-dashboard.property.uploadMedia', $ad->id) }}";
    let deleteUrl = "{{ route('new-dashboard.property.deleteMedia') }}";
    let updateMediaOrder = "{{ route('new-dashboard.property.updateMediaOrder') }}";
</script>

@endsection
