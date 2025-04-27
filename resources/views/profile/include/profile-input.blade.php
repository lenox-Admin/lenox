<!-- Tab 1 -->
<div class="tab row">
    @if ($user_type != 'landlord')
        <button class="back-btn" disabled>
            @if (($user_type == 'prof'))
                Step 1 of 3
            </button>
            <p class="center-line">Add your profile image, company logo, and video
                <span>Please look at one of our professional pages as your company image will be the picture location and the logo will be in the logo location</span>
            </p>
            @else
                Step 1 of 4 
            </button>
            <p class="center-line">Add your profile image, company logo, and video</p>
            @endif
    @else
        <p class="center-line">Add your profile image and video
            <!-- <span>Add an optional picture so people know who they are dealing with.</span> -->
        </p>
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
                            <button class="form-control next-btn select-image-btn">Select image *</i></button>
                            <input type="file" id="profile-upload" class="hidden-file-input" accept="image/*" style="display: none;" required>
                            <div class="invalid-feedback">Please upload a profile image.</div>
                        </label>
                        <p class="text-center">
                            <span>
                                If you don’t want to add a picture, this image will be shown on your listings. <br> (You can edit it in the future)
                            </span>
                        </p>
                    </div>
                </div>
            @else 
                <div class="col-md-12">
                    <p class="text-center"><span>You can use the rollerball on your mouse to adjust the size and drag the image so it shows properly.</span></p>
                </div>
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
                <label for="vid-url-input-id" class="form-label">Main Video URL 
                    <p>
                <span>
                    @if ($user_type == 'agent')
                        (Video is a great way to attract new clients. Add an optional video to tell people about you to get them acquainted with you. You can upload Youtube, Facebook, tiktok, Instagram or Vimeo videos)
                    @elseif ($user_type == 'prof')
                        (Video is a great way to attract new clients. Video is the best way to brand yourself and set show people your expertise. You can upload Youtube, Facebook, tiktok, Instagram or Vimeo videos)
                    @else 
                        (Add an optional video to tell people about your property or properties to get them acquainted with you. You can upload Youtube, Facebook, tiktok, Instagram or Vimeo videos)
                    @endif
                </span></p></label>
                <input type="text" class="form-control url-input" name="video" id="vid-url-input-id" placeholder="Enter video URL">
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