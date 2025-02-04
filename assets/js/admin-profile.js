document.addEventListener('DOMContentLoaded', () => {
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
        const files = [...e.target.files];
        files.forEach(previewFile);
    }

    function previewFile(file) {
        if (!file.type.startsWith('image/')) return;
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

        // Validate file type
        if (!validTypes.includes(file.type)) {
            //alert('Invalid file type. Please upload JPG, JPEG, PNG, or GIF images only.');
            showAlert('Invalid file type. Please upload JPG, JPEG, PNG, or GIF images only.', 'danger');

            return;
        }

        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            //alert('File size exceeds 2MB. Please select a smaller image.');
            showAlert('File size exceeds 2MB. Please select a smaller image.', 'danger');

            return;
        }

        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onloadend = function () {
            const container = document.createElement('div');
            container.className = 'image-container';

            const img = document.createElement('img');
            img.src = reader.result;

            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'delete-btn';
            deleteBtn.innerHTML = '&times;';
            deleteBtn.setAttribute('aria-label', 'Delete image');
            deleteBtn.onclick = e => {
                e.stopPropagation();
                deleteImage(container);
            };

            container.appendChild(img);
            container.appendChild(deleteBtn);
            imagePreview.appendChild(container);

            container.addEventListener('click', () => toggleImageSelection(container));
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

    function deleteImage(container) {
        if (selectedImages.has(container)) {
            selectedImages.delete(container);
            deleteSelected.disabled = selectedImages.size === 0;
        }
        container.remove();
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
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    }
});



$(document).ready(function () {
        $('.file-input').on('change', function () {
            var file = this.files[0];

            // Check if file exists
            if (!file) {
                showAlert('No file selected.', 'warning');
                return;
            }

            // Validate file size (2MB max)
            if (file.size > 2 * 1024 * 1024) {
                showAlert('File size exceeds 2MB. Please select a smaller image.', 'danger');
                $(this).val(''); // Reset input field
                return;
            }

            // Validate file type (JPG, JPEG, PNG, GIF)
            var allowedExtensions = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedExtensions.includes(file.type)) {
                showAlert('Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.', 'danger');
                $(this).val(''); // Reset input field
                return;
            }

            var imageType = $(this).data('type');
            var formData = new FormData();
            formData.append('image', file);
            formData.append('type', imageType);

            $.ajax({
                url: "/new-dashboard/profile/upload-profile-image",
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        if (imageType === 'company-logo') {
                            $('#company-logo').attr('src', response.image_url);
                        } else {
                            $('#profile-photo, #icon-profile').attr('src', response.image_url);
                        }
                        showAlert('Image uploaded successfully!', 'success');
                    } else {
                        showAlert('Error uploading image. Please try again.', 'danger');
                    }
                },
                error: function () {
                    showAlert('Error uploading image. Please try again.', 'danger');
                }
            });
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
    setTimeout(function() {
        $('.alert').alert('close');
            }, 5000);
        }
    });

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