let selectedFiles = []; // Array to store selected files
$(document).ready(function() {
    var currentTab = 0; // Current tab is set to be the first tab (0)
    showTab(currentTab); // Display the current tab
    let propertyIndex = 1;
    let $hasProfileImg = $hasLogoImg =  false;
    const $profileInput = $('#profile-upload');
    const $logoFileInput = $('#logo-file-upload');
    const profileCropperBinding = {
        container: { width: 150, height: 150 },
        viewport: { width: 150, height: 150, type: 'circle' },
    };
    const logoCropperBinding = {
        container: { width: 150, height: 150 },
        viewport: { width: 150, height: 150, type: 'circle' }
    };

    // Initialize Cropme with circular viewport
    let profileCropper = $('#profile-cropper-container').cropme(profileCropperBinding);

    // Initialize Cropme for Logo Image
    let logoCropper = $('#logo-cropper-container').cropme(logoCropperBinding);


    // Open file input when clicking on cropper area
    $(document).on('click', '.select-image-btn, .choose-image-btn', function(e) {
        e.preventDefault();
        $(this).next('input').click();
    });

    // Load image into Cropme on file selection
    $profileInput.on('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            $hasProfileImg = onChangeLoadReader(file, profileCropper);
            $("#profile-cropper-container .cropme-container").css({ 'background' : 'none' });
        }
        $('#delete-icon').removeClass('d-none');
    });

    // Load image into Logo Cropme
    $logoFileInput.on('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            $hasLogoImg = onChangeLoadReader(file, logoCropper);
            $("#logo-cropper-container .cropme-container").css({ 'background': 'none' });
        }
        $('#delete-logo').removeClass('d-none');
    });

    function onChangeLoadReader(file, cropper) {
        const reader = new FileReader();
        reader.onload = function(e) {
            cropper.cropme('bind', { url: e.target.result });
        };
        reader.readAsDataURL(file);

        return true;
    }

    $('#delete-icon').on('click', function(e) {
        e.preventDefault();
        profileCropper.cropme('destroy');
        profileCropper.cropme(profileCropperBinding);
        $profileInput.val('');
        $hasProfileImg = false;
        $(this).addClass('d-none');
        $("#profile-cropper-container .cropme-container").css({ 'background' : '' });
    });


    $('#delete-logo').on('click', function(e) {
        e.preventDefault();
        logoCropper.cropme('destroy');
        logoCropper.cropme(logoCropperBinding);
        $logoFileInput.val('');
        $hasLogoImg = false;
        $(this).addClass('d-none');
        $("#logo-cropper-container .cropme-container").css({ 'background' : '' });
    });

    function showAlert(message, type = 'danger') {
        const html = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>`;
        document.querySelector('.alerts-container').innerHTML = html;

        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) alert.remove();
        }, 5000);
    }

    // On submit button click, crop and submit the form with AJAX
    $('#submit-btn').on('click', function(e) {
        e.preventDefault();

        let isValid = true;

        // Validate .limit-0-99 (e.g., years in business)
        const limit99 = document.querySelectorAll('.limit-0-99');

        limit99.forEach(input => {
            const rawValue = input.value.trim();
            input.setCustomValidity('');
            input.classList.remove('is-invalid');

            if (input.nextElementSibling && input.nextElementSibling.classList.contains('invalid-feedback')) {
                input.nextElementSibling.remove();
            }

            // Optional field — skip validation if empty
            if (rawValue === '') return;

            // Accept 1 or 2 digit numbers (0 to 99)
            const isValidFormat = /^\d{1,2}$/.test(rawValue);
            const numericValue = isValidFormat ? Number(rawValue) : NaN;

            if (!isValidFormat || isNaN(numericValue) || numericValue < 0 || numericValue > 99) {
                input.setCustomValidity('Only numbers from 0 to 99 are allowed.');
                input.classList.add('is-invalid');

                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.innerText = 'Only numbers from 0 to 99 are allowed.';
                input.insertAdjacentElement('afterend', feedback);

                isValid = false;
            }
        });

        // If not valid, stop everything
        if (!isValid) {
            showAlert('Please correct the highlighted fields.', 'danger');
            return;
        }

        removeCommaInNum();
        let form = $('#completeProfileForm')[0];
        let formData = new FormData(form);
        let cropPromises = [];
        $(this).prop('disabled', true);

        // Ensure any file input without a selected file is removed
        $('input[type="file"]').each(function() {
            if (!this.files || !this.files.length) {
                $(this).remove();
            }
        });
        // Remove the 'upto20photos' input to prevent direct submission
        $('.fileInput[name="upto20photos[]"]').prop('disabled', true);

        // Check if profile image file input has a selected file or have previous file
        if ($hasProfileImg) {
            const profilePromise = profileCropper.cropme('crop', { type: 'base64', width: 600, height: 600 })
                .then(function(profileCroppedImg) {
                    if (profileCroppedImg) {
                        formData = checkImgAndAppendForm(formData, profileCroppedImg, 'profile_image');
                    }
                });
            cropPromises.push(profilePromise);
        }

        // Check if logo image file input has a selected file
        if ($hasLogoImg) {
            const logoPromise = logoCropper.cropme('crop', { type: 'base64', width: 600, height: 600 })
                .then(function(logoImage) {
                    if (logoImage) {
                        formData = checkImgAndAppendForm(formData, logoImage, 'agent_logo');
                    }
                });
            cropPromises.push(logoPromise);
        }
        // Handle additional selected images
        if(selectedFiles) {
            selectedFiles.forEach((file) => {
                formData.append('photo6[]', file);
            });
        }

        $('input[name^="title_"]').each(function () {
            formData.append($(this).attr('name'), $(this).val());
        });

        Promise.all(cropPromises).then(function() {
            $.ajax({
                url: $(form).attr('action'),
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $('#mainContainer').html(data);
                    document.body.scrollTop = document.documentElement.scrollTop = 0;
                },
                error: function(error) {
                    console.error('Error during form submission', error);
                    $('#submit-btn').prop('disabled', false); // Re-enable the submit button on error
                }
            });
        });
    });

    function checkImgAndAppendForm(formData, croppedImg, inputName) {
        if (croppedImg && /^data:image\/(jpeg|png|jpg);base64,[A-Za-z0-9+/]+={0,2}$/.test(croppedImg)) { // Check if base64 data exists
            const { blob, extension } = base64ToBlob(croppedImg);
            formData.append(inputName, blob, `${inputName}.${extension}`); // Append with dynamic extension
        }
        return formData;
    }

    $('#addMoreProperty').on('click', function (e) {
        e.preventDefault();
        propertyIndex++;

        if (propertyIndex > 9) {
            toastr.error("You cannot add more than 9 properties.");
            return;
        }
        // Clone the template
        const $newProperty = $('.addProperty').first().clone();
        $newProperty.attr('data-property-index', propertyIndex);

        // Update the text and attributes
        $newProperty.find('.left-text').text(`Property ${propertyIndex}`);
        $newProperty.find('.remove-property-btn').removeClass('d-none');
        $newProperty.find(".file-name").text("No file chosen");
        $newProperty.find(".remove-file-icon").hide();
        $newProperty.find('input, button, label').each(function () {
            const $this = $(this);
            if ($this.attr('id')) {
                $this.attr('id', $this.attr('id').replace(/\d+/, propertyIndex));
            }
            if ($this.attr('name')) {
                $this.attr('name', $this.attr('name').replace(/\[\d+\]/, `[${propertyIndex - 1}]`));
            }
            // Reset value for input fields
            if ($this.is('input')) {
                if ($this.attr('type') === 'text') {
                    $this.val(''); // Clear text input
                } else if ($this.attr('type') === 'file') {
                    $this.val(null); // Clear file input
                } else if ($this.attr('type') === 'radio') {
                    $this.prop('checked', false); // Uncheck radio buttons
                }
            }
        });

        // Append new property to container
        $('#appendPropertyHere').before($newProperty);
        // Bind remove button event to new property
        $newProperty.find('.remove-property-btn').on('click', function () {
            $newProperty.remove();
            reindexProperties();
        });
        initAutocomplete();
    });

    function reindexProperties() {
        $('.property-container .addProperty').each(function (index) {
            const $property = $(this);
            propertyIndex = index + 1; // Display-friendly index

            $property.attr('data-property-index', propertyIndex);
            $property.find('.left-text').text(`Property ${propertyIndex}`);

            $property.find('input, label').each(function () {
                const $this = $(this);
                if ($this.attr('id')) {
                    $this.attr('id', $this.attr('id').replace(/\d+/, propertyIndex));
                }
                if ($this.attr('name')) {
                    $this.attr('name', $this.attr('name').replace(/\[\d+\]/, `[${index}]`));
                }
            });
        });
    }

    // Function to convert base64 to Blob and dynamically set the MIME type and extension
    function base64ToBlob(base64) {
        // Extract MIME type from Base64 string
        const mimeMatch = base64.match(/^data:(image\/[a-zA-Z]+);base64,/);
        const mimeType = mimeMatch ? mimeMatch[1] : 'image/jpeg';

        // Determine the file extension based on the MIME type
        const extension = mimeType.split('/')[1];

        // Convert Base64 to binary data
        const binary = atob(base64.split(',')[1]);
        const array = [];
        for (let i = 0; i < binary.length; i++) {
            array.push(binary.charCodeAt(i));
        }

         // Create the Blob object with the correct MIME type
        const blob = new Blob([new Uint8Array(array)], { type: mimeType });

        return { blob, extension }; // Return both the Blob and extension
    }

});

function addField(containerId, namePrefix, maxFields) {
    const container = document.getElementById(containerId);
    const fieldCount = container.children.length + 1;
    if (fieldCount <= maxFields) {
        const inputGroup = document.createElement('div');
        inputGroup.className = 'input-group mb-2';
        if (namePrefix.includes('asp')) {
            inputGroup.innerHTML = `
            <input type="text" class="form-control border-radius-100 limit-50" name="${namePrefix}${fieldCount}" placeholder="Enter Value" maxlength="50">
            <button type="button" onclick="this.parentNode.remove(); updateIcons('${containerId}', '${namePrefix}', ${maxFields});">-</button>
        `;
            inputGroup.classList.add('limit-50'); // add extra class
        } else if (namePrefix.includes('tsa')) {
            inputGroup.innerHTML = `
            <input type="text" class="form-control border-radius-100 limit-100" name="${namePrefix}${fieldCount}" placeholder="Enter Value" maxlength="30">
            <button type="button" onclick="this.parentNode.remove(); updateIcons('${containerId}', '${namePrefix}', ${maxFields});">-</button>
        `;
            inputGroup.classList.add('limit-50'); // add extra class
        } else if (namePrefix.includes('education')) {
            inputGroup.innerHTML = `
            <input type="text" class="form-control border-radius-100 limit-50" name="${namePrefix}${fieldCount}" placeholder="Enter Value" maxlength="50">
            <button type="button" onclick="this.parentNode.remove(); updateIcons('${containerId}', '${namePrefix}', ${maxFields});">-</button>
        `;
            inputGroup.classList.add('limit-50'); // add extra class
        } else {
            inputGroup.innerHTML = `
                <input type="text" class="form-control border-radius-100" name="${namePrefix}${fieldCount}" placeholder="Enter Value">
                <button type="button" onclick="this.parentNode.remove(); updateIcons('${containerId}', '${namePrefix}', ${maxFields});">-</button>
            `;
        }
        container.appendChild(inputGroup);
    }
    updateIcons(containerId, namePrefix, maxFields);
}

function updateIcons(containerId, namePrefix, maxFields) {
    const container = document.getElementById(containerId);
    const children = container.children;
    for (let i = 0; i < children.length; i++) {
        const button = children[i].querySelector('button');
        if (i === children.length - 1 && children.length < maxFields) {
            button.textContent = '+';
            button.onclick = () => addField(containerId, namePrefix, maxFields);
        } else {
            button.textContent = '-';
            button.onclick = function () { this.parentNode.remove(); updateIcons(containerId, namePrefix, maxFields); };
        }
    }
}