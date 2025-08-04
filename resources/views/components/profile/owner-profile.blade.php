<style>
.file-input-container {
    border-radius: 10px;
    border: 1px solid #1c3880;
    height: 4.5rem;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 4px 4px;
    position: relative;
}
.choose-image-btn, .choose-pdf-btn {
    width: 185px;
    height: 36px !important;
    border-radius: 10px 0px 0px 0px;
    border-top: 1px solid rgba(0, 0, 0, 0.3);
    background: rgba(188, 188, 188, 1);
    position: relative;
    z-index: 100000;
    cursor: pointer;
    font-weight: bold;
}
input[type='file'] {
    display: none !important;
}
.file-name {
    margin-left: 10px;
    font-style: italic;
    color: #555;
    white-space: nowrap;
    min-width: 0;
    max-width: calc(100% - 220px);
    overflow: hidden;
    display: block;
    text-overflow: ellipsis;
}
.remove-file-icon {
    color: #a50909;
    margin-left: 10px;
    font-size: 16px;
    display: inline-block;
}
.right-text {
    cursor: pointer;
}
.remove-property-btn {
    color: #385399;
    font-size: 22px;
}

#addMoreProperty {
    background: none;
    border: none;
    color: #385399;
}

.profile-images .image-wrapper img{
    border-radius: 0px;
}
</style>
<div class="main-content">

    <h1 class="text-center">My Profile</h1>
    <button class="btn btn-lg edit-button editProfileBtn">Edit</button>
    <button class="btn btn-lg view-profile-button view-profileBtn">View My Profile</button>
    <a target="_blank" class="btn btn-lg view-profile-button view-profileBtn"
        @if ($userData->is_landlord())
            href="{{ route('owner_ad', $userData->id) }}"
        @else
            href="{{ route('agent_ad', $userData->id) }}"
        @endif >View My Profile
    </a>

    <div class="profile-container">
        <div class="profile-images">
            @if (!$userData->is_landlord())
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
            @endif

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
                <h2 class="card-title mb-4">
                    @if (!$userData->is_landlord())
                        Real Estate Agent Information
                    @else
                        Owner/Landlord Information
                    @endif
                </h2>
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
                    @if (!$userData->is_landlord())
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Company Name</label>
                                <p class="mb-0">{{ $userData->company }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Title</label>
                            <p class="text-muted small mt-2">
                                @if ($userData->title)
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
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Email</label>
                            <p class="mb-0">
                                @if ($userData->email)
                                    {{ $userData->email }}
                                @else
                                    -
                                @endif
                            </p>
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
                            <label class="text-muted small">{{ ($userData->is_landlord()) ? 'Secondary No.': 'Office Phone'}}</label>
                            <p class="mb-0">
                                @if ($userData->office)
                                    {{ $userData->office }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="col-md-3">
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
                <h2 class="card-title mb-4">
                    @if (!$userData->is_landlord())
                        Main Video
                    @else
                        Optional Video
                    @endif
                </h2>
                <div class="row g-4">
                    @if(!empty($userData->video))
                    <div class="col-md-6 mb-3">
                        @if (strpos($userData->video, 'facebook.com') !== false || strpos($userData->video, 'tiktok.com') !== false || strpos($userData->video, 'instagram.com') !== false )
                            <div class="ratio p-0">
                                {{-- @php dd(1); @endphp --}}
                        @else
                            <div class="ratio ratio-16x9">
                                {{-- @php dd($userData->video); @endphp --}}
                        @endif
                            {!! getIframeOnVideoUrl($userData->video, false) !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if (!$userData->is_landlord())
            <!-- Videos Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">
                        Helpful Tip Videos
                    </h2>
                    <div class="row g-4">
                        @foreach (['video2', 'video3', 'video4'] as $field)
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
                    <h2 class="card-title mb-4">Sold Properties</h2>
                    @php
                         $hasProperty = false;
                    @endphp
                    @foreach (range(0,8) as $key)
                        @php
                            $index = $key + 1;
                            $field = $key === 0 ? 'agent_addy' : "agent_addy$index";
                            $soldField = $key === 0 ? 'agent_sold' : "agent_sold$index";
                            $repField = $key === 0 ? 'agent_rep' : "agent_rep$index";

                            $mediaItem = $userData->media->where("img$index", 1)->first();
                            $imagePath = $mediaItem && file_exists(public_path('files/' . $mediaItem->media_name))
                                            ? asset('files/' . $mediaItem->media_name)
                                            : asset('uploads/placeholder.png');

                            $address = $userData->$field ?? null;
                            $rep = $userData->$repField ?? null;
                            $sold = $userData->$soldField ?? null;
                        @endphp

                        @if ($mediaItem || $address || $rep || $sold)
                            @php
                                $hasProperty = true;
                            @endphp
                            <div class="col-md-2 equal-height" style="margin:0 15px 30px;">
                                <img src="{{ $imagePath }}" style="height: 180px" class="img-fluid rounded gallery-img" alt="Work photo">
                                <p style="font-weight: 400; min-height:58px;">
                                    Address:
                                    @if (!empty($address))
                                        {{ $address }}
                                    @endif
                                </p>

                                <p><strong>Rep:
                                    @if (!empty($rep))
                                        {{ $rep }}
                                    @endif
                                </strong></p>

                                <p style="font-weight: 400;">
                                    Price:
                                    @if (!empty($sold))
                                        ${{ number_format($sold) }}
                                    @endif
                                </p>
                            </div>
                        @endif
                    @endforeach
                    @if (!$hasProperty)
                        <p>No properties found.</p>
                    @endif
                </div>
            </div>

            <!-- Areas of expertise Section -->
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title mb-4">Areas of expertise</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="sub-heading">Years of business</label>
                                <p class="mb-0">{{ !empty($userData->years_bus) ? $userData->years_bus : '-' }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="sub-heading">License Number</label>
                                <p class="mb-0">{{ !empty($userData->license_number) ? $userData->license_number : '-' }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="sub-heading">Education</label>
                                @php
                                    $education = collect([
                                        $userData->education ?? null,
                                        $userData->education2 ?? null,
                                        $userData->education3 ?? null
                                    ])->filter(function ($item) {
                                        return trim($item) !== '';
                                    });
                                @endphp
                                <p class="mb-0">
                                    {{ $education->isEmpty() ? '-' : $education->implode(', ') }}
                                </p>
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
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="profile-edit-section">

        <form id="profileForm" class="needs-validation" novalidate action="{{ route('ownerProfile.update', $userData->id) }}" method="post" enctype="multipart/form-data">
            @csrf

            <!-- Basic Info Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">My Basic Info</h2>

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
                    <div class="row g-3">
                        @if (!$userData->is_landlord())
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Name *</label>
                                <input type="text" class="form-control limit-20-alpha-numeric" placeholder="Enter Company" name="company" id="company_name" value="{{ $userData->company }}" maxlength="20" required>
                                <div class="invalid-feedback">Please enter a valid company name</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" placeholder="Enter Title" name="title" id="title" value="{{ $userData->title }}" maxlength="100" maxlength="100">
                                <div class="invalid-feedback">Please enter a valid Title</div>
                            </div>
                        @else
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" placeholder="Enter Title" name="title" id="title-1" value="{{ $userData->title }}" maxlength="100">
                            </div>
                        @endif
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
                            <label class="form-label">Street Type</label>
                            <input type="text" class="form-control" placeholder="ex: Avenue" name="street_type" id="street_type" value="{{ $userData->street_type }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Unit No.</label>
                            <input type="text" class="form-control" placeholder="Enter Unit No." name="unit_no" id="unit_no" value="{{ $userData->unit_no }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">City *</label>
                            <select class="form-control-select city-select" id="city_select" name="city" required>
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
                            <select class="form-control-select state-select" id="state_select" name="state" required>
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
                            <label class="form-label">Mobile*</label>
                            <input type="tel" class="form-control mobile" required pattern="[\d\(\)\+\- ]+" placeholder="(+1) 555-123-4567" name="mobile" id="mobile" value="{{ $userData->mobile }}" readonly>
                            <div class="invalid-feedback">Please enter a valid phone number (only numbers, +, -, and parentheses allowed)</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ ($userData->is_landlord()) ? 'Secondary No.': 'Office Phone'}}</label>
                            <input type="tel" class="form-control mobile" pattern="[\d\(\)\+\- ]+" placeholder="Enter phone number" name="office_phone" id="office_phone" value="{{ $userData->office }}">
                            <div class="invalid-feedback">Please enter a valid phone number (only numbers, +, -, and parentheses allowed)</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="website-id" class="form-label">Website</label>
                            <input type="text" class="form-control url-input" id="website-id" name="website" value="{{ $userData->website }}" placeholder="Enter your website URL">
                            <div class="invalid-feedback">Please enter a valid website URL.</div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" placeholder="Enter your description here" name="description" id="description">{{ $userData->description }}</textarea>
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
                            <label class="form-label">Pintrest</label>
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

            <!-- Videos Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">
                        @if (!$userData->is_landlord())
                            Video
                        @else
                            Optional Video
                        @endif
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

            @if (!$userData->is_landlord())
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="card-title mb-4">Helpful Tip Videos</h2>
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
                        @if($userData->is_agent())
                            <h2 class="card-title mb-4">Sold Properties</h2>
                        @else
                            <h2 class="card-title mb-4">My Work Photos</h2>
                            <div class="drag-drop-zone" id="dropZone">
                                <p class="mb-0">Drag & Drop here or Browse to upload images</p>
                                <input type="file" id="fileInput" multiple accept="image/*" class="d-none" name="work_photos[]">
                                <button type="button" class="btn btn-secondary mt-2"
                                    onclick="document.getElementById('fileInput').click()">Browse</button>
                            </div>
                        @endif
                        <div class="alerts-container mt-3"></div>

                        <div class="uploaded-images mb-3" id="imagePreview">
                            <!-- Images will be added here -->
                        </div>

                        @if($userData->is_agent())
                            @foreach (range(0,8) as $key)
                                @php
                                    $index = $key + 1;
                                    $field = $key === 0 ? 'agent_addy' : "agent_addy$index";
                                    $value = $userData->$field ?? null;

                                    $soldField = $key === 0 ? 'agent_sold' : "agent_sold$index";
                                    $soldValue = $userData->$soldField ?? null;

                                    $repField = $key === 0 ? 'agent_rep' : "agent_rep$index";
                                    $repFieldValue = $userData->$repField ?? null;

                                    $media = $userData->media->where("img$index", 1)->first();
                                    $image = ($media) ? asset('files/' . $media->media_name) : null;
                                @endphp

                                @if (!empty($value) || !empty($soldValue) || !empty($repFieldValue) || !empty($image) || $loop->first)
                                    <div class="row">
                                        <div class="property-container">
                                            <div class="addProperty" data-property-index="{{ $index }}">
                                                <div class="col-sm-12">
                                                    <div class="header-row d-flex justify-content-between">
                                                        <h4 class="left-text">Property {{$key + 1}}</h4>
                                                        @if (!$loop->first)
                                                            <div class="right-text remove-property-btn delete-property">
                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="address-input-1" class="form-label">Address</label>
                                                        <input type="text" class="form-control autocomplete" data="{{ $field }}" value="{{ $value }}" id="address-input-{{$index}}" name="property[{{$key}}][address]" placeholder="Please enter the street number, street, town, state, and zip code.">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="selling-input-1" class="form-label">Selling Price</label>
                                                        <input type="text" data-type="number" value="{{ $soldValue }}" class="form-control limit-9-digits" id="selling-input-{{$key + 1}}" name="property[{{$key}}][selling_price]" placeholder="Your selling price in dollars" maxlength="13">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-md-6 d-flex justify-content-center position-relative" style="flex-direction:column">
                                                    <div class="image-preview-wrapper" style="position:relative; margin: 0 auto 10px;">
                                                        <img id="image-preview-{{ $key }}"
                                                             src="{{ $image ?? asset('uploads/placeholder.png') }}"
                                                             class="w-100 img-fluid rounded gallery-img"
                                                             alt="Work photo"
                                                             style="width: 200px;">

                                                        @if (!empty($image))
                                                            <button style="position:absolute; top:10px; right:10px; font-size:14px;" class="btn btn-danger btn-sm delete-image-icon">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        @endif
                                                    </div>

                                                    <label class="d-flex justify-content-center" for="image-input-{{ $index }}">
                                                        <button type="button" class="btn btn-lg select-image-btn">Select Image</button>
                                                        <input type="file"
                                                            id="image-input-{{ $index }}"
                                                            class="hidden-file-input"
                                                            name="property[{{ $key }}][image]"
                                                            data-preview-id="image-preview-{{ $key }}"
                                                            data-delete-flag-name="property[{{ $key }}][delete_image]"
                                                            accept="image/*"
                                                            style="display:none;">
                                                    </label>

                                                    <!-- Hidden input for delete flag -->
                                                    <input type="hidden" name="property[{{ $key }}][delete_image]" value="0">
                                                </div>

                                                <div class="col-sm-6">
                                                    <div>
                                                        <label class="d-block">Who did you represent?</label>
                                                    </div>
                                                    <div class="form-group mt-4 mb-0 d-flex">
                                                        <div class="radio-inline custom-radio">
                                                            <label>
                                                                <input type="radio" name="property[{{$key}}][representation]" value="buyer" {{ $repFieldValue === 'buyer' ? 'checked' : '' }}>
                                                                Buyer
                                                            </label>
                                                        </div>
                                                        <div class="radio-inline custom-radio">
                                                            <label>
                                                                <input type="radio" name="property[{{$key}}][representation]" value="seller" {{ $repFieldValue === 'seller' ? 'checked' : '' }}>
                                                                Seller
                                                            </label>
                                                        </div>
                                                        <div class="radio-inline custom-radio">
                                                            <label>
                                                                <input type="radio" name="property[{{$key}}][representation]" value="Buyer & Seller" {{ $repFieldValue === 'Buyer & Seller' ? 'checked' : '' }}>
                                                                Both
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                            <div id="appendPropertyHere"></div>
                            <div class="col-sm-12">
                                <div class="form-group add-more">
                                    <div class="header-row text-right">
                                        <button style="border:none; " id="addMoreProperty">+ Add another property</button>
                                    </div>
                                </div>
                            </div>
                        @elseif($userData->media->isNotEmpty())
                            @foreach($userData->media->chunk(6) as $chunk)
                                <div class="row g-3">
                                    @foreach($chunk as $key => $media)
                                        <div class="col-md-2 position-relative">
                                            <img src="{{ asset('files/' . $media->media_name) }}"
                                                class="img-fluid rounded gallery-img" alt="Work photo">
                                            <button class="btn btn-danger btn-sm delete-image"
                                                data-media-id="{{ $media->id }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Areas of expertise Section -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="card-title mb-4">Areas of expertise</h2>
                        <div class="alerts-container mt-3"></div>
                        <div class="row g-4">
                            <div class="col-md-6 mb-3">
                                <div class="">
                                    <label class="sub-heading">Years of business</label>
                                </div>
                                <input type="text" class="form-control limit-0-99" placeholder="Enter year in business" name="years_bus" id="years_bus" value="{{ $userData->years_bus }}" maxlength="2" inputmode="numeric">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="">
                                    <label class="sub-heading">License Number</label>
                                </div>
                                <input type="text" class="form-control limit-license" placeholder="Enter License Number" name="license_number" id="license_number" value="{{ $userData->license_number }}" maxlength="20">
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-12">
                                <div class="">
                                    <label class="sub-heading">Educations</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Education 1</label>
                                <input type="text" class="form-control limit50" placeholder="Education" name="education" id="education" value="{{ $userData->education }}" maxlength="50">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Education 2</label>
                                <input type="text" class="form-control limit50" placeholder="Education 2" name="education2" id="education2" value="{{ $userData->education2 }}" maxlength="50">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Education 3</label>
                                <input type="text" class="form-control limit50" placeholder="Education 3" name="education3" id="education3" value="{{ $userData->education3 }}" maxlength="50">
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
                    </div>
                </div>
            @endif

            <input type="hidden" name="profile-type" id="profile-type" value="owner" />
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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".city-select").forEach(function (citySelect) {
            citySelect.addEventListener("change", function () {
                const selectedOption = citySelect.options[citySelect.selectedIndex];
                const stateName = selectedOption.getAttribute("data-state");

                const stateSelect = document.querySelector(".state-select");
                if (!stateSelect || !stateName) return;

                for (const option of stateSelect.options) {
                    option.selected = option.value === stateName;
                }
            });
        });
    });
</script>
