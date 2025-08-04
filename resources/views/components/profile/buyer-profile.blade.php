 <style>
    .profile-images .image-wrapper img{
        border-radius: 0px;
    }
    
 </style>
 
 <div class="main-content">
     <h1 class="text-center">My Profile</h1>
     <button class="btn btn-lg edit-button editProfileBtn">Edit</button>

     <div class="profile-container">
        <div class="profile-images">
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



                     <div class="col-md-6">
                         <div class="mb-3">
                             <label class="text-muted small">Email</label>
                             <p class="mb-0">{{ $userData->email }}</p>
                         </div>
                     </div>
                     <div class="col-md-6">
                         <div class="mb-3">
                             <label class="text-muted small">Mobile</label>
                             <p class="mb-0">{{ $userData->mobile }}</p>
                         </div>
                     </div>
                 </div>
             </div>
         </div>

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
                             <div class="invalid-feedback">Please enter a valid last name (2-50 characters, letters only)</div>

                         </div>
                     </div>
                     <div class="row g-3">
                         <div class="col-md-6 mb-3">
                             <label class="form-label">Email</label>
                             <input type="email" class="form-control" placeholder="your.email@example.com" name="email" id="email" value="{{ $userData->email }}" readonly>
                         </div>
                         <div class="col-md-6 mb-3">
                             <label class="form-label">Mobile*</label>
                             <input type="tel" class="form-control mobile" required pattern="[\d\(\)\+\- ]+" placeholder="(+1) 555-123-4567" name="mobile" id="mobile" value="{{ $userData->mobile }}" readonly>
                             <div class="invalid-feedback">Please enter a valid phone number (only numbers, +, -, and parentheses allowed)</div>
                         </div>
                     </div>
                 </div>
             </div>
             <input type="hidden" name="profile-type" id="profile-type" value="buyer" />

             <button type="button" class="btn btn-lg btn-default btn-cancel">Cancel</button>
             <button type="submit" class="btn btn-lg btn-primary btn-save">Save Changes</button>
         </form>


     </div>

 </div>