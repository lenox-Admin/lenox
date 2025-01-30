@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">
@endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid">
            <div class="row">
                @include('components.sidebar')
                <div class="main-content pt-3">
                    <form id="changePasswordForm" class="needs-validation" novalidate action="{{ route('new-dashboard.change-password') }}" method="post">
                        @csrf
                        <!-- Basic Info Section -->
                        <div class="card mt-5 mb-4">
                            <div class="card-body">
                                <h2 class="card-title mt-4 mb-6 text-center">Change Password</h2>
                                <div class="row g-3">
                                    <div class="col-sm-6 col-sm-offset-3 col-xs-12">
                                        <div class="col-md-12 mb-5">
                                            <label class="form-label">@lang('app.old_password') *</label>
                                            <input type="password" class="form-control" required placeholder="@lang('app.old_password')" name="old_password" id="old_password" value="">
                                            <div class="invalid-feedback">{{ $errors->first('old_password') }}</div>
                                        </div>
                                        <div class="col-md-12 mb-5">
                                            <label class="form-label">@lang('app.new_password') *</label>
                                            <input type="password" class="form-control" required placeholder="@lang('app.new_password')" name="new_password" id="new_password" value="">
                                            <div class="invalid-feedback">{{ $errors->first('new_password') }}</div>
                                        </div>
                                        <div class="col-md-12 mb-5">
                                            <label class="form-label">@lang('appOLD.confirm_new_password') *</label>
                                            <input type="password" class="form-control" required placeholder="@lang('appOLD.confirm_new_password')" name="new_password_confirmation" id="new_password_confirmation" value="">
                                            <div class="invalid-feedback">{{ $errors->first('new_password_confirmation') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>           
                        <button type="button" onclick="$('form').trigger('reset');" class="btn btn-lg btn-default btn-cancel">Cancel</button>
                        <button type="submit" class="btn btn-lg btn-primary btn-save">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/admin-profile.js') }}"></script>

    <script>
        const form = document.getElementById('changePasswordForm');
        let formHasErrors = false; // Track if the form has errors
        if (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent default form submission

                const formData = new FormData(form); // Collect form data
                const submitButton = form.querySelector('.btn-save');
                submitButton.disabled = true; // Disable submit button to prevent multiple submissions

                // Clear previous error messages
                form.querySelectorAll('.invalid-feedback').forEach((feedback) => {
                    feedback.innerText = '';
                });
                form.querySelectorAll('.form-control').forEach((input) => {
                    input.classList.remove('is-invalid');
                });

                // Send AJAX request
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData,
                })
                .then((response) => {
                    if (!response.ok) {
                        return response.json().then((data) => Promise.reject(data));
                    }
                    return response.json();
                })
                .then((data) => {
                   // Show success message
                    if (data.message) {
                        formHasErrors = false; // Mark form as having errors
                        toastr.success(data.message, 'Success');
                    }
                })
                .catch((error) => {
                    formHasErrors = true; // Mark form as having errors
                    if (error.errors) {
                        // Display validation errors
                        for (const [field, messages] of Object.entries(error.errors)) {
                            const input = document.querySelector(`[name="${field}"]`);
                            if (input) {
                                // Add invalid styles and show error message
                                input.classList.add('is-invalid');
                                const feedback = input.closest('.col-md-12').querySelector('.invalid-feedback');
                                if (feedback) {
                                    feedback.innerText = messages[0]; // Show the first error message
                                    feedback.classList.add('d-block'); // Make it visible
                                }
                            }
                        }
                    } else {
                        // Handle non-validation-related errors
                        toastr.error('An unexpected error occurred. Please try again.', 'Error');
                    }
                })
                .finally(() => {
                    submitButton.disabled = false; // Re-enable submit button
                    if (!formHasErrors) {
                        form.reset(); // Clear form only if it was successfully submitted
                        form.classList.remove('was-validated'); // Reset validation state
                    }
                });
            });
        }

    </script>
@endsection
