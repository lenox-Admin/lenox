$(document).on('ready', function() {
    // Delete uploaded image on clicking the delete button
    $(".img-container").on("click", ".delete-icon", function (e) {
        e.preventDefault();
        $this = $(this);

        // Apply the restriction only inside .property-edit-page
        if ($this.closest('.property-edit-page').length > 0) {
            let totalImages = $this.closest('.img-container').find('.ad-image').length;
            if (totalImages <= 1) {
                toastr.error("A property must have at least one image. Please upload a new image before deleting the existing one.");
                return false;
            }
        }

        $.ajax({
            url: deleteUrl,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                media_id: $this.parent('.image-wrap').data("id"),
            },
            success: function (respone) {
                $this.parent().parent().remove();
                toastr.success("Image delete succesfully");
            },
            error: function () {
                toastr.success('Failed to delete image');
            }
        });
    });

    // Handle file input change
    $fileInput.on("change", function (e) {
        const files = e.target.files;
        showDragLoader(); // Show the loader when files are dropped
        uploadImages(files, hideDragLoader); // Pass `hideDragLoader` as a callback to remove the loader
        $fileInput.val(""); // Clear input after handling files
    });

    // Show a loader overlay on the drag-and-drop area
    const showDragLoader = () => {
        $('.loader').show();
        $dragBox.find('.drag-box-inner').addClass('disabled'); // Add a disabled class to prevent interactions
    };

    // Remove the loader overlay
    const hideDragLoader = () => {
        $('.loader').hide();
        $dragBox.find('.drag-box-inner').removeClass('disabled'); // Remove the disabled class
    };

    // showDragLoader(); // Show the loader when files are dropped


    // Drag-and-drop functionality
    $dragBox.on("dragover", function (e) {
        e.preventDefault();
        $(this).addClass("drag-hover");
    });

    $dragBox.on("dragleave", function () {
        $(this).removeClass("drag-hover");
    });

    $dragBox.on("drop", function (e) {
        e.preventDefault();
        $(this).removeClass("drag-hover");

        const files = e.originalEvent.dataTransfer.files;
        showDragLoader(); // Show the loader when files are dropped
        uploadImages(files, hideDragLoader); // Pass `hideDragLoader` as a callback to remove the loader
    });

    // Function to upload images via AJAX with validation
    const uploadImages = (files, callback) => {
        const formData = new FormData();

        $.each(files, function (index, file) {
            if (!file.type.startsWith("image/")) {
                toastr.error("Only JPG and PNG files are allowed.");
                return; // Skip non-image files
            }

            if (file.size > 2 * 1024 * 1024) { // 2MB limit
                toastr.error("File size must not exceed 2MB.");
                return;
            }

            formData.append("images[]", file);
            formData.append("order[]", index);
        });

        // AJAX call to upload images
        $.ajax({
            url: uploadUrl,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (data) {
                $.each(data, function (index, image) {
                    const imgHtml = `
                        <div class="col-sm-3 position-relative mb-5">
                            <div class="image-wrap ad-image" data-id="${image.id}">
                                <button class="delete-icon" data-id="${image.id}">
                                    <i class="fa fa-trash" title="Remove"></i>
                                </button>
                                <img src="${image.image_url}" class="img-fluid" alt="Uploaded Image">
                            </div>
                        </div>
                    `;
                    $(".img-container").append(imgHtml);
                });
                $('.drag-box').next('.image-upload-error').remove();
                $('.drag-box').css('border', '2px dashed #80808080');
                $('#submit-btn').removeAttr('disabled');
                toastr.success("Images uploaded successfully!");
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.error;
                    $.each(errors, function (key, value) {
                        toastr.error(value[0]); // Show first error
                    });
                } else {
                    toastr.error("Upload failed. Please try again.");
                }
            },
            complete: function () {
                callback();
            }
        });
    };


    // Initialize sortable for the images container
    $(".img-container").sortable({
        update: function (event, ui) {
            // Get the new order after sorting
            const newOrder = [];

            // Get the IDs of the images in their new order
            $(".img-container .image-wrap").each(function () {
                const imageId = $(this).data("id");
                newOrder.push(imageId); // Collect the image IDs in the new order
            });

            // Send the updated order to the server
            updateImageOrder(newOrder);
        }
    });

    // Function to send the updated image order to the server
    const updateImageOrder = (newOrder) => {
        $.ajax({
            url: updateMediaOrder,  // Replace with your server endpoint
            type: 'POST',
            data: {
                order: newOrder,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (data) {
                console.log("Image order updated successfully.");
            },
            error: function (xhr, status, error) {
                console.error("Failed to update image order: " + error);
            }
        });
    };

});