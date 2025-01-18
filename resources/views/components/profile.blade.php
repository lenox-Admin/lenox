 <div class="container" id="readableForm">
     <div style="display: flex;justify-content: end; align-items: center;">
         <button class="editProfileBtn edit-icon ">Edit</button>
     </div>
     <h1>My Profile</h1>

     <div class="profile-photo-container">
         <div class="profile-photo">
             <img src="{{ $userData->photo ? asset('uploads/avatar/' . $userData->photo) : 	'http://laravel-app.local/assets/images/profile-avatar.svg' }}" alt="Profile photo">
             <!-- <div class="edit-icon">
                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                     <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                 </svg>
             </div> -->
         </div>
         <p class="profile-photo-text">Your Profile Photo</p>
     </div>

     <div class="form-container">
         <h2 class="section-title">My Basic Info</h2>
         <form>
             <div class="form-grid">
                 <div class="form-group">
                     <label>First Name</label>
                     <h4>{{ $userData->first_name }}</h4>
                 </div>
                 <div class="form-group">
                     <label>Last Name</label>
                     <h4>{{ $userData->last_name }}</h4>
                 </div>
                 <div class="form-group">
                     <label>Email *</label>
                     <h4>{{ $userData->email }}</h4>
                 </div>
                 <div class="form-group">
                     <label>Mobile *</label>
                     <h4>{{ $userData->mobile }}</h4>
                 </div>
             </div>
         </form>
     </div>
 </div>

 <div class="container" id="editableForm">
     <form action="{{ route('profile.update', $userData->id) }}" method="post" enctype="multipart/form-data">
         @csrf
         <h1>My Profile</h1>

         <div class="profile-photo-container">
             <div class="profile-photo">
                 <img id="preview" src="{{ $userData->photo ? asset('uploads/avatar/' . $userData->photo) : 	'http://laravel-app.local/assets/images/profile-avatar.svg' }}" alt="Profile photo">
             </div>
             <label for="profileImage" class="select-image">Upload Image</label>
             <input type="file" id="profileImage" onchange="previewImage(event)" name="image" accept="image/*">
         </div>

         <div class="form-container">
             <h2 class="section-title">My Basic Info</h2>


             <div class="form-grid">
                 <div class="form-group">
                     <label for="firstName">First Name</label>
                     <input type="text" id="firstName" placeholder="Enter first name" name="firstName" value="{{ old('first_name', $userData->first_name) }}">
                     @error('firstName')
                     <div class="text-danger">{{ $message }}</div>
                     @enderror
                 </div>
                 <div class="form-group">
                     <label for="lastName">Last Name</label>
                     <input type="text" id="lastName" placeholder="Enter last name" name="lastName" value="{{ old('last_name', $userData->last_name) }}">
                     @error('lastName')
                     <div class="text-danger">{{ $message }}</div>
                     @enderror
                 </div>
                 <div class="form-group">
                     <label for="email">Email *</label>
                     <input type="email" id="email" name="email"  value="{{ old('email', $userData->email) }}" readonly>
                     @error('email')
                     <div class="text-danger">{{ $message }}</div>
                     @enderror
                 </div>
                 <div class="form-group">
                     <label for="mobile">Mobile *</label>
                     <input type="tel" id="mobile" name="mobile" placeholder="ex.(+91) 9455516234" value="{{ old('mobile', $userData->mobile) }}">
                     @error('mobile')
                     <div class="text-danger">{{ $message }}</div>
                     @enderror
                 </div>
             </div>


         </div>
         <div class="button-container">
             <button type="button" class="btn btn-cancel">Cancel</button>
             <button type="submit" class="btn btn-save">Save Changes</button>
         </div>
     </form>
 </div>