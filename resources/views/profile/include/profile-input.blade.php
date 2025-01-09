<!-- Tab 1 -->
<div class="tab row">
    @if ($user_type != 'landlord')
        <button class="back-btn" disabled>Step 1 of 3 </button>
        <p class="center-line">Add your profile image, company logo, and video</p>
    @else
        <p class="center-line">Add your profile image and video</p>
    @endif
    <div class="about-container">
        <div class="form-group">
            @if ($user_type == 'landlord')
                <div class="col-md-12">
                    <div class="form-group">
                        <!-- Cropper Container -->
                        <div class="cropper-container">
                            <i class="fa fa-trash delete-icon d-none" aria-hidden="true" id="delete-icon"></i>
                            <div id="profile-cropper-container"></div>
                        </div>
                        <label class="d-flex" style="justify-content: center">
                            <button class="form-control next-btn select-image-btn">Select image</i></button>
                            <input type="file" id="profile-upload" class="hidden-file-input" accept="image/*"
                                style="display: none;">
                        </label>
                    </div>
                </div>
            @else 
                <div class="col-md-6">
                    <div class="form-group">
                        <!-- Cropper Container -->
                        <div class="cropper-container">
                            <i class="fa fa-trash delete-icon d-none" aria-hidden="true" id="delete-icon"></i>
                            <div id="profile-cropper-container"></div>
                        </div>
                        <label class="d-flex" style="justify-content: center">
                            <button class="form-control next-btn select-image-btn">Select image</i></button>
                            <input type="file" id="profile-upload" class="hidden-file-input" accept="image/*"
                                style="display: none;">
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <!-- Cropper Container -->
                        <div class="cropper-container">
                            <i class="fa fa-trash delete-icon d-none" aria-hidden="true" id="delete-logo"></i>
                            <div id="logo-cropper-container"></div>
                        </div>
                        <label class="d-flex" style="justify-content: center">
                            <button class="form-control next-btn select-image-btn">Select logo</i></button>
                            <input type="file" id="logo-file-upload" class="hidden-file-input" accept="image/*"
                                style="display: none;">
                        </label>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="vid-url-input-id" class="form-label">Main Video URL (need more description here about what this video is for)</label>
                <input type="text" class="form-control url-input" name="video" id="vid-url-input-id" placeholder="Enter a YouTube URL (might need more description here)">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                @if ($user_type == 'landlord')
                    <button class="form-control next-btn submit-btn-click" id="submit-btn">Submit <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                @else
                    <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
                @endif
            </div>
        </div>
    </div>
</div>