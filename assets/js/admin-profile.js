let selectedFiles = [];
let totalFilesUploaded = $(".already_added").length || 0; // Keep track of already uploaded files globally
let imageSequence = totalFilesUploaded + 1;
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

    function handleFiles(e) {
        handleFileList(e.target.files);
        fileInput.value = ""; // Clear to allow re-uploading same file
    }

    function handleFileList(files) {
        const alertsContainer = document.querySelector('.alerts-container');
        if (alertsContainer) alertsContainer.innerHTML = '';

        for (let i = 0; i < files.length; i++) {
            const file = files[i];

            if ((selectedFiles.length + totalFilesUploaded) >= 20) {
                showAlert('You can upload a maximum of 20 images.', 'danger');
                break;
            }

            if (!file.type.startsWith('image/')) {
                toastr.error(`${file.name} is not a valid image file.`);
                continue;
            }

            if (file.size > 2 * 1024 * 1024) {
                toastr.error(`${file.name} exceeds the 2MB size limit.`);
                continue;
            }

            // Check against selectedFiles[] (newly added in this session)
            const isDuplicateInSelected = selectedFiles.some(f =>
                f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
            );

            // Check against already uploaded files in DOM
            const isDuplicateInUploaded = [...document.querySelectorAll('.already_added')].some(img => {
                const srcParts = img.src.split('/');
                const uploadedFileName = decodeURIComponent(srcParts[srcParts.length - 1]);
                return uploadedFileName === file.name;
            });

            if (isDuplicateInSelected || isDuplicateInUploaded) {
                toastr.error(`${file.name} is already added.`);
                continue;
            }

            selectedFiles.push(file);
            previewFile(file);
        }
    }

    // Utility to show alerts
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type}`;
        alertDiv.innerText = message;
        const container = document.querySelector('.alerts-container');
        if (container) container.appendChild(alertDiv);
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

    const form = document.getElementById('profileForm');

    if (form) {
        form.addEventListener('submit', function (event) {
            // ✅ Sync selectedFiles[] to fileInput.files
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            fileInput.files = dt.files;

            // ✅ Perform built-in validation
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

    console.log(originalCompanyLogo, companyLogoCropper);

    $('.cancel-icon').on('click', function () {
        const type = $(this).siblings('.confirm-icon').data('type');
        const containerSelector = type === 'company-logo' ? '#company-logo-cropper-container' : '#profile-photo-cropper-container';
        const originalImage = type === 'company-logo' ? originalCompanyLogo : originalProfilePhoto;
        const wrapper = $(containerSelector);

        const cropper = type === 'company-logo' ? companyLogoCropper : profilePhotoCropper;

        // Properly destroy cropme
        if (cropper && typeof cropper.cropme === 'function') {
            cropper.cropme('destroy');

            // Remove wrapper div added by cropme to avoid "already initialized" error
            const newContainer = $('<div>')
                .attr('id', wrapper.attr('id'))
                .addClass('cropme-container')
                .attr('data-initial-image', originalImage);

            wrapper.replaceWith(newContainer); // Replace old DOM structure
        }

        // Re-init only the one we canceled
        if (type === 'company-logo') {
            companyLogoCropper = initializeCropper('#company-logo-input', '#company-logo-cropper-container');
        } else {
            profilePhotoCropper = initializeCropper('#profile-photo-input', '#profile-photo-cropper-container');
        }

        // UI Reset
        $(containerSelector).siblings('.action-icons').addClass('d-none');
        $(containerSelector).siblings('.edit-icon').removeClass('d-none');
    });


});


document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById('profileForm');
    if (!form) return;

    const companyInput = document.getElementById('company_name');
    const fields = ['video2_title', 'video3_title', 'video4_title'];
    const limit9digit = document.querySelectorAll('.limit-9-digits');
    const limit99 = document.querySelectorAll('.limit-0-99');
    const license_number = document.querySelectorAll('.license_number');
    const limit50 = document.querySelectorAll('.limit50');
    const limit100 = document.querySelectorAll('.limit100');
    const selectedFiles = []; // Assumes you're managing this elsewhere

    // function isValidVideoUrl(url) {
    //     const platforms = {
    //         youtube: /youtube\.com\/(watch\?v=|embed\/|v\/|shorts\/)|youtu\.be\//,
    //         vimeo: /vimeo\.com\//,
    //         dailymotion: /dailymotion\.com\/(video\/|embed\/video\/)|dai\.ly\//,
    //         facebook: /facebook\.com\/(watch\/?\?v=|.+\/videos\/)|fb\.watch\//
    //     };
    //     return Object.values(platforms).some(regex => regex.test(url));
    // }

    function isValidVideoUrl(url) {
        const platforms = {
            youtube: /(?:youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/)|youtu\.be\/)/,
            vimeo: /vimeo\.com\//,
            dailymotion: /(?:dailymotion\.com\/(?:video\/|embed\/video\/)|dai\.ly\/)/,
            facebook: /(?:facebook\.com\/(?:watch\/?\?v=|.+\/videos\/)|fb\.watch\/)/,
            instagram: /(?:instagram\.com\/(?:reel|tv|p)\/)/,
            twitter: /(?:twitter\.com\/\w+\/status\/)/,
            tiktok: /(?:tiktok\.com\/@[\w.-]+\/video\/)/
        };
        return Object.values(platforms).some(regex => regex.test(url));
    }


    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        event.stopPropagation();

        let isValid = true;

        const firstNameInput = document.getElementById('first_name');
        const lastNameInput = document.getElementById('last_name');
        const firstName = firstNameInput ? firstNameInput.value.trim() : '';
        const lastName = lastNameInput ? lastNameInput.value.trim() : '';
        const fullNameLength = (firstName + lastName).length;

        if (fullNameLength > 20) {
            const errorMessage = 'Combined First and Last Name should not exceed 20 characters.';
            
            if (firstNameInput) {
                firstNameInput.setCustomValidity(errorMessage);
                firstNameInput.classList.add('is-invalid');
                // Update or create the error message element
                let feedback = firstNameInput.nextElementSibling;
                if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                    feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    firstNameInput.parentNode.insertBefore(feedback, firstNameInput.nextSibling);
                }
                feedback.textContent = errorMessage;
            }
            
            if (lastNameInput) {
                lastNameInput.classList.add('is-invalid');
                // Optional: Add empty error message to last name to highlight it too
                let feedback = lastNameInput.nextElementSibling;
                if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                    feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    lastNameInput.parentNode.insertBefore(feedback, lastNameInput.nextSibling);
                }
            }
            
            isValid = false;
            // Scroll to the first name field to show the error
            firstNameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            // Clear the errors if validation passes
            if (firstNameInput) {
                firstNameInput.setCustomValidity('');
                firstNameInput.classList.remove('is-invalid');
                const feedback = firstNameInput.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = 'Please enter a valid first name'; // Reset to original message
                }
            }
            if (lastNameInput) {
                lastNameInput.classList.remove('is-invalid');
            }
        }

        const videoInput = document.getElementById('video');
        if (videoInput) {
            const url = videoInput.value.trim();
            if (url && !isValidVideoUrl(url)) {
                videoInput.setCustomValidity('Please enter a valid video URL');
                videoInput.classList.add('is-invalid');
                videoInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                videoInput.focus();
                isValid = false;
            } else {
                videoInput.setCustomValidity('');
                videoInput.classList.remove('is-invalid');
            }
        }

        if (companyInput) {
            const value = companyInput.value.trim();
            const pattern = /^.{1,30}$/; // Allows any character, length between 1 and 100
            companyInput.setCustomValidity('');
            companyInput.classList.remove('is-invalid');
            if (value && !pattern.test(value)) {
                companyInput.setCustomValidity('Please enter a valid company name.');
                companyInput.classList.add('is-invalid');
                companyInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                companyInput.focus();
                isValid = false;
            }
        }

        fields.forEach(id => {
            const input = document.getElementsByName(id)[0];
            if (!input) return;
            const value = input.value.trim();
            input.setCustomValidity('');
            input.classList.remove('is-invalid');
            input.nextElementSibling?.classList?.contains('invalid-feedback') && input.nextElementSibling.remove();

            // Removed the 20 character validation block
        });

        const validateLengthInputs = (inputs, maxLength, message) => {
            inputs.forEach(input => {
                const value = input.value.trim();
                input.setCustomValidity('');
                input.classList.remove('is-invalid');
                input.nextElementSibling?.classList?.contains('invalid-feedback') && input.nextElementSibling.remove();

                if (value && value.length > maxLength) {
                    input.setCustomValidity(message);
                    input.classList.add('is-invalid');
                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    feedback.innerText = message;
                    input.insertAdjacentElement('afterend', feedback);
                    isValid = false;
                }
            });
        };

        validateLengthInputs(limit9digit, 9, 'Please enter a number with up to 9 digits.');
        validateLengthInputs(limit50, 50, 'Max 50 characters allowed.');
        validateLengthInputs(limit100, 100, 'Max 100 characters allowed.');
        validateLengthInputs(license_number, 50, 'Education must be 50 characters or fewer.');

        limit99.forEach(input => {
            let isValid = true;
            const rawValue = input.value.trim();
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            // Remove existing error message if any
            if (input.nextElementSibling && input.nextElementSibling.classList.contains('invalid-feedback')) {
                input.nextElementSibling.remove();
            }

            // Skip empty values — it's optional
            if (rawValue === '') return;

            const number = parseInt(rawValue, 10);
            const isValidFormat = /^\d{1,2}$/.test(rawValue) && number >= 1 && number <= 99;

            if (!isValidFormat) {
                input.setCustomValidity('Enter a number between 1 and 99.');
                input.classList.add('is-invalid');

                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.innerText = 'Enter a number between 1 and 99.';
                input.insertAdjacentElement('afterend', feedback);

                isValid = false;
            }
        });

        if (!isValid) {
            showAlert('Please correct the highlighted errors.', 'danger');
            return;
        }

        for (let instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        const $description = $('#description');
        if ($description.length > 0) {
            const plainText = $description.val().replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
            const descriptionEl = $description[0];
            const feedbackId = 'desc-feedback';
            document.getElementById(feedbackId)?.remove();

            // if (plainText.length < 100 || plainText.length > 500) {
            //     let message = 'Description must be between 100 and 500 characters.';
            //     if (plainText.length < 100) {
            //         message = 'Please enter a description more than 100 characters.';
            //     } else if (plainText.length > 500) {
            //         message = 'The description must not be greater than 500 characters.';
            //     }

            //     descriptionEl.setCustomValidity(message);
            //     descriptionEl.classList.add('is-invalid');

            //     const feedback = document.createElement('div');
            //     feedback.className = 'invalid-feedback';
            //     feedback.id = feedbackId;
            //     feedback.innerText = message;

            //     document.getElementById('cke_description')?.insertAdjacentElement('afterend', feedback);
            //     isValid = false;
            // } else {
            //     descriptionEl.setCustomValidity('');
            //     descriptionEl.classList.remove('is-invalid');
            // }
        }


        if (!form.checkValidity() || !isValid) {
            form.classList.add('was-validated');
            return;
        }

        const formData = new FormData(form);
        selectedFiles.forEach(file => {
            formData.append('work_photos[]', file);
        });

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (csrfToken) formData.append('_token', csrfToken);

            const response = await fetch(form.action, {
                method: form.method,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData,
            });

            if (response.ok) {
                const redirectURL = response.url;
                if (response.redirected) {
                    window.location.href = redirectURL;
                } else {
                    const html = await response.text();
                    document.documentElement.innerHTML = html;
                }
            } else {
                const errorText = await response.text();
                console.error('Form submission failed:', errorText);
                alert('Submission failed. Please try again.');
            }
        } catch (err) {
            console.error('Submission error:', err);
            alert('Something went wrong while submitting the form.');
        }
    });
});


// Open file input when clicking on cropper area
$(document).on('click', '.select-image-btn, .choose-image-btn', function(e) {
    e.preventDefault();
    $(this).next('input').click();
});