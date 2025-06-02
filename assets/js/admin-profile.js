let selectedFiles = [];
let totalFilesUploaded = $(".already_added").length || 0; // Keep track of already uploaded files globally
document.addEventListener('DOMContentLoaded', () => {
    let imageCount = 0; // Start from 0 (since we'll increment before assigning it)
    // Toggle Edit Form
    const toggleEditForm = () => {
        const basicInfo = document.getElementById('basicInfo');
        const editForm = document.getElementById('editForm');

        if (editForm && basicInfo) {
            if (editForm.style.display === 'none' || editForm.style.display === '') {
                editForm.style.display = 'block';
                basicInfo.style.display = 'none';
            } else {
                editForm.style.display = 'none';
                basicInfo.style.display = 'block';
            }
        }
    };

    // jQuery Form Toggle
    $('#editableForm').hide();
    $('#readableForm').show();

    $('.profile-edit-section').hide();
    $('.profile-vew-section').show();

    $('.editProfileBtn').on('click', () => {
        $('#editableForm').show();
        $('#readableForm').hide();
        $('.profile-edit-section').show();
        $('.profile-vew-section').hide();
    });

    $('.btn-cancel').on('click', () => {
        $('#editableForm').hide();
        $('#readableForm').show();
        $('.profile-edit-section').hide();
        $('.profile-vew-section').show();
    });

    // Initialize State Based on Error
    const hasError = $('#hasError').val() === 'true';
    if (hasError) {
        $('#editableForm').show();
        $('#readableForm').hide();
    } else {
        $('#editableForm').hide();
        $('#readableForm').show();
    }

    // Image Preview
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                if (preview) preview.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Lightbox Functionality
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const galleryImages = document.querySelectorAll('.gallery-img');

    galleryImages.forEach(img => {
        img.addEventListener('click', () => {
            if (lightbox && lightboxImg) {
                lightbox.style.display = 'flex';
                lightboxImg.src = img.src;
            }
        });
    });

    document.addEventListener('click', e => {
        if (e.target.matches('#closeBtn')) {
            if (lightbox) lightbox.style.display = 'none';
        }
        if (e.target.matches('#lightbox')) {
            e.target.style.display = 'none';
        }
    });


    // Function to display Bootstrap-styled alert
    function showAlert(message, type) {
        var alertHtml = `
            <div class="alert alert-${type} alert-dismissible" role="alert">
                ${message}
            </div>
        `;
        $('.alerts-container').html(alertHtml);

        // Auto-dismiss alert after 5 seconds
        setTimeout(function () {
            $('.alert').alert('close');
        }, 5000);
    }

    // Drag and Drop Functionality
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const imagePreview = document.getElementById('imagePreview');
    const deleteSelected = document.getElementById('deleteSelected');
    let selectedImages = new Set();

    if (dropZone) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        dropZone.addEventListener('drop', handleDrop, false);
    }

    if (fileInput) {
        fileInput.addEventListener('change', handleFiles, false);
    }

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    function highlight(e) {
        dropZone.classList.add('dragover');
    }

    function unhighlight(e) {
        dropZone.classList.remove('dragover');
    }

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles({ target: { files } });
    }

    /*function handleFiles(e) {
        const files = [...e.target.files];
        files.forEach(file => {
            selectedFiles.push(file);
            previewFile(file); // existing function
        });
    }*/

    function handleFiles(e) {
        const files = [...e.target.files];

        // Calculate the total number of files (already uploaded + new files selected)
        const totalFiles = totalFilesUploaded + files.length;

        // If the total number of files exceeds 20, show an alert and stop the upload
        if (totalFiles > 20) {
            alert('You can only upload up to 20 files in total.');
            return; // Exit the function early to prevent further processing
        }

        // Loop through the selected files and add them to the preview
        files.forEach(file => {
            selectedFiles.push(file);
            previewFile(file); // existing function to preview the file
        });

        // Update the total files count after successfully uploading files
        totalFilesUploaded += files.length;

        // Optionally, update the user with the remaining slots
        const remainingSlots = 20 - totalFilesUploaded;
        console.log(`You can still upload ${remainingSlots} more files.`);
    }



    function previewFile(file) {
        if (!file.type.startsWith('image/')) return;
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

        // Validate file type
        if (!validTypes.includes(file.type)) {
            //alert('Invalid file type. Please upload JPG, JPEG, PNG, or GIF images only.');
            toastr.error('Invalid file type. Please upload JPG, JPEG, PNG, or GIF images only.', 'danger');

            return;
        }

        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            //alert('File size exceeds 2MB. Please select a smaller image.');
            toastr.error('File size exceeds 2MB. Please select a smaller image.', 'danger');

            return;
        }

        const reader = new FileReader();
        reader.readAsDataURL(file);

        reader.onloadend = function () {
            const container = document.createElement('div');
            container.className = 'image-container';

            // Create div for image + delete button
            const imageArea = document.createElement('div');
            imageArea.className = 'image-area';
            imageArea.style.zIndex = '10';
            imageArea.style.position = 'relative';

            const img = document.createElement('img');
            img.src = reader.result;

            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'delete-btn';
            deleteBtn.innerHTML = '&times;';
            deleteBtn.setAttribute('aria-label', 'Delete image');
            deleteBtn.onclick = (e) => {
                e.stopPropagation(); // Prevent event from bubbling up
                e.preventDefault();  // Prevent form submission (if any)
                deleteImage(container , file);

                // After deleting an image, decrement imageCount to maintain continuity
                imageCount--; // Decrement imageCount when an image is deleted
                totalFilesUploaded--;
            };

            imageArea.appendChild(img);
            imageArea.appendChild(deleteBtn);

            // Create div for title input
            const titleBox = document.createElement('div');
            titleBox.className = 'titlebox';
            titleBox.style.zIndex = '20';
            titleBox.style.position = 'relative';

            // Increment imageCount before setting the name
            imageCount++;

            const input = document.createElement('input');
            input.name = 'title_' + imageCount; // Dynamically set name as 'title_1', 'title_2', etc.
            input.className = 'form-control';
            input.placeholder = 'Enter title';
            input.style.marginTop = '10px';

            titleBox.appendChild(input);

            // Now assemble all parts
            container.appendChild(imageArea);
            container.appendChild(titleBox);

            imagePreview.appendChild(container);

            // Add event listener to container for image selection toggle
            container.addEventListener('click', (e) => {
                // Ensure that the click inside input or delete button doesn't trigger toggle
                if (e.target !== input && e.target !== deleteBtn) {
                    toggleImageSelection(container);
                }
            });
        };


    }

    function toggleImageSelection(container) {
        if (event.target.classList.contains('delete-btn')) return;

        container.classList.toggle('selected');
        if (container.classList.contains('selected')) {
            selectedImages.add(container);
        } else {
            selectedImages.delete(container);
        }
        deleteSelected.disabled = selectedImages.size === 0;
    }

    function deleteImage(container , file) {
        // Remove from selectedFiles array if file is provided
        if (file) {
            selectedFiles = selectedFiles.filter(f => !(f.name === file.name && f.size === file.size));
        }
        if (selectedImages.has(container)) {
            selectedImages.delete(container);
            deleteSelected.disabled = selectedImages.size === 0;
        }
        container.remove();
        renumberWorkPhotoTitles();
    }

    function renumberWorkPhotoTitles() {
        const entries = document.querySelectorAll('.titlebox');
        entries.forEach((entry, index) => {
            const titleInput = entry.querySelector('input[name^="title_"]');
            if (titleInput) {
                titleInput.name = `title_${index + 1}`;
            }
        });
    }

    document.addEventListener('click', event => {
        if (event.target.matches('#deleteSelected')) {
            selectedImages.forEach(container => container.remove());
            selectedImages.clear();
            event.target.disabled = true;
        }
    });

    // Form Validation
    const form = document.getElementById('profileForm');
    if (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                const invalidFields = [...form.elements].filter(el => !el.checkValidity());

                invalidFields.forEach(field => {
                    console.warn('Invalid field:', {
                        name: field.name,
                        id: field.id,
                        value: field.value,
                        validationMessage: field.validationMessage
                    });
                });
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    }
});

$(document).ready(function() {

    $(document).on('change', '#select-professional', toggleSubCategoryForProf);
    toggleSubCategoryForProf();

    function toggleSubCategoryForProf() {
        const $subcatWrap = $('#subcat_wrap');
        const $subcatFields = $subcatWrap.find('input, textarea, select');

        if ($('#select-professional').val() == "contractors") {
            $subcatWrap.removeClass('d-none');
            $subcatFields.prop('disabled', false);
        } else {
            $subcatWrap.addClass('d-none');
            $subcatFields.prop('disabled', true);
            $subcatFields.removeClass('is-invalid'); // Optional: reset invalid style if hidden
        }
    }

    // Cropper bindings
    const profileCropperBinding = {
        container: { width: 150, height: 150 },
        viewport: { width: 150, height: 150, type: 'circle' },
    };
    const logoCropperBinding = {
        container: { width: 150, height: 150 },
        viewport: { width: 150, height: 150, type: 'circle' },
        zoom: { max: 3, enable: true },
    };

    let companyLogoCropper, profilePhotoCropper;
    let originalCompanyLogo, originalProfilePhoto;

    function initializeCropper(input, container, cropper) {
        const imageUrl = $(container).data('initial-image'); // Get initial image
        $(container).css('background-image', `url(${imageUrl})`);

        // Store the original image URL for cancellation
        if (container === '#company-logo-cropper-container') {
            originalCompanyLogo = imageUrl;
            cropper = $(container).cropme(logoCropperBinding);
        } else {
            originalProfilePhoto = imageUrl;
            cropper = $(container).cropme(profileCropperBinding);
        }

        $(input).val('');
        $(input).on('change', function(event) {
            const file = event.target.files[0];
            if (file && validateFile(file)) {
                onChangeLoadReader(file, cropper, container);
                $(container).css('background-image', 'none');

                // Show confirm and cancel icons, hide pencil
                $(container).siblings('.edit-icon').addClass('d-none');
                $(container).siblings('.action-icons').removeClass('d-none');
            }
        });

        return cropper;
    }
    initCropperCall();
    function initCropperCall() {
        // Initialize croppers
        companyLogoCropper = initializeCropper('#company-logo-input', '#company-logo-cropper-container', companyLogoCropper);
        profilePhotoCropper = initializeCropper('#profile-photo-input', '#profile-photo-cropper-container', profilePhotoCropper);
    }

    // Validate file
    function validateFile(file) {
        // Check if file exists
        if (!file) {
            toastr.info('No file selected.', 'Warning!');
            return;
        }

        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            toastr.error('File size exceeds 2MB. Please select a smaller image.', 'Error!');
            $(this).val(''); // Reset input field
            return;
        }

        // Validate file type (JPG, JPEG, PNG, GIF)
        var allowedExtensions = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedExtensions.includes(file.type)) {
            toastr.error('Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.', 'Error!');
            $(this).val(''); // Reset input field
            return;
        }
        return true;
    }

    // File reader for Cropme
    function onChangeLoadReader(file, cropper, container) {
        const reader = new FileReader();
        reader.onload = function(event) {
            cropper.cropme('bind', { url: event.target.result });
        };
        reader.readAsDataURL(file);
    }

    // Upload function
    function uploadImage(cropper, imageType, container) {
        cropper.cropme('crop', { type: 'base64', width: 600, height: 600 }).then(image => {
            const formData = new FormData();
            formData.append('image', dataURLtoFile(image, 'cropped-image.png'));
            formData.append('type', imageType);
            // Show loader inside the image-wrapper
            $(container).closest('.image-wrapper').find('.loader').removeClass('d-none');

            $.ajax({
                url: '/new-dashboard/profile/upload-profile-image',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.success) {
                        $(container).css('background-image', `url(${response.image_url})`);
                        $(container).siblings('.action-icons').addClass('d-none');
                        $(container).siblings('.edit-icon').removeClass('d-none');
                    }
                },
                complete: function() {
                    // Hide loader when request completes
                   $(container).closest('.image-wrapper').find('.loader').addClass('d-none');
                }
            });
        });
    }


    $('.delete-image').on('click', function() {
        var mediaId = $(this).data('media-id');
        var imageContainer = $(this).parent();

        if (confirm('Are you sure you want to delete this image?')) {
            $.ajax({
                url: '/new-dashboard/delete-media/' + mediaId,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        imageContainer.remove();
                        $('#' + mediaId).remove();
                        if ($('.gallery-img').length === 0) {
                            $('.row.g-3').html('<p>No media found.</p>');
                        }
                        totalFilesUploaded--;
                    } else {
                        alert('Failed to delete the image. Please try again.');
                    }
                },
                error: function () {
                    alert('An error occurred. Please try again.');
                }
            });
            }
        return false;
    });

    // Convert Base64 to File
    function dataURLtoFile(dataurl, filename) {
        const arr = dataurl.split(',');
        const mime = arr[0].match(/:(.*?);/)[1];
        const bstr = atob(arr[1]);
        let n = bstr.length;
        const u8arr = new Uint8Array(n);
        while (n--) u8arr[n] = bstr.charCodeAt(n);
        return new File([u8arr], filename, { type: mime });
    }

    // Confirm upload
    $('.confirm-icon').on('click', function() {
        const type = $(this).data('type');
        const container = type === 'company-logo' ? '#company-logo-cropper-container' : '#profile-photo-cropper-container';
        const cropper = type === 'company-logo' ? companyLogoCropper : profilePhotoCropper;

        uploadImage(cropper, type, container);
    });

    // Cancel upload
    $('.cancel-icon').on('click', function() {
        const type = $(this).siblings('.confirm-icon').data('type');
        const container = type === 'company-logo' ? '#company-logo-cropper-container' : '#profile-photo-cropper-container';
        const originalImage = type === 'company-logo' ? originalCompanyLogo : originalProfilePhoto;
        const cropper = type === 'company-log' ? companyLogoCropper : profilePhotoCropper;
        cropper.cropme('destroy');
        initCropperCall();
        $(container).css('background-image', `url(${originalImage})`);
        $(container).siblings('.action-icons').addClass('d-none');
        $(container).siblings('.edit-icon').removeClass('d-none');
    });
});

const form = document.getElementById('profileForm');
const companyInput = document.getElementById('company_name');
const fields = ['video2_title', 'video3_title', 'video4_title'];
const limit9digit = document.querySelectorAll('.limit-9-digits');
const limit99 = document.querySelectorAll('.limit-0-99');
const license_number = document.querySelectorAll('.license_number');
const limit50 = document.querySelectorAll('.limit50');
const limit100 = document.querySelectorAll('.limit100');

if (form) {

    function isValidVideoUrl(url) {
        const platforms = {
            youtube: /youtube\.com\/(watch\?v=|embed\/|v\/|shorts\/)|youtu\.be\//,
            vimeo: /vimeo\.com\//,
            dailymotion: /dailymotion\.com\/(video\/|embed\/video\/)|dai\.ly\//,
            facebook: /facebook\.com\/(watch\/?\?v=|.+\/videos\/)|fb\.watch\//
        };

        return Object.values(platforms).some(regex => regex.test(url));
    }
    form.addEventListener('submit', function (event) {
        event.preventDefault(); // prevent default for async base64 handling
        event.stopPropagation();

        const videoInput = document.getElementById('video');
        const url = videoInput.value.trim();

        if (url && !isValidVideoUrl(url)) {
            videoInput.setCustomValidity('Please enter a valid video URL');
            videoInput.classList.add('is-invalid');
            videoInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            videoInput.focus();
        }
        else {
            // Clear validation if empty or valid
            videoInput.setCustomValidity('');
            videoInput.classList.remove('is-invalid');
        }

        const value = companyInput.value.trim();
        const pattern = /^[a-zA-Z0-9 &\-.]{1,100}$/;

        // Clear previous error
        companyInput.setCustomValidity('');
        companyInput.classList.remove('is-invalid');

        // Only validate if input is not empty
        if (value !== "" && !pattern.test(value)) {
            companyInput.setCustomValidity('Please enter a valid company name.');
            companyInput.classList.add('is-invalid');
            companyInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            companyInput.focus();
        }

        fields.forEach(id => {
            const inputList = document.getElementsByName(id);
            const input = inputList[0]; // get the actual input element

            if (!input) return;

            const value = input.value.trim();

            // Clear previous validation
            input.setCustomValidity('');
            input.classList.remove('is-invalid');
            const existingFeedback = input.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }

            if (value !== "" && value.length > 20) {
                input.setCustomValidity('Max 20 characters allowed.');
                input.classList.add('is-invalid');
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                input.focus();
                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.innerText = 'Max 20 characters allowed.';
                input.insertAdjacentElement('afterend', feedback);
            }
        });

        limit9digit.forEach(input => {
            const value = input.value.trim();

            // Reset previous validation state
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            const existingFeedback = input.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }

            // Validate only if not empty
            if (value !== "") {
                const numericValue = value.replace(/,/g, '');
                const isValidNumber = /^\d{1,9}$/.test(numericValue);
                if (!isValidNumber) {
                    input.setCustomValidity('Please enter a number with up to 9 digits.');
                    input.classList.add('is-invalid');

                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    feedback.innerText = 'Please enter a valid number (1–9 digits, max 999,999,999).';
                    input.insertAdjacentElement('afterend', feedback);

                    isValid = false;
                }
            }
        });

        limit99.forEach(input => {
            const value = input.value.trim();

            // Reset previous validation state
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            const existingFeedback = input.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }

            // Validate only if not empty
            if (value !== "") {
                const isNumeric = /^\d{1,2}$/.test(value);
                const numValue = parseInt(value, 10);
                if (!isNumeric || numValue < 0 || numValue > 99) {
                    input.setCustomValidity('Please enter a number between 0 and 99.');
                    input.classList.add('is-invalid');

                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    feedback.innerText = 'Only positive numbers from 0 to 99 are allowed.';
                    input.insertAdjacentElement('afterend', feedback);
                }
            }
        });

        license_number.forEach(input => {
            const value = input.value.trim();

            // Reset previous validation state
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            const existingFeedback = input.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }

            // Validate only if not empty
            if (value !== "" && value.length > 50) {
                input.setCustomValidity('length must be 50 characters or fewer.');
                input.classList.add('is-invalid');

                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.innerText = 'Education must be 50 characters or fewer.';
                input.insertAdjacentElement('afterend', feedback);
            }
        });

        limit50.forEach(input => {
            const value = input.value.trim();

            // Reset previous validation state
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            const existingFeedback = input.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }

            // Validate only if not empty
            if (value !== "" && value.length > 50) {
                input.setCustomValidity('Max 50 characters allowed.');
                input.classList.add('is-invalid');

                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.innerText = 'Max 50 characters allowed.';
                input.insertAdjacentElement('afterend', feedback);
            }
        });

        limit100.forEach(input => {
            const value = input.value.trim();

            // Reset previous validation state
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            const existingFeedback = input.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }

            // Validate only if not empty
            if (value !== "" && value.length > 100) {
                input.setCustomValidity('Max 50 characters allowed.');
                input.classList.add('is-invalid');

                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.innerText = 'Max 50 characters allowed.';
                input.insertAdjacentElement('afterend', feedback);
            }
        });

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        let $description = $('#description');

        if ($description.length > 0) {  // ✅ Only run if element exists in DOM
        let plainText = $description.val().replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ');

        let descriptionEl = $description[0]; // Native DOM element

        if (plainText.length < 1000 || plainText.length > 1500) {
            // Clear any previous feedback
            const existingFeedback = descriptionEl.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
            existingFeedback.remove();
            }

            descriptionEl.setCustomValidity('Please enter a description between 1000 and 1500 characters.');
            descriptionEl.classList.add('is-invalid');

            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.innerText = 'Please enter a description between 1000 and 1500 characters.';
            document.getElementById('cke_description')?.insertAdjacentElement('afterend', feedback);
        } else {
            // Clear errors if input is valid
            descriptionEl.setCustomValidity('');
            descriptionEl.classList.remove('is-invalid');
                const existingFeedback = descriptionEl.nextElementSibling;
                if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }
        }
        }

        // This checks all form elements for HTML5 validation (required, pattern, etc.)
        if (!form.checkValidity()) {
            form.classList.add('was-validated'); // Bootstrap class (optional)
            // Find first invalid element
            const firstInvalid = form.querySelector(':invalid');

            if (firstInvalid) {
                // Scroll to and focus the first invalid input
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
                // You can add specific handling for pattern errors:
                if (firstInvalid.validity.patternMismatch) {
                    firstInvalid.setCustomValidity('Please match the requested format');
                    firstInvalid.reportValidity();
                }
            }
            return; // Stop here if any field is invalid
        }

        // Clean up previously added dynamic hidden inputs
        const oldInputs = form.querySelectorAll('.dynamic-hidden-file');
        oldInputs.forEach(input => input.remove());

        // If no images, submit immediately
        if (selectedFiles.length === 0) {
            // Remove any existing <input name="work_photos[]"> from the form
            const inputsToRemove = form.querySelectorAll('input[name="work_photos[]"]');
            inputsToRemove.forEach(input => input.remove());
            form.submit();
            return;
        }

        // Convert selectedFiles to base64 and append as hidden inputs
        let loaded = 0;
        const formData = new FormData(form); // get all fields

        // Remove default file input if needed (optional)
        formData.delete('work_photos[]');

        // Add only selectedFiles
        selectedFiles.forEach((file, index) => {
            formData.append('work_photos[]', file);
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        // Submit form manually by creating a temporary form
        const tempForm = document.createElement('form');
        tempForm.action = form.action;
        tempForm.method = form.method;
        tempForm.enctype = 'multipart/form-data';
        tempForm.style.display = 'none';

        // Convert FormData to actual inputs
        for (const [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            if (value instanceof File) {
                // For files, use a file input
                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.name = key;
                // Cannot set files directly in JS, skip and rely on server FormData
                continue; // can't append File inputs this way, see below note
            } else {
                input.value = value;
            }
            tempForm.appendChild(input);
        }

        // Unfortunately, you cannot append File objects to a DOM form input directly in JS.
        // So we must fallback to using `fetch` here if files must be submitted.

        // Fallback to fetch
        fetch(form.action, {
            method: form.method,
            body: formData,
        }).then(response => {
            if (response.redirected) {
                window.location.href = response.url; // mimic normal submit
                credentials: 'same-origin' // required for cookies and CSRF
            } else {
                return response.text().then(html => {
                    document.documentElement.innerHTML = html;
                });
            }
        }).catch(err => {
            console.error("Upload failed", err);
            //const errorText = await err?.response?.text?.() || '';
            //console.error("Upload failed", err, errorText);
            //alert("An error occurred while submitting the form.");
        });

        /*selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'work_photos_base64[]';
                hiddenInput.value = e.target.result;
                hiddenInput.classList.add('dynamic-hidden-file');
                form.appendChild(hiddenInput);

                loaded++;
                if (loaded === selectedFiles.length) {
                    form.submit(); // submit after all base64 strings added
                }
            };
            reader.readAsDataURL(file);
        });*/
    });
}


// Open file input when clicking on cropper area
$(document).on('click', '.select-image-btn, .choose-image-btn', function(e) {
    e.preventDefault();
    $(this).next('input').click();
});