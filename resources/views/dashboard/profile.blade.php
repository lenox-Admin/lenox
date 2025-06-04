@extends('layout-new.main')
@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/scss/mixins/_forms.scss" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/cropme.min.css') }}">
<style>
    .view-profile-button {
        position: absolute;
        right: 88px;
        top: 270px;
        background-color: #2A4089;
        text-decoration: none;
        color: #fff;
    }
    .view-profile-button:hover, .view-profile-button:focus,
    .edit-button:hover, .edit-button:focus {
        background-color: #2A4089;
        text-decoration: none;
        color: #fff;
    }
    .delete-icon{
    position: absolute;
    top: 0;
    right: 0;
    height: 32px;
    width: 32px;
    background: rgba(136, 145, 169, 1);
    color: #fff;
    font-size: 18px;
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 1);
    padding: 8px;
    cursor: pointer;
    z-index: 10000; /* Make sure the icon is on top */
    display: flex;
    align-items: center;
    justify-content: center;
}

.cropper-container {
    width: 150px;
    height: 150px;
    margin: auto;
    cursor: pointer;
    position: relative; /* Enable positioning for child elements */
}

.cropme-container {
    background-image: url('../images/profile-avatar.svg'); /* Default image */
    width: 150px;
    height: 150px;
    margin: auto;
    cursor: pointer;
    position: relative;
    /* border: 1px solid rgba(0, 0, 0, 0.5); Rounded border effect */
    border-radius: 50%;
    overflow: hidden;
    background-size: cover;
    background-position: center;
}

.image-wrapper .action-icons {
    display: flex;
    justify-content: space-around;
    font-size: 20px;
}
.loader {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border: 4px solid rgba(255, 255, 255, 0.3);
    border-top: 5px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

.equal-height p {
    font-size: 14px;
}
</style>


@endsection
@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            @if($userData->is_saveuser())
                @include('components.profile.buyer-profile')
            @elseif ($userData->is_prof())
                @include('components.profile.professional-profile')
            @else
                @include('components.profile.owner-profile')
            @endif

        </div>
    </div>
</main>
@endsection

@section('page-js')

{{-- <script src="https://code.jquery.com/jquery-1.12.4.js"></script> --}}
{{-- <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}



<!-- jQuery first, then Tether, then Bootstrap JS. -->
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="{{ asset('assets/js/cropme.min.js') }}"></script>
<script src="{{ asset('assets/js/admin-profile.js') }}"></script>
<script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        initAutocomplete();

        // Prevent form submission when pressing Enter in autocomplete fields
        document.querySelectorAll(".autocomplete").forEach((input) => {
            input.addEventListener("keydown", function (event) {
                if (event.key === "Enter") {
                    event.preventDefault(); // Prevent form submission
                }
            });
        });
    });
    function initAutocomplete() {
        document.querySelectorAll('input.autocomplete').forEach((input) => {
            let autocomplete = new google.maps.places.Autocomplete(input, { types: ['geocode'] });
            autocomplete.setFields(['address_component']);
        });
    }
</script>
<script>

    CKEDITOR.replace('description');
    let propertyIndex = $('.addProperty').length; // Initialize based on how many already exist
    $('#addMoreProperty').on('click', function (e) {
        e.preventDefault();
        propertyIndex++;

        if (propertyIndex > 9) {
            toastr.error("You cannot add more than 9 properties.");
            return;
        }

        const $newProperty = $('.addProperty').first().clone();

        $newProperty.attr('data-property-index', propertyIndex);

        $newProperty.find('.left-text').text(`Property ${propertyIndex}`)
        .after('<div class="right-text remove-property-btn delete-property"><i class="fa fa-trash" aria-hidden="true"></i></div>');
        $newProperty.find('.delete-image-icon').remove();
        $newProperty.find('input, button, label').each(function () {
            const $this = $(this);

            // Update ID
            if ($this.attr('id')) {
                if ($this.is('input[type="file"]')) {
                    // For file inputs, update ID and data attributes
                    const newPreviewId = `image-preview-${propertyIndex}`;
                    const newDeleteFlagName = `property[${propertyIndex - 1}][delete_image]`;

                    $this.attr('id', `image-input-${propertyIndex}`);
                    $this.attr('data-preview-id', newPreviewId);
                    $this.attr('data-delete-flag-name', newDeleteFlagName);
                    $this.attr('name', `property[${propertyIndex - 1}][image]`);
                } else {
                    $this.attr('id', $this.attr('id').replace(/\d+/, propertyIndex));
                }
            }

            // Update name
            if ($this.attr('name')) {
                if ($this.attr('type') === 'radio') {
                    const baseName = $this.attr('name').replace(/\[\d+\]/, ''); // Remove existing property index
                    $this.attr('name', `property[${propertyIndex}][representation]`); // Correct the name format
                } else {
                    $this.attr('name', $this.attr('name').replace(/\[\d+\]/, `[${propertyIndex - 1}]`));
                }
            }

            // Reset values correctly
            if ($this.is('input')) {
                if ($this.attr('type') === 'text' || $this.attr('type') === 'file') {
                    $this.val(''); // Clear text and file input fields
                }
                if ($this.attr('type') === 'radio') {
                    $this.prop('checked', false); // Uncheck radio buttons
                }
            }
            if ($this.is('select')) {
                $this.val(''); // Reset select dropdown if applicable
            }
        });

        // Update preview image
        $newProperty.find('img.gallery-img').attr('id', `image-preview-${propertyIndex}`)
                    .attr('src', '{{ asset('uploads/placeholder.png') }}');

        $('#appendPropertyHere').before($newProperty);

        // Re-bind remove button
        $newProperty.find('.remove-property-btn').off('click').on('click', function () {
            $newProperty.remove();
            reindexProperties();
        });
        initAutocomplete();
    });


    $(document).on('click', '.remove-property-btn', function (e) {        
        let propertyIndex = $(this).closest('.addProperty').data('property-index');

        // Subtract 1 from the propertyIndex (which is a single number)
        let updatedPropertyIndex = propertyIndex - 1;

        // Append the hidden input with the updated index
        $('#appendPropertyHere').before('<input type="hidden" name="property[' + updatedPropertyIndex + '][delete_image]" value="1">');
        $(this).closest('.property-container').remove();
        reindexProperties();
    });


    // Image preview on file select
    $(document).on('change', '.hidden-file-input', function (e) {
        const input = this;
        const previewId = $(this).data('preview-id');
        const deleteFlagName = $(this).data('delete-flag-name');

        if (input.files && input.files[0]) {
            const file = this.files[0];
            if (file && !file.type.startsWith('image/')) {
                alert('Only image files are allowed.');
                $(this).val(''); // Clear the input
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#' + previewId).attr('src', e.target.result);

                // If delete icon doesn't exist, add it
                if (!$('#' + previewId).siblings('.delete-image-icon').length) {
                    const deleteIcon = $('<button style="position:absolute; top:10px; right:10px; font-size:14px;" class="btn btn-danger btn-sm delete-image-icon"><i class="fas fa-trash-alt"></i></button>');
                    $('#' + previewId).parent('.image-preview-wrapper').append(deleteIcon);
                }

                // Reset delete flag (because new image is selected)
                $('input[name="' + deleteFlagName + '"]').val('0');
            }
            reader.readAsDataURL(input.files[0]);
        }
    });

    // Delete image icon click
    $(document).on('click', '.delete-image-icon', function () {
        const wrapper = $(this).closest('.image-preview-wrapper');
        const img = wrapper.find('img');
        const hiddenInput = wrapper.parent().find('input[type="file"]');
        const deleteFlagName = hiddenInput.data('delete-flag-name');

        // Set placeholder
        img.attr('src', '/uploads/placeholder.png');
        // Set delete flag to 1
        $('input[name="' + deleteFlagName + '"]').val('1');

        // Clear file input
        hiddenInput.val('');

        // Remove delete icon
        $(this).remove();
    });

    // Reindex all property blocks after deletion
    function reindexProperties() {
        $('.addProperty').each(function (index) {
            const $property = $(this);
            const displayIndex = index + 1;
            propertyIndex = displayIndex; // Keep propertyIndex synced

            $property.attr('data-property-index', displayIndex);
            $property.find('.left-text').text(`Property ${displayIndex}`);

            $property.find('input, label').each(function () {
                const $this = $(this);

                // Update IDs
                if ($this.attr('id')) {
                    $this.attr('id', $this.attr('id').replace(/\d+/, displayIndex));
                }

                // Update names
                if ($this.attr('name')) {
                    $this.attr('name', $this.attr('name').replace(/\[\d+\]/, `[${index}]`));

                    if ($this.attr('type') === 'radio') {
                        const baseName = $this.attr('name').replace(/\d+$/, '');
                        $this.attr('name', baseName + displayIndex);
                    }
                }
            });
        });
    }
</script>
@endsection