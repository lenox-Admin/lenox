<style>
    .uploaded-images {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(194px, 1fr));
        gap: 31px;
        margin-top: 20px;
    }

    .day-selector {
        display: flex;
        justify-content: center;
    }

    .day-option {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        text-align: center;
        line-height: 30px;
        cursor: pointer;
        margin: 5px;
        border: 1px solid #ccc;
        background: rgba(217, 217, 217, 1);
    }

    .day-option.selected {
        background-color: #1c3880;
        color: #fff;
    }
    .day-option:hover {
        background-color: #1c3880 !important;
        color: #fff!important;
    }

    .hours-selector {
        margin-top: 20px;
        border-radius: 14px;
        padding: 15px;
        border: 1px solid #1c3880;
    }

    .day-selector, .day-hours{
        display: flex;
        align-items: center;
        justify-content: space-between; /* Align label and inputs */
    }

    .day-hours{
        margin-top: 5px;
        margin-bottom: 5px;
    }

    .hours-selector label {
        flex: 0 0 auto;
        margin-right: 10px;
        width: 150px;
    }

    .day-hours input {
        line-height: 10px;
        height: 50px;
        padding: 10px;
        border-radius: 14px;
        border: 1px solid #1c3880;
    }

    .profile-images .image-wrapper img{
        border-radius: 0px;
    }
</style>

<!-- Required -->

<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="main-content">

    <h1 class="text-center">My Profile</h1>
    <button class="btn btn-lg edit-button editProfileBtn">Edit</button>
    <a href="{{ route('prof_ad', $userData->id) }}" target="_blank" class="btn btn-lg view-profile-button view-profileBtn">View My Profile</a>

    <div class="profile-container">
        <div class="profile-images">
            <!-- Company Logo Section -->
            <div class="image-wrapper">
                <div id="company-logo-cropper-container" class="cropme-container"
                     data-initial-image="{{ $userData->agent_logo ? asset('uploads/avatar/' . $userData->agent_logo) : asset('assets/img/lenox-round-logo.svg') }}">
                </div>
                <div class="loader d-none"></div>
                <div class="action-icons d-none">
                    <i class="fas fa-check-circle confirm-icon text-success" data-type="company-logo"></i>
                    <i class="fas fa-times-circle cancel-icon text-danger"></i>
                </div>
                <label for="company-logo-input" class="edit-icon">
                    <i class="fas fa-pencil"></i>
                </label>
                <input type="file" id="company-logo-input" class="file-input" accept="image/*">
                <p>My Company Logo</p>
            </div>
            <!-- Profile Photo Section -->
            <div class="image-wrapper">
                <div id="profile-photo-cropper-container" class="cropme-container"
                     data-initial-image="{{ $userData->photo ? asset('uploads/avatar/' . $userData->photo) : asset('assets/images/profile-avatar.svg') }}">
                </div>
                <div class="loader d-none"></div>
                <div class="action-icons d-none">
                    <i class="fas fa-check-circle confirm-icon text-success" data-type="profile-photo"></i>
                    <i class="fas fa-times-circle cancel-icon text-danger"></i>
                </div>
                <label for="profile-photo-input" class="edit-icon">
                    <i class="fas fa-pencil"></i>
                </label>
                <input type="file" id="profile-photo-input" class="file-input" accept="image/*">
                <p>My Profile Photo</p>
            </div>
        </div>
    </div>

    <div class="alerts-container"></div>

    <div class="profile-vew-section">

        <!-- Basic Info Section -->
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title mb-4">My Basic Info</h2>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">First Name</label>
                            <p class="mb-0">{{ $userData->first_name }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Last Name</label>
                            <p class="mb-0">{{ $userData->last_name }}</p>
                        </div>
                    </div>
                </div>
                <h2 class="card-title mb-4">What type of professional are you?</h2>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Category</label>
                            <p class="mb-0">
                                @if (!empty(\App\Constants::PROF_CATEGORY[$userData->category]))
                                    {{ \App\Constants::PROF_CATEGORY[$userData->category] }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    @if (@$userData->category == 'contractors')
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Subcategory</label>
                                <p class="mb-0">
                                    @if (!empty(\App\Constants::PROF_SUBCATEGORIES[$userData->subcat]))
                                        {{ \App\Constants::PROF_SUBCATEGORIES[$userData->subcat] }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Company Name</label>
                            @if (!empty($userData->company))
                                <p class="mb-0">{{ $userData->company }}</p>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="text-muted small">Slogan</label>
                            <p class="text-muted small mt-2">
                                @if (!empty($userData->title))
                                    {{ $userData->title }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Street Number</label>
                            <p class="mb-0">
                                @if ($userData->street_num)
                                    {{ $userData->street_num }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Street Name</label>
                            <p class="mb-0">
                                @if ($userData->street_name)
                                    {{ $userData->street_name }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Street Type</label>
                            <p class="mb-0">
                                @if ($userData->street_type)
                                    {{ $userData->street_type }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Unit Number</label>
                            <p class="mb-0">
                                @if ($userData->unit_no)
                                    {{ $userData->unit_no }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">City</label>
                            <p class="mb-0">
                                @if ($userData->city)
                                    {{ $userData->city }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">State</label>
                            <p class="mb-0">
                                @if ($userData->state)
                                    {{ $userData->state }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Zip</label>
                            <p class="mb-0">
                                @if ($userData->zip)
                                    {{ $userData->zip }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Email</label>
                            <p class="mb-0">{{ $userData->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Mobile</label>
                            <p class="mb-0">
                                @if ($userData->mobile)
                                    {{ $userData->mobile }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Office Phone</label>
                            <p class="mb-0">
                                @if ($userData->office)
                                    {{ $userData->office }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="text-muted small">Website</label>
                            <p class="mb-0">
                                @if ($userData->website)
                                    {{ $userData->website }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="text-muted small">Description</label>
                    <p class="mb-0">
                        @if ($userData->description)
                            {!! $userData->description !!}
                        @else
                            -
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Social Media Section -->
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title mb-4">My Social Media</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="#" class="text-decoration-none">
                            <label class="text-muted small">Twitter</label>
                            <p class="mb-0">
                                @if(!empty($userData->twitter))
                                    {{ $userData->twitter }}
                                @else
                                    -
                                @endif
                            </p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="text-decoration-none">
                            <label class="text-muted small">Facebook</label>
                            <p class="mb-0">
                                @if(!empty($userData->facebook))
                                    {{ $userData->facebook }}
                                @else
                                    -
                                @endif
                            </p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="text-decoration-none">
                            <label class="text-muted small">Instagram</label>
                            <p class="mb-0">
                                @if(!empty($userData->instagram))
                                    {{ $userData->instagram }}
                                @else
                                    -
                                @endif
                            </p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="text-decoration-none">
                            <label class="text-muted small">Pinterest</label>
                            <p class="mb-0">
                                @if(!empty($userData->pintrest))
                                    {{ $userData->pintrest }}
                                @else
                                    -
                                @endif
                            </p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="text-decoration-none">
                            <label class="text-muted small">LinkedIn</label>
                            <p class="mb-0">
                                @if(!empty($userData->linkedin))
                                    {{ $userData->linkedin }}
                                @else
                                    -
                                @endif
                            </p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="text-decoration-none">
                            <label class="text-muted small">TikTok</label>
                            <p class="mb-0">
                                @if(!empty($userData->tiktok))
                                    {{ $userData->tiktok }}
                                @else
                                    -
                                @endif
                            </p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Videos Section -->
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title mb-4">My Videos</h2>
                <div class="row g-4">
                    @foreach (['video', 'video2', 'video3', 'video4'] as $field)
                        @if(!empty($userData->$field))
                        <div class="col-md-6 mb-3">
                            @if (strpos($userData->$field, 'facebook.com') !== false || strpos($userData->$field, 'tiktok.com') !== false || strpos($userData->$field, 'instagram.com') !== false)
                                <div class="ratio p-0">
                            @else
                                <div class="ratio ratio-16x9">
                            @endif
                                {!! getIframeOnVideoUrl($userData->$field, false) !!}
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Work Photos Section -->
        <div class="card">
            <div class="card-body">
                <h2 class="card-title mb-4">My Work Photos</h2>

                @if($userData->media->isNotEmpty())
                @foreach($userData->media->chunk(6) as $chunk)
                <div class="row g-3" style="margin-top: 20px;">
                    @foreach($chunk as $media)
                    <div class="col-md-2" id="{{ $media->id }}">
                        <img src="{{ asset('files/' . $media->media_name) }}"
                            class="img-fluid rounded gallery-img" alt="Work photo">
                            <br>
                            @if(!empty($media->media_title))
                                {{$media->media_title}}
                            @endif
                    </div>
                    @endforeach
                </div>
                @endforeach
                @else
                <p>No media found.</p>
                @endif
            </div>
        </div>

        <!-- My Bussiness Section -->
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title mb-4">My Business Settings</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="sub-heading">Years of business</label>
                            <p class="mb-0">{{ !empty($userData->years_bus) ? $userData->years_bus : '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="sub-heading">Specialities</label>
                            @php
                                $specialities = collect([
                                    $userData->asp ?? null,
                                    $userData->asp2 ?? null,
                                    $userData->asp3 ?? null
                                ])->filter(function ($item) {
                                    return trim($item) !== '';
                                });
                            @endphp
                            <p class="mb-0">
                                {{ $specialities->isEmpty() ? '-' : $specialities->implode(', ') }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="sub-heading">Areas served</label>
                            @php
                                $areasServed = collect([
                                    $userData->tsa ?? null,
                                    $userData->tsa2 ?? null,
                                    $userData->tsa3 ?? null,
                                    $userData->tsa4 ?? null,
                                    $userData->tsa5 ?? null,
                                    $userData->tsa6 ?? null
                                ])->filter(function ($item) {
                                    return trim($item) !== '';
                                });
                            @endphp
                            <p class="mb-0">
                                {{ $areasServed->isEmpty() ? '-' : $areasServed->implode(', ') }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="sub-heading">Accepted Payments</label>
                            <p class="mb-0">
                                {{ collect([
                                    $userData->visa ? 'Visa' : null,
                                    $userData->mastercard ? 'Mastercard' : null,
                                    $userData->zelle ? 'Zelle' : null,
                                    $userData->paypal ? 'PayPal' : null,
                                    $userData->venmo ? 'Venmo' : null,
                                    $userData->cashapp ? 'CashApp' : null,
                                    $userData->cash ? 'Cash' : null,
                                    $userData->checks ? 'Checks' : null,
                                ])->filter(function ($item) {
                                    return trim($item) !== '';
                                })->implode(', ') ?: '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="">
                            <label class="sub-heading">Hours</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Monday</label>
                            <p class="mb-0">{{ $userData->mh ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Tuesday</label>
                            <p class="mb-0">{{ $userData->th ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Wednesday</label>
                            <p class="mb-0">{{ $userData->wh ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Thursday</label>
                            <p class="mb-0">{{ $userData->rh ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Friday</label>
                            <p class="mb-0">{{ $userData->fh ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Saturday</label>
                            <p class="mb-0">{{ $userData->sh ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="text-muted small">Sunday</label>
                            <p class="mb-0">{{ $userData->uh ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-edit-section">

        <form id="profileForm" class="needs-validation" novalidate action="{{ route('ownerProfile.update', $userData->id) }}" method="post" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="user"
            <!-- Basic Info Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">My Basic Info</h2>
                    <div class="alerts-container"></div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name*</label>
                            <input type="text" class="form-control" required placeholder="John" name="first_name" id="first_name" value="{{ $userData->first_name }}" maxlength="10">
                            <div class="invalid-feedback">Please enter a valid first name</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name*</label>
                            <input type="text" class="form-control" required placeholder="Doe" name="last_name" id="last_name" value="{{ $userData->last_name }}" maxlength="10">
                            <div class="invalid-feedback">Please enter a valid last name</div>
                        </div>
                    </div>
                    <h2 class="card-title mb-4">What type of professional are you?</h2>

                    <div class="row g-3">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-control-select" id="select-professional" name="category" required>
                                <option value="" disabled>Select a category</option>
                                @foreach (\App\Constants::PROF_CATEGORY as $key => $value)
                                    <option value="{{ $key }}" {{ $userData->category == $key ? 'selected':'' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please enter a valid category.</div>
                        </div>

                        <div class="col-md-6 mb-3 d-none" id="subcat_wrap">
                            <label for="subcat" class="form-label">Subcategory *</label>
                            <select class="form-control form-control-select" id="subcat" name="subcat" required>
                                <option value="" disabled selected>Subcategory Type</option>
                                @foreach (\App\Constants::PROF_SUBCATEGORIES as $key => $value)
                                    <option value="{{ $key }}" {{ $userData->subcat == $key ? 'selected':'' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please enter a valid sub category.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name *</label>
                            <input type="text" class="form-control limit-20-alpha-numeric" placeholder="Enter Company" name="company" id="company_name" value="{{ $userData->company }}" required maxlength="30">
                            <div class="invalid-feedback">Please enter a valid company name</div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Slogan</label>
                            <input type="text" class="form-control limit100" placeholder="Enter Slogan" name="title" id="title" value="{{ $userData->title }}" maxlength="100" required>
                            <div class="invalid-feedback">Please enter a valid slogan</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Street Number *</label>
                            <input type="text" class="form-control" placeholder="ex: 123" name="street_number" id="street_number" value="{{ $userData->street_num }}" required>
                            <div class="invalid-feedback">Please enter a valid street number</div>

                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Street Name *</label>
                            <input type="text" class="form-control" placeholder="ex: Washington St" name="street_name" id="street_name" value="{{ $userData->street_name }}" required>
                            <div class="invalid-feedback">Please enter a valid street name</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Street Type *</label>
                            <input type="text" class="form-control" placeholder="ex: Avenue" name="street_type" id="street_type" value="{{ $userData->street_type }}" required>
                            <div class="invalid-feedback">Please enter a valid street type</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Unit No.</label>
                            <input type="text" class="form-control" placeholder="Enter Unit No." name="unit_no" id="unit_no" value="{{ $userData->unit_no }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">City *</label>
                            <select class="form-control form-control-select city-select" id="city_select" name="city" required>
                                <option value="">@lang('app.select_a_city')</option>
                                @foreach (\App\City::getAllCities() as $item)
                                    <option 
                                        value="{{ $item->city_name }}" 
                                        data-city="{{ $item->city_name }}" 
                                        data-state="{{ $item->state->state_name ?? '' }}"
                                        @if (
                                            $userData->city == $item->city_name &&
                                            $userData->state == $item->state->state_name
                                        ) selected @endif>
                                        {{ $item->city_name }}, &nbsp;{{ $item->state->state_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please select a valid city</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">State *</label>
                            <select class="form-control form-control-select state-select" id="state_select" name="state" required>
                                <option value="">@lang('app.select_a_state')</option>
                                @foreach (\App\State::getAllStates() as $item)
                                    <option 
                                        value="{{ $item->state_name }}" 
                                        @if ($userData->state == $item->state_name) selected @endif>
                                        {{ $item->state_name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please select a valid state</div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Zip Code *</label>
                            <input type="text" class="form-control" placeholder="Enter Zip Code" name="zip_code" id="zip_code" value="{{ $userData->zip }}" required>
                            <div class="invalid-feedback">Please enter a valid zipcode</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="your.email@example.com" name="email" id="email" value="{{ $userData->email }}" readonly>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Mobile*</label><input type="tel" class="form-control mobile" required
                                pattern="^\+?[\d\s\-\(\)]{10,20}$"
                                placeholder="(+1) 555-123-4567" name="mobile" id="mobile" value="{{ $userData->mobile }}">
                            <div class="invalid-feedback">Please enter a valid phone number (only numbers, +, -, and parentheses allowed)</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Office Phone</label>
                            <input type="tel" class="form-control mobile" placeholder="Enter office phone" name="office_phone" id="office_phone" value="{{ $userData->office }}">
                            {{-- <div class="invalid-feedback">Please enter a valid phone number (only numbers, +, -, and parentheses allowed)</div> --}}
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="website-id" class="form-label">Website</label>
                            <input type="text" class="form-control url-input" id="website-id" name="website" value="{{ $userData->website }}" placeholder="Enter your website URL">
                            <div class="invalid-feedback">Please enter a valid website URL.</div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="4" placeholder="Enter your description here" name="description" id="description">{{ $userData->description }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">My Social Media</h2>
                    <div class="row g-4">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Twitter</label>
                            <input type="text" class="form-control" placeholder="Enter your profile link" name="twitter" id="twitter" value="{{ $userData->twitter }}">
                            <div class="invalid-feedback">Please enter a valid Twitter URL.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Facebook</label>
                            <input type="text" class="form-control" placeholder="Enter your profile link" name="facebook" id="facebook" value="{{ $userData->facebook }}">
                            <div class="invalid-feedback">Please enter a valid Facebook URL.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Instagram</label>
                            <input type="text" class="form-control" placeholder="Enter your profile link" name="instagram" id="instagram" value="{{ $userData->instagram }}">
                            <div class="invalid-feedback">Please enter a valid Instagram URL.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pinterest</label>
                            <input type="text" class="form-control" placeholder="Enter your profile link" name="pintrest" id="pintrest" value="{{ $userData->pintrest }}">
                            <div class="invalid-feedback">Please enter a valid Pinterest URL.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Linkedin</label>
                            <input type="text" class="form-control" placeholder="Enter your profile link" name="linkedin" id="linkedin" value="{{ $userData->linkedin }}">
                            <div class="invalid-feedback">Please enter a valid Linkedin URL.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tiktok</label>
                            <input type="text" class="form-control" placeholder="Enter your profile link" name="tiktok" id="tiktok" value="{{ $userData->tiktok }}">
                            <div class="invalid-feedback">Please enter a valid Tiktok URL.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">
                        Main Video
                    </h2>
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Main Video URL</label>
                            <input type="text" class="form-control" placeholder="Enter your video URL" name="video" id="video" value="{{ $userData->video }}" >
                            <div class="invalid-feedback">Please enter a valid Url</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    
                    <h2 class="card-title mb-4">Helpful Videos</h2>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 1: Title</label>
                            <input type="text" class="form-control" name="video2_title" value="{{ $userData->video2_title }}" placeholder="Enter title your video" maxlength="40">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Url</label>
                            <input type="url" class="form-control" placeholder="Enter your video URL" name="video2" id="video2" value="{{ $userData->video2 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 2: Title</label>
                            <input type="text" class="form-control" name="video3_title" value="{{ $userData->video3_title }}" placeholder="Enter title your video" maxlength="40">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Url</label>
                            <input type="url" class="form-control" placeholder="Enter your video URL" name="video3" id="video3" value="{{ $userData->video3 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 3: Title</label>
                            <input type="text" class="form-control" name="video4_title" value="{{ $userData->video4_title }}" placeholder="Enter title your video" maxlength="40">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Url</label>
                            <input type="url" class="form-control" placeholder="Enter your video URL" name="video4" id="video4" value="{{ $userData->video4 }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Work Photos Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">My Work Photos</h2>
                    <div class="drag-drop-zone" id="dropZone">
                        <p class="mb-0">Drag & Drop here or Browse to upload images</p>
                        <input type="file" id="fileInput" multiple accept="image/*" class="d-none" name="work_photos[]">
                        <button type="button" class="btn btn-secondary mt-2"
                            onclick="document.getElementById('fileInput').click()">Browse</button>
                    </div>
                    <div class="alerts-container mt-3"></div>

                    <div class="uploaded-images mb-3" id="imagePreview">
                        <!-- Images will be added here -->
                    </div>

                    @if($userData->media->isNotEmpty())
                    @foreach($userData->media->chunk(6) as $chunk)
                    <div class="row g-3" style="margin-top: 20px;">
                        @foreach($chunk as $key => $media)
                        <div class="col-md-2 position-relative">
                            <img src="{{ asset('files/' . $media->media_name) }}"
                                class="img-fluid rounded gallery-img already_added" alt="Work photo">
                            <button class="btn btn-danger btn-sm delete-image"
                                data-media-id="{{ $media->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <input type="text" class="form-control" value="{{$media->media_title}}" name="media_title_{{$media->id}}" placeholder="Enter title" maxlength="40">
                            <br/>
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            <!-- My Business Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">My Business Settings</h2>
                    <div class="row g-4">
                        <div class="col-md-6 mb-3">
                            <div class="">
                                <label class="sub-heading">Years of business</label>
                            </div>
                            <input type="text" class="form-control limit-0-99" placeholder="Enter year in business" name="years_bus" id="years_bus" value="{{ $userData->years_bus }}" maxlength="2" inputmode="numeric">
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="">
                                <label class="sub-heading">Specialities</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Speciality 1</label>
                            <input type="text" class="form-control limit50" placeholder="Specialty" name="asp" id="asp" value="{{ $userData->asp }}" maxlength="30">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Speciality 2</label>
                            <input type="text" class="form-control limit50" placeholder="Specialty 2" name="asp2" id="asp2" value="{{ $userData->asp2 }}" maxlength="30">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Speciality 3</label>
                            <input type="text" class="form-control limit50" placeholder="Specialty 3" name="asp3" id="asp3" value="{{ $userData->asp3 }}" maxlength="30">
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="">
                                <label class="sub-heading">Areas served</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 1</label>
                            <input type="text" class="form-control limit100" placeholder="Area served" name="tsa" id="tsa" value="{{ $userData->tsa }}" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 2</label>
                            <input type="text" class="form-control limit100" placeholder="Area served 2" name="tsa2" id="tsa2" value="{{ $userData->tsa2 }}" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 3</label>
                            <input type="text" class="form-control limit100" placeholder="Area served 3" name="tsa3" id="tsa3" value="{{ $userData->tsa3 }}" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 4</label>
                            <input type="text" class="form-control limit100" placeholder="Area served 4" name="tsa4" id="tsa4" value="{{ $userData->tsa4 }}" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 5</label>
                            <input type="text" class="form-control limit100" placeholder="Area served 5" name="tsa5" id="tsa5" value="{{ $userData->tsa5 }}" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 6</label>
                            <input type="text" class="form-control limit100" placeholder="Area served 6" name="tsa6" id="tsa6" value="{{ $userData->tsa6 }}" maxlength="20">
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="">
                                <label class="sub-heading">Accepted Payments</label>
                            </div>

                            <div class="payment-methods mb-3">
                                <div class="payment-option">
                                    <input type="checkbox" id="visa" name="visa" value="1" {{ isset($userData->visa) && $userData->visa == '1' ? 'checked' : '' }}>
                                    <label for="visa">Visa</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="mastercard" name="mastercard" value="1" {{ isset($userData->mastercard) && $userData->mastercard == '1' ? 'checked' : '' }}>
                                    <label for="mastercard">Mastercard</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="zelle" name="zelle" value="1" {{ isset($userData->zelle) && $userData->zelle == '1' ? 'checked' : '' }}>
                                    <label for="zelle">Zelle</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="paypal" name="paypal" value="1" {{ isset($userData->paypal) && $userData->paypal == '1' ? 'checked' : '' }}>
                                    <label for="paypal">PayPal</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="venmo" name="venmo" value="1" {{ isset($userData->venmo) && $userData->venmo == '1' ? 'checked' : '' }}>
                                    <label for="venmo">Venmo</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="cashapp" name="cashapp" value="1" {{ isset($userData->cashapp) && $userData->cashapp == '1' ? 'checked' : '' }}>
                                    <label for="cashapp">CashApp</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="cash" name="cash" value="1" {{ isset($userData->cash) && $userData->cash == '1' ? 'checked' : '' }}>
                                    <label for="cash">Cash</label>
                                </div>

                                <div class="payment-option">
                                    <input type="checkbox" id="checks" name="checks" value="1" {{ isset($userData->checks) && $userData->checks == '1' ? 'checked' : '' }}>
                                    <label for="checks">Checks</label>
                                </div>
                            </div>

                        </div>
                    </div>

                    @php
                        $days = [
                            'Monday'    => 'mh',
                            'Tuesday'   => 'th',
                            'Wednesday' => 'wh',
                            'Thursday'  => 'rh',
                            'Friday'    => 'fh',
                            'Saturday'  => 'sh',
                            'Sunday'    => 'uh',
                        ];
                    @endphp

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="">
                                <label class="sub-heading">Hours</label>
                            </div>
                            <div class="day-selector">
                                @foreach ($days as $dayName => $shortKey)
                                    @php
                                        $existing = $userData->{$shortKey} ?? '';
                                        $hasValue = !empty($existing);
                                    @endphp
                                    <div class="day-option {{ $hasValue ? 'selected' : '' }}" data-day="{{ $dayName }}">
                                        {{ strtoupper(substr($dayName, 0, 1)) }}
                                    </div>
                                @endforeach
                            </div>

                            <div class="hours-selector mt-3">
                                @foreach ($days as $dayName => $shortKey)
                                    @php
                                        $hoursText = $userData->{$shortKey} ?? '';
                                        $fromTime = '';
                                        $toTime = '';

                                        if (!empty($hoursText) && stripos($hoursText, 'TO') !== false) {
                                            [$fromTimeRaw, $toTimeRaw] = explode('TO', $hoursText);
                                            $fromTime = date('H:i', strtotime(trim($fromTimeRaw)));
                                            $toTime = date('H:i', strtotime(trim($toTimeRaw)));
                                        }
                                    @endphp

                                    <div class="day-hours {{ $hoursText ? '' : 'hide' }}" data-day="{{ $dayName }}">
                                        <label style="width:150px">{{ $dayName }}</label>
                                        <input type="time" class="from-hour" name="working_hours[{{ $shortKey }}][from]" value="{{ $fromTime }}">
                                        <span style="margin:0 10px;">To</span>
                                        <input type="time" class="to-hour" name="working_hours[{{ $shortKey }}][to]" value="{{ $toTime }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <input type="hidden" name="profile-type" id="profile-type" value="professional" />

            <button type="button" class="btn btn-lg btn-default btn-cancel">Cancel</button>
            <button type="submit" class="btn btn-lg btn-primary btn-save">Save Changes</button>
        </form>
    </div>

</div>

<!-- Lightbox -->
<div id="lightbox">
    <span class="close-btn">&times;</span>
    <img id="lightbox-img" src="/placeholder.svg" alt="Lightbox image">
</div>

@push('page-js')
    <script>
        $(document).ready(function () {

            $('.day-option').each(function () {
                const day = $(this).data('day');
                const hoursDiv = $('.day-hours[data-day="' + day + '"]');
                const fromVal = hoursDiv.find('.from-hour').val();
                const toVal = hoursDiv.find('.to-hour').val();

                if (fromVal && toVal) {
                    $(this).addClass('selected');
                    hoursDiv.removeClass('hide');
                    hoursDiv.find('.from-hour, .to-hour').prop('disabled', false);
                } else {
                    hoursDiv.addClass('hide');
                    hoursDiv.find('.from-hour, .to-hour').prop('disabled', true);
                }
            });

            $('.day-option').on('click', function () {
                $(this).toggleClass('selected');
                const day = $(this).data('day');
                const hoursDiv = $('.day-hours[data-day="' + day + '"]');
                const fromInput = hoursDiv.find('.from-hour');
                const toInput = hoursDiv.find('.to-hour');

                if ($(this).hasClass('selected')) {
                    hoursDiv.removeClass('hide');
                    fromInput.prop('disabled', false);
                    toInput.prop('disabled', false);

                    if (!fromInput.val()) fromInput.val('09:00');
                    if (!toInput.val()) toInput.val('18:00');
                } else {
                    hoursDiv.addClass('hide');
                    fromInput.prop('disabled', true).val('');
                    toInput.prop('disabled', true).val('');
                }
            });

        });
    </script>

@endpush


<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".city-select").forEach(function (citySelect) {
            citySelect.addEventListener("change", function () {
                const selectedOption = citySelect.options[citySelect.selectedIndex];
                const stateName = selectedOption.getAttribute("data-state");

                const stateSelect = document.querySelector(".state-select");
                if (!stateSelect || !stateName) return;

                for (const option of stateSelect.options) {
                    option.selected = (option.value === stateName);
                }
            });
        });
    });
</script>

@push('page-js')
    <script>
        window.onload = function () {
            const urlParams = new URLSearchParams(window.location.search);
            const successMessage = urlParams.get('successMessage');
            if(successMessage) {
                toastr.success(successMessage);
                window.history.replaceState({}, '', '/new-dashboard/profile');
            }
        };
    </script>
@endpush
