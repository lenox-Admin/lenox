
const form = document.getElementById('submitForm');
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
                        const feedback = input.closest('div').querySelector('.invalid-feedback');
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
            if (typeof reloadCaptcha === "function") {
                reloadCaptcha();
            }            
        })
        .finally((success) => {
            submitButton.disabled = false; // Re-enable submit button            
            if (!formHasErrors) {
                form.reset(); // Clear form only if it was successfully submitted
                form.classList.remove('was-validated'); // Reset validation state
                if (typeof reloadCaptcha === "function") {
                    reloadCaptcha();
                }
            }
        });
    });
}