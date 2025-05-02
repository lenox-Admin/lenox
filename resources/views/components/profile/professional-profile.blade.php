<div class="main-content">

    <h1 class="text-center">My Profile</h1>
    <button class="btn btn-lg edit-button editProfileBtn">Edit</button>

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
                            <p class="mb-0">{{ $userData->category ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Company Name</label>
                            <p class="mb-0">{{ $userData->company }}</p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="text-muted small">Slogan</label>
                            <p class="text-muted small mt-2">
                                {{ $userData->title }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Street Number</label>
                            <p class="mb-0">{{ $userData->street_num }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Street Name</label>
                            <p class="mb-0">{{ $userData->street_name }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Street Type</label>
                            <p class="mb-0">{{ $userData->street_type }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Unit Number</label>
                            <p class="mb-0">{{ $userData->unit_no }}</p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">City</label>
                            <p class="mb-0">{{ $userData->city }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">State</label>
                            <p class="mb-0">{{ $userData->state }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Zip</label>
                            <p class="mb-0">{{ $userData->zip }}</p>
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
                            <p class="mb-0">{{ $userData->mobile }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="text-muted small">Office Phone</label>
                            <p class="mb-0">{{ $userData->office }}</p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="text-muted small">Website</label>
                            <p class="mb-0">{{ $userData->website }}</p>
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
                    @if(!empty($userData->video))
                    <div class="col-md-6 mb-3">
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $userData->video }}" allowfullscreen></iframe>
                        </div>
                    </div>
                    @endif
                    @if(!empty($userData->video2))
                    <div class="col-md-6 mb-3">
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $userData->video2 }}" allowfullscreen></iframe>
                        </div>
                    </div>
                    @endif
                    @if(!empty($userData->video3))
                    <div class="col-md-6">
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $userData->video3 }}" allowfullscreen></iframe>
                        </div>
                    </div>
                    @endif
                    @if(!empty($userData->video4))
                    <div class="col-md-6">
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $userData->video4 }}" allowfullscreen></iframe>
                        </div>
                    </div>
                    @endif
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
                            <label class="sub-heading">Years in business</label>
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
                            <p class="mb-0">{{ $userData->mh }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Tuseday</label>
                            <p class="mb-0">{{ $userData->th }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Wendnesday</label>
                            <p class="mb-0">{{ $userData->wh }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Thursday</label>
                            <p class="mb-0">{{ $userData->rh }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Friday</label>
                            <p class="mb-0">{{ $userData->fh }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Saturday</label>
                            <p class="mb-0">{{ $userData->sh }}</p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="text-muted small">Sunday</label>
                            <p class="mb-0">{{ $userData->uh }}</p>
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

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name*</label>
                            <input type="text" class="form-control" required pattern="[A-Za-z ]{2,50}" placeholder="John" name="first_name" id="first_name" value="{{ $userData->first_name }}">
                            <div class="invalid-feedback">Please enter a valid first name (2-50 characters, letters only)</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name*</label>
                            <input type="text" class="form-control" required pattern="[A-Za-z ]{2,50}" placeholder="Doe" name="last_name" id="last_name" value="{{ $userData->last_name }}">
                            <div class="invalid-feedback">Please enter a valid last name (2-50 characters, letters only)</div>
                        </div>
                    </div>
                    <h2 class="card-title mb-4">What type of professional are you?</h2>

                    <div class="row g-3">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-control-select" id="category" name="category">
                                <option value="" disabled>Select a category</option>
                                @foreach (\App\Constants::PROF_CATEGORY as $key => $value)
                                <option value="{{ $key }}" {{ $userData->category == $value ? 'selected':'' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" placeholder="Enter Company" name="company" id="company_name" value="{{ $userData->company }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Slogan</label>
                            <input type="text" class="form-control" placeholder="Enter Slogan" name="title" id="title" value="{{ $userData->title }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Street Number</label>
                            <input type="text" class="form-control" placeholder="ex: 123" name="street_number" id="street_number" value="{{ $userData->street_num }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Street Name</label>
                            <input type="text" class="form-control" placeholder="ex: Washington St" name="street_name" id="street_name" value="{{ $userData->street_name }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Street Type</label>
                            <select class="form-control-select" id="street_type" name="street_type">
                                <option value="">Street Type</option>
                                <option value="Avenue" {{ $userData->street_type == 'Avenue' ? 'selected':'' }}>Avenue</option>
                                <option value="Beach" {{ $userData->street_type == 'Beach' ? 'selected':'' }}>Beach</option>
                                <option value="Bend" {{ $userData->street_type == 'Bend' ? 'selected':'' }}>Bend</option>
                                <option value="Boulevard" {{ $userData->street_type == 'blvd' ? 'selected':'' }}>Boulevard</option>
                                <option value="Circle" {{ $userData->street_type == 'Circle' ? 'selected':'' }}>Circle</option>
                                <option value="Court" {{ $userData->street_type == 'Court' ? 'selected':'' }}>Court</option>
                                <option value="Cove" {{ $userData->street_type == 'Cove' ? 'selected':'' }}>Cove</option>
                                <option value="Crossing" {{ $userData->street_type == 'Crossing' ? 'selected':'' }}>Crossing</option>
                                <option value="Drive" {{ $userData->street_type == 'Drive' ? 'selected':'' }}>Drive</option>
                                <option value="Green" {{ $userData->street_type == 'Green' ? 'selected':'' }}>Green</option>
                                <option value="Highway" {{ $userData->street_type == 'Highway' ? 'selected':'' }}>Highway</option>
                                <option value="Hill" {{ $userData->street_type == 'Hill' ? 'selected':'' }}>Hill</option>
                                <option value="Lane" {{ $userData->street_type == 'Lane' ? 'selected':'' }}>Lane</option>
                                <option value="Meadow" {{ $userData->street_type == 'Meadow' ? 'selected':'' }}>Meadow</option>
                                <option value="Parkway" {{ $userData->street_type == 'Parkway' ? 'selected':'' }}>Parkway</option>
                                <option value="Passage" {{ $userData->street_type == 'Passage' ? 'selected':'' }}>Passage</option>
                                <option value="Path" {{ $userData->street_type == 'Path' ? 'selected':'' }}>Path</option>
                                <option value="Pike" {{ $userData->street_type == 'Pike' ? 'selected':'' }}>Pike</option>
                                <option value="Place" {{ $userData->street_type == 'Place' ? 'selected':'' }}>Place</option>
                                <option value="Point" {{ $userData->street_type == 'Point' ? 'selected':'' }}>Point</option>
                                <option value="Ridge" {{ $userData->street_type == 'Ridge' ? 'selected':'' }}>Ridge</option>
                                <option value="River" {{ $userData->street_type == 'River' ? 'selected':'' }}>River</option>
                                <option value="Road" {{ $userData->street_type == 'Road' ? 'selected':'' }}>Road</option>
                                <option value="Row" {{ $userData->street_type == 'Row' ? 'selected':'' }}>Row</option>
                                <option value="Run" {{ $userData->street_type == 'Run' ? 'selected':'' }}>Run</option>
                                <option value="Shore" {{ $userData->street_type == 'Shore' ? 'selected':'' }}>Shore</option>
                                <option value="Shores" {{ $userData->street_type == 'Shores' ? 'selected':'' }}>Shores</option>
                                <option value="Square" {{ $userData->street_type == 'Square' ? 'selected':'' }}>Square</option>
                                <option value="Street" {{ $userData->street_type == 'Street' ? 'selected':'' }}>Street</option>
                                <option value="Terrace" {{ $userData->street_type == 'Terrace' ? 'selected':'' }}>Terrace</option>
                                <option value="Trail" {{ $userData->street_type == 'Trail' ? 'selected':'' }}>Trail</option>
                                <option value="Turnpike" {{ $userData->street_type == 'Turnpike' ? 'selected':'' }}>Turnpike</option>
                                <option value="View" {{ $userData->street_type == 'View' ? 'selected':'' }}>View</option>
                                <option value="Way" {{ $userData->street_type == 'Way' ? 'selected':'' }}>Way</option>
                                <option value="Wharf" {{ $userData->street_type == 'Wharf' ? 'selected':'' }}>Wharf</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Unit No.</label>
                            <input type="text" class="form-control" placeholder="Enter Unit No." name="unit_no" id="unit_no" value="{{ $userData->unit_no }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">City</label>
                            <select class="form-control-select" id="city_select" name="city">
                                <option value="">@lang('app.select_a_city')</option>
                                <option value="Barrington" {{ $userData->city == 'Barrington' ? 'selected':'' }}>Barrington</option>
                                <option value="Bristol" {{ $userData->city == 'test' ? 'selected':'' }}>Bristol</option>
                                <option value="Burrillville" {{ $userData->city == 'Burrillville' ? 'selected':'' }}>Burrillville</option>
                                <option value="Central Falls" {{ $userData->city == 'Central Falls' ? 'selected':'' }}>Central Falls</option>
                                <option value="Charlestown" {{ $userData->city == 'Charlestown' ? 'selected':'' }}>Charlestown</option>
                                <option value="Coventry" {{ $userData->city == 'Coventry' ? 'selected':'' }}>Coventry</option>
                                <option value="Cranston" {{ $userData->city == 'Cranston' ? 'selected':'' }}>Cranston</option>
                                <option value="Cumberland" {{ $userData->city == 'Cumberland' ? 'selected':'' }}>Cumberland</option>
                                <option value="East Greenwich" {{ $userData->city == 'East Greenwich' ? 'selected':'' }}>East Greenwich</option>
                                <option value="East Providence" {{ $userData->city == 'East Providence' ? 'selected':'' }}>East Providence</option>
                                <option value="Glocester" {{ $userData->city == 'Glocester' ? 'selected':'' }}>Glocester</option>
                                <option value="Hopkinton" {{ $userData->city == 'Hopkinton' ? 'selected':'' }}>Hopkinton</option>
                                <option value="Johnston" {{ $userData->city == 'Johnston' ? 'selected':'' }}>Johnston</option>
                                <option value="Lincoln" {{ $userData->city == 'Lincoln' ? 'selected':'' }}>Lincoln</option>
                                <option value="Middletown" {{ $userData->city == 'Middletown' ? 'selected':'' }}>Middletown</option>
                                <option value="Narragansett" {{ $userData->city == 'Narragansett' ? 'selected':'' }}>Narragansett</option>
                                <option value="Newport" {{ $userData->city == 'Newport' ? 'selected':'' }}>Newport</option>
                                <option value="North Kingstown" {{ $userData->city == 'North Kingstown' ? 'selected':'' }}>North Kingstown</option>
                                <option value="North Providence" {{ $userData->city == 'North Providence' ? 'selected':'' }}>North Providence</option>
                                <option value="North Smithfield" {{ $userData->city == 'North Smithfield' ? 'selected':'' }}>North Smithfield</option>
                                <option value="Pawtucket" {{ $userData->city == 'Pawtucket' ? 'selected':'' }}>Pawtucket</option>
                                <option value="Providence" {{ $userData->city == 'Providence' ? 'selected':'' }}>Providence</option>
                                <option value="Portsmouth" {{ $userData->city == 'Portsmouth' ? 'selected':'' }}>Portsmouth</option>
                                <option value="Richmond" {{ $userData->city == 'Richmond' ? 'selected':'' }}>Richmond</option>
                                <option value="Scituate" {{ $userData->city == 'Scituate' ? 'selected':'' }}>Scituate</option>
                                <option value="Smithfield" {{ $userData->city == 'Smithfield' ? 'selected':'' }}>Smithfield</option>
                                <option value="South Kingstown" {{ $userData->city == 'South Kingstown' ? 'selected':'' }}>South Kingstown</option>
                                <option value="Tiverton" {{ $userData->city == 'Tiverton' ? 'selected':'' }}>Tiverton</option>
                                <option value="Warren" {{ $userData->city == 'Warren' ? 'selected':'' }}>Warren</option>
                                <option value="Warwick" {{ $userData->city == 'Warwick' ? 'selected':'' }}>Warwick</option>
                                <option value="West Warwick" {{ $userData->city == 'West Warwick' ? 'selected':'' }}>West Warwick</option>
                                <option value="Westerly" {{ $userData->city == 'Westerly' ? 'selected':'' }}>Westerly</option>
                                <option value="Woonsocket" {{ $userData->city == 'Woonsocket' ? 'selected':'' }}>Woonsocket</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <select class="form-control-select" id="state_select" name="state">
                                <option value="">@lang('app.select_a_state')</option>
                                <option {{ $userData->state == 'Rhode Island' ? 'selected':'' }}>Rhode Island</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" placeholder="Enter Zip Code" name="zip_code" id="zip_code" value="{{ $userData->zip }}">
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
                            <input type="tel" class="form-control mobile" pattern="^\+?[\d\s\-\(\)]{10,20}$" placeholder="Enter office phone" name="office_phone" id="office_phone" value="{{ $userData->office }}">
                            <div class="invalid-feedback">Please enter a valid phone number (only numbers, +, -, and parentheses allowed)</div>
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
                            <input type="url" class="form-control" placeholder="Enter your profile link" name="twitter" id="twitter" value="{{ $userData->twitter }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Facebook</label>
                            <input type="url" class="form-control" placeholder="Enter your profile link" name="facebook" id="facebook" value="{{ $userData->facebook }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Instagram</label>
                            <input type="url" class="form-control" placeholder="Enter your profile link" name="instagram" id="instagram" value="{{ $userData->instagram }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pinterest</label>
                            <input type="url" class="form-control" placeholder="Enter your profile link" name="pintrest" id="pintrest" value="{{ $userData->pintrest }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Linkedin</label>
                            <input type="url" class="form-control" placeholder="Enter your profile link" name="linkedin" id="linkedin" value="{{ $userData->linkedin }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tiktok</label>
                            <input type="url" class="form-control" placeholder="Enter your profile link" name="tiktok" id="tiktok" value="{{ $userData->tiktok }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Videos Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">My Videos</h2>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 1</label>
                            <input type="url" class="form-control" placeholder="Enter your video URL" name="video" id="video" value="{{ $userData->video }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 2</label>
                            <input type="url" class="form-control" placeholder="Enter your video URL" name="video2" id="video2" value="{{ $userData->video2 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 3</label>
                            <input type="url" class="form-control" placeholder="Enter your video URL" name="video3" id="video3" value="{{ $userData->video3 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Video 4</label>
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
                            <input type="text" class="form-control" value="{{$media->media_title}}" name="media_title_{{$media->id}}" placeholder="Enter title">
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
                                <label class="sub-heading">Years in business</label>
                            </div>
                            <input type="number" class="form-control" placeholder="Enter year in business" name="years_bus" id="years_bus" value="{{ $userData->years_bus }}">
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
                            <input type="text" class="form-control" placeholder="Specialty" name="asp" id="asp" value="{{ $userData->asp }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Speciality 2</label>
                            <input type="text" class="form-control" placeholder="Specialty 2" name="asp2" id="asp2" value="{{ $userData->asp2 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Speciality 3</label>
                            <input type="text" class="form-control" placeholder="Specialty 3" name="asp3" id="asp3" value="{{ $userData->asp3 }}">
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
                            <input type="text" class="form-control" placeholder="Area served" name="tsa" id="tsa" value="{{ $userData->tsa }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 2</label>
                            <input type="text" class="form-control" placeholder="Area served 2" name="tsa2" id="tsa2" value="{{ $userData->tsa2 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 3</label>
                            <input type="text" class="form-control" placeholder="Area served 3" name="tsa3" id="tsa3" value="{{ $userData->tsa3 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 4</label>
                            <input type="text" class="form-control" placeholder="Area served 4" name="tsa4" id="tsa4" value="{{ $userData->tsa4 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 5</label>
                            <input type="text" class="form-control" placeholder="Area served 5" name="tsa5" id="tsa5" value="{{ $userData->tsa5 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area served 6</label>
                            <input type="text" class="form-control" placeholder="Area served 6" name="tsa6" id="tsa6" value="{{ $userData->tsa6 }}">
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

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="">
                                <label class="sub-heading">Hours</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Monday</label>
                            <input type="text" class="form-control" placeholder="Monday Hours" name="mh" id="mh" value="{{ $userData->mh }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tuesday</label>
                            <input type="text" class="form-control" placeholder="Tuesday Hours" name="th" id="th" value="{{ $userData->th }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Wednesday</label>
                            <input type="text" class="form-control" placeholder="Wednesday Hours" name="wh" id="wh" value="{{ $userData->wh }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Thursday</label>
                            <input type="text" class="form-control" placeholder="Thursday Hours" name="rh" id="rh" value="{{ $userData->rh }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Friday</label>
                            <input type="text" class="form-control" placeholder="Friday Hours" name="fh" id="fh" value="{{ $userData->fh }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Saturday</label>
                            <input type="text" class="form-control" placeholder="Saturday Hours" name="sh" id="sh" value="{{ $userData->sh }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sunday</label>
                            <input type="text" class="form-control" placeholder="Sunday Hours" name="uh" id="uh" value="{{ $userData->uh }}">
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

<script>
    window.onload = function () {
        const urlParams = new URLSearchParams(window.location.search);
        const successMessage = urlParams.get('successMessage');

        if (successMessage) {
            const toastHTML = `
                <div id="toast-container" class="toast-top-right">
                    <div class="toast toast-success" aria-live="polite" style="display: block;">
                        <button type="button" class="toast-close-button" role="button" onclick="this.parentElement.remove()">×</button>
                        <div class="toast-title">Success!</div>
                        <div class="toast-message">${decodeURIComponent(successMessage)}</div>
                    </div>
                </div>
            `;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = toastHTML;
            document.body.appendChild(wrapper);

            // Auto-remove toast after 5 seconds
            setTimeout(() => {
                wrapper.remove();
            }, 5000);
        }
    };
</script>