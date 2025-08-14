const $fileInput = $("#profile-upload");
const $imgContainer = $(".img-container");
const $dragBox = $(".drag-box");
// let uploadedFiles = []; // Array to store new files
// let originalFiles = []; // Array to track the initial files for reordering
const $multiUnitsDropdown = $('#total_units');
$(document).on('ready', function() {
    addCommaInNum();
    // On submit button click, crop and submit the form with AJAX
    $('#submit-btn').on('click', function(e) {
        e.preventDefault();
        let form = $('#propertyForm')[0];
        $this = $(this);
        $(this).prop('disabled', true);
        if(validateForm(form)) {
            removeCommaInNum();
            let formData = new FormData(form);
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
                    $(this).prop('disabled', false);
                    if(data.success) {
                        window.location.href = $this.data('redirect-url');
                    }
                }
            });
        } else {
            $('html, body').animate({
                scrollTop: $('.is-invalid').offset().top - 500
            }, 'fast');
            $(this).prop('disabled', false);
        }
    });


    function validateForm(form) {
        let valid = true;
        // Ensure CKEditor updates its associated <textarea>
        if (typeof CKEDITOR !== "undefined") {
            for (const instanceName in CKEDITOR.instances) {
                if (CKEDITOR.instances.hasOwnProperty(instanceName)) {
                    const instance = CKEDITOR.instances[instanceName];
                    instance.updateElement(); // Updates the underlying <textarea>
                    const value = instance.getData().trim(); // Get the trimmed data from the editor
                    const textarea = $(`#${instance.element.$.id}`); // Find the associated textarea

                    if (!value) {
                        textarea.closest('.form-group').find('.cke_editor_description-textarea').addClass('is-invalid');
                        textarea.closest('.form-group').find('.invalid-feedback').show();
                        valid = false;
                    } else {
                        textarea.removeClass('is-invalid');
                        textarea.closest('.form-group').find('.invalid-feedback').hide();
                    }
                }
            }
        }

        // Validate all required inputs, selects, and textareas
        $(form).find('input[required]:not(:disabled), select[required]:not(:disabled), textarea[required]:not(:disabled)').each(function () {
            const value = $(this).val()?.trim();
            let isValid = true;

            if (this.tagName === 'SELECT') {
                // For selects: valid if value is not empty or null (0 is acceptable)
                isValid = value !== "" && value !== null && value != undefined;
            } else {
                // For other inputs/textareas: invalid if empty or "0"
                isValid = value !== "" && value !== null && value !== "0" && value != undefined;
            }

            $(this).toggleClass('is-invalid', !isValid);
            $(this).closest('.form-group').find('.invalid-feedback').toggle(!isValid);

            if (!isValid) valid = false;
        });

        // Taxes validation

        $(form).find('input[name="taxes"], input[name="assessment"]').each(function () {
            const $field = $(this);
            const fieldName = this.name.charAt(0).toUpperCase() + this.name.slice(1); // "Taxes" or "Assessment"
            const valueRaw = $field.val();
            const value = valueRaw.replace(/,/g, '').trim();
            let isValid = true;
            let errorMsg = '';

            if (value === "" || isNaN(value)) {
                isValid = false;
                errorMsg = `Please enter a valid ${fieldName.toLowerCase()} amount.`;
            } else if (parseFloat(value) <= 0) {
                isValid = false;
                errorMsg = `${fieldName} amount must be greater than 0.`;
            } else if (value.length >= 10) {
                isValid = false;
                errorMsg = `You entered ${value}. Maximum 9 digits allowed for ${fieldName.toLowerCase()}.`;
            }

            $field.toggleClass('is-invalid', !isValid);
            $field.toggleClass('is-valid', isValid);

            const $feedback = $field.closest('.form-group').find('.invalid-feedback');
            $feedback.text(errorMsg).toggle(!isValid);

            if (!isValid) valid = false;
        });

        // Uploaded doc file validation
        $(form).find('input[type="file"][name^="company_pdf"]').each(function() {
            const fileInput = this;
            const maxSize = 15 * 1024 * 1024; // 15MB in bytes
            const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            let isValid = true;
            let errorMsg = '';

            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                
                // Validate file type
                if (!allowedTypes.includes(file.type)) {
                    isValid = false;
                    errorMsg = 'Only PDF and Word documents are allowed';
                }
                // Validate file size (only if type is valid)
                else if (file.size > maxSize) {
                    isValid = false;
                    errorMsg = 'File size must be less than 15MB';
                }
            }

            $(fileInput).toggleClass('is-invalid', !isValid);
            $(fileInput).closest('.form-group').find('.invalid-feedback').text(errorMsg).toggle(!isValid);

            if (!isValid) valid = false;
        });

        $(form).find('input[name="county"]').each(function () {
            const $field = $(this);
            const value = $field.val()?.trim();
            let isValid = true;
            let errorMsg = '';

            // Skip if empty (field is optional)
            if (value === "") {
                $field.removeClass('is-invalid').removeClass('is-valid');
                $field.closest('.form-group').find('.invalid-feedback').hide();
                return;
            }

            // Check max length
            if (value.length > 100) {
                isValid = false;
                errorMsg = "County name must not exceed 100 characters.";
            }

            // Check allowed characters (letters and spaces only)
            else if (!/^[A-Za-z\s]+$/.test(value)) {
                isValid = false;
                errorMsg = "Only letters and spaces are allowed in county name.";
            }

            $field.toggleClass('is-invalid', !isValid);
            $field.toggleClass('is-valid', isValid);
            $field.closest('.form-group').find('.invalid-feedback').text(errorMsg).toggle(!isValid);

            if (!isValid) valid = false;
        });

        $(form).find('input[name="num_rooms"]').each(function () {
            const $field = $(this);
            const value = $field.val()?.trim();
            let isValid = true;
            let errorMsg = '';

            if (isNaN(value)) {
                isValid = false;
                errorMsg = "Value must be a number.";
            } else {
                const num = parseInt(value);
                if (num <= 0) {
                    isValid = false;
                    errorMsg = "Number of rooms must be greater than 0.";
                } else if (num > 100) {
                    isValid = false;
                    errorMsg = `You entered ${num}. Maximum allowed is 100.`;
                }
            }

            $field.toggleClass('is-invalid', !isValid);
            $field.toggleClass('is-valid', isValid);
            $field.closest('.form-group').find('.invalid-feedback').text(errorMsg).toggle(!isValid);

            if (!isValid) valid = false;
        });





        // Validate URL fields if needed
        $(form).find('.url-input').each(function() {
            const urlValue = $(this).val().trim();
            if (urlValue && !isValidUrl(urlValue)) { // Validate only if there's a value
                $(this).addClass('is-invalid');
                $(this).next('.invalid-feedback').show();
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').hide();
            }
        });

        // Validate Zip Code fields if needed
        $(form).find('.zipcode-input').each(function() {
            const zipValue = $(this).val().trim();
            if (zipValue && !isValidZip(zipValue)) { // Validate only if there's a value
                $(this).addClass('is-invalid');
                $(this).next('.invalid-feedback').show();
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').hide();
            }
        });

        $(form).find('.zipcode-input').each(function() {
            const zipValue = $(this).val().trim();

            if (!zipValue) {
                // Show error if empty
                $(this).addClass('is-invalid');
                $(this).next('.invalid-feedback').show();
                valid = false;
            } else if (!isValidZip(zipValue)) {
                // Show error if invalid format
                $(this).addClass('is-invalid');
                $(this).next('.invalid-feedback').show();
                valid = false;
            } else {
                // Hide error if valid
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').hide();
            }
        });

        // Validate Year fields if needed
        $(form).find('.validate-year').each(function() {
            const year = $(this).val().trim();
            const currentYear = new Date().getFullYear();
            const yearPattern = /^\d{4}$/; // Matches years from 1900-2099
            if(year || $(this).prop('required')) {
                if (!yearPattern.test(year) || parseInt(year) > currentYear) {
                    $(this).addClass('is-invalid');
                    $(this).next('.invalid-feedback').show();
                    valid = false;
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').hide();
                }
            }else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').hide();
            }
        });

        const currentStep = $('input[name="currentStep"]').val();

        if (currentStep === 'media') {
            const imageCount = $('.img-container img').length;

            if (imageCount === 0) {
                $('.drag-box').css('border', '2px dashed red');
                // Remove previous error message if any
                $('.drag-box').next('.image-upload-error').remove();

                // Append error message after drag-box
                $('.drag-box').after(`
                    <div class="image-upload-error text-danger" style="
                        position: absolute;
                        bottom: 13%;
                        left: 3%;
                    ">
                        Please upload at least one image.
                    </div>
                `);
                valid = false;
            } else {
                 $('.drag-box').next('.image-upload-error').remove();
                $('.drag-box').css('border', '2px dashed #80808080');
            }
        }

        return valid;
    }

    // Function to validate zip code (Modify the regex based on country requirements)
    function isValidZip(zip) {
        return /^[0-9]{5}(-[0-9]{4})?$/.test(zip); // US Zip Code format: 12345 or 12345-6789
    }

    $('#back-btn').on('click', function(e) {
        e.preventDefault();
        window.location.href = $(this).data('redirect-url');
    });

    // Open file input when clicking on cropper area
    $('.select-image-btn, .choose-image-btn').on('click', function(e) {
        e.preventDefault();
        $(this).next('input').click();
    });

    // Function to validate URL format
    function isValidUrl(url) {
        const urlPattern = new RegExp(
            '^(https?:\\/\\/)?' +                // Protocol (optional)
            '((([a-zA-Z0-9-]+\\.)+[a-zA-Z]{2,})' + // Domain
            '|((\\d{1,3}\\.){3}\\d{1,3}))' +      // OR IP (v4) address
            '(\\:\\d+)?(\\/[-a-zA-Z0-9@:%_+.~#?&/=]*)?' + // Port and path
            '(\\?[;&a-zA-Z0-9%_+.~#?&/=]*)?' +    // Query string (optional)
            '(\\#[-a-zA-Z0-9_]*)?$'               // Fragment (optional)
        );

        return urlPattern.test(url);
    }

    // Format number with commas while typing
    $("input[data-type='number']").on('input', function() {
        const value = $(this).val().replace(/,/g, ''); // Remove existing commas
        if (!isNaN(value)) {
            $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
        } else {
            $(this).val(0);
        }
    });

    $(document).on('input', '#lot_size', function () {
        let val = $(this).val();

        // Allow only digits and one dot
        val = val.replace(/[^0-9.]/g, '');

        // Ensure only one dot exists
        const parts = val.split('.');
        if (parts.length > 2) {
            val = parts[0] + '.' + parts[1]; // remove extra dots
        }

        $(this).val(val);
    });


    function removeCommaInNum() {
        $("input[data-type='number']").each(function() {
            const value = $(this).val().replace(/,/g, ''); // Remove commas
            $(this).val(value); // Set the clean value
        });
    }

    function addCommaInNum() {
        $("input[data-type='number']").each(function() {
            const value = $(this).val().replace(/,/g, ''); // Remove existing commas
            if (value.length && !isNaN(value)) {
                $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
            }
        });
    }

    // Handle changes in the multi_units dropdown
    $multiUnitsDropdown.on('change', function () {
        const selectedUnits = parseInt($(this).val(), 5); // Get the selected value
        const existingUnitSections = $('.unit-section');

        // Remove excess sections if decreasing units
        if (existingUnitSections.length > selectedUnits) {
            existingUnitSections.slice(selectedUnits).remove();
        }

        // Add new sections if increasing units
        for (let i = existingUnitSections.length + 1; i <= selectedUnits; i++) {
            appendUnitSection(i);
        }
        if ($('#all-unit-same:checked').val() == 1) {
            hideOtherUnits();
        }
    });

    // Handle the "All Units are Same" checkbox
    $('#all-unit-same').on('change', function () {
        if (this.checked) {
            hideOtherUnits();
        } else {
            $(".unit-section[data-unit=1] .heading-line").text('Unit 1');
            $('.unit-section').show();
        }
    });

    $multiUnitsDropdown.trigger('change');

});

function hideOtherUnits() {
    $(".unit-section[data-unit=1] .heading-line").text('Unit');
    $('.unit-section').filter(function() {
        return $(this).data('unit') !== 1;
    }).hide();
}

function copyUnitData(element) {
    const sourceId = $(element).data('source');
    const targetId = $(element).data('target');
    const $source = $(`.unit-section[data-unit="${sourceId}"]`);
    const $target = $(`.unit-section[data-unit="${targetId}"]`);
    // Uncheck all other checkboxes except the one clicked
    $('.copy-unit-data').not(element).prop('checked', false);

    $target.find('select, input').each(function () {
        const $this = $(this);
        const name = $this.attr('name');

        // Check if the `name` attribute exists
        if (name) {
            const sourceName = name.replace(`[${targetId}]`, `[${sourceId}]`);
            const value = $source.find(`[name="${sourceName}"]`).val();
            $this.val(value);
        }
    });
}

// Function to append a new unit section
function appendUnitSection(unitNumber) {
    let checkboxTemplate = '';

    // Dynamic checkbox for copying data
    if (unitNumber > 1) {
        checkboxTemplate = `<div class="d-flex align-items-center" style="gap:15px">
            <span>Copy</span>`;
        for (let i = 1; i < unitNumber; i++) {
            checkboxTemplate += `<div class="checkbox-group mt-3">
                    <label for="copy-unit-data-${i}-${unitNumber}" class="checkbox-label" style="width:100% !important">
                        <input type="checkbox" class="copy-unit-data" onclick="copyUnitData(this)" data-source="${i}" data-target="${unitNumber}"
                        id="copy-unit-data-${i}-${unitNumber}">Unit ${i}
                    </label>
                </div>`;
        }
        checkboxTemplate += `</div>`;
    }
    const multiLease = {
        "vacant"  : "Vacant",
        "owner"   : "Owner",
        "relative": "relative",
        "leased"  : "leased",
        "no lease": "no lease"
    }

    const unitTemplate = `
        <div class="unit-section" data-unit="${unitNumber}">
        <div class="col-sm-12">
            <div class="d-flex justify-content-between">
                <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Unit ${unitNumber}</p>
                ${checkboxTemplate}
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="multi_type_${unitNumber}" class="form-label">Unit Type</label>
                <select class="form-control" id="multi_type_${unitNumber}" name="unit_details[${unitNumber}][multi_type]">
                    <option value="" disabled selected>Select Unit Type</option>
                    <option value="residential">Residential</option>
                    <option value="commercial">Commercial</option>
                </select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="multi_beds_${unitNumber}" class="form-label">Beds</label>
                <select class="form-control" id="multi_beds_${unitNumber}" name="unit_details[${unitNumber}][multi_beds]">
                    <option value="" disabled selected>Select Beds</option>
                    <option value="Studio">Studio</option>
                    ${[...Array(10).keys()].map(num => `<option value="${num + 1}">${num + 1}</option>`).join('')}
                </select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="multi_sqft_${unitNumber}">Square Footage</label>
                <input type="number" class="form-control" name="unit_details[${unitNumber}][multi_sqft]" id="multi_sqft_${unitNumber}"
                    placeholder="Enter Sq. Footage">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="multi_baths_${unitNumber}" class="form-label">Full Bathrooms</label>
                <select class="form-control" id="multi_baths_${unitNumber}" name="unit_details[${unitNumber}][multi_baths]">
                    <option value="" disabled selected>Select Full Bathrooms</option>
                    ${[...Array(10).keys()].map(num => `<option value="${num + 1}">${num + 1}</option>`).join('')}
                </select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="multi_rent_${unitNumber}">Rent</label>
                <input type="number" class="form-control" name="unit_details[${unitNumber}][multi_rent]" id="multi_rent_${unitNumber}"
                    placeholder="Enter Rent">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="multi_lease_${unitNumber}" class="form-label">Lease</label>
                <select class="form-control" id="multi_lease_${unitNumber}" name="unit_details[${unitNumber}][multi_lease]">
                    <option value="" disabled selected>Select Lease</option>
                     ${Object.keys(multiLease).map(key => `<option value="${key}">${multiLease[key]}</option>`).join('')}
                </select>
            </div>
        </div>
    `;

    $('#appendUnitDetails').append(unitTemplate);
}

let fieldCount = 1; // Start with pf1
// Event listener for adding a new property field
$('#addMoreProperty').on('click', function (e) {
    e.preventDefault();

    var currentFields = $('.addFeatures').length;

    // Only allow adding new property field if it's less than 12
    if (currentFields < 12) {
        var newProperty = $('#addFeatures').clone();

        // Find the next available pf number
        let existingNumbers = $('.addFeatures input[name^="pf"]').map(function () {
            return parseInt(this.name.replace('pf', ''), 10);
        }).get();

        let nextNumber = 1;
        while (existingNumbers.includes(nextNumber)) {
            nextNumber++;
        }

        newProperty.find('input')
            .attr('name', 'pf' + nextNumber) // Assign new unique name
            .val('');

        newProperty.addClass('show-remove');

        $(this).closest('.col-sm-12').before(newProperty);

        newProperty.find('.remove-property-btn').on('click', function () {
            newProperty.remove(); // Remove the clicked property input field
        });
    } else {
        toastr.error('You cannot add more than 12 properties.');
    }
});

// Initial remove event listener for existing remove buttons
$(document).on('click', '.remove-property-btn', function () {
    $(this).closest('.form-group').remove(); // Remove the closest form-group
});