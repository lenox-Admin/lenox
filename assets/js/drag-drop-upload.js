$(document).on('ready', function() {
    // Delete uploaded image on clicking the delete button
    $(".img-container").on("click", ".delete-icon", function (e) {
        e.preventDefault();
        $this = $(this);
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

    // Initialize sortable for drag-and-drop reordering
    // $(".img-container").sortable({
    //     cursor: "move", // Cursor style during dragging
    //     update: function (event, ui) {
    //         updateFileOrder();
    //     }
    // });

    // // Function to preview images
    // const previewImages = (files) => {
    //     $.each(files, function (index, file) {
    //         if (!file.type.startsWith("image/")) return;

    //         // Add the file to the uploadedFiles array
    //         uploadedFiles.push(file);

    //         // Create a FileReader to read the file and generate a preview
    //         const reader = new FileReader();
    //         reader.onload = function (e) {
    //             const imgHtml = `
    //                 <div class="col-sm-3 position-relative mb-5">
    //                     <div class="image-wrap">
    //                         <button class="delete-icon"><i class="fa fa-trash" data-file-name="${file.name}" title="Remove"></i></button>
    //                         <img src="${e.target.result}" class="img-fluid" alt="Uploaded Image">
    //                     </div>
    //                 </div>
    //             `;
    //             $imgContainer.append(imgHtml);
    //         };
    //         reader.readAsDataURL(file);
    //     });
    // };
    // Handle file input change
    $fileInput.on("change", function (e) {
        const files = e.target.files;
        uploadImages(files);
        $fileInput.val(""); // Clear input after handling files
    });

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
        uploadImages(files);
    });

    // Function to upload images via AJAX with order
    const uploadImages = (files) => {
        const formData = new FormData();

        // Add each image to FormData along with its order
        $.each(files, function (index, file) {
            if (!file.type.startsWith("image/")) return; // Skip non-image files
            formData.append("images[]", file); // Append the file
            formData.append("order[]", index); // Append the file's order
        });

        // Make the AJAX call to upload all the images at once
        $.ajax({
            url: uploadUrl,  // Replace with your server endpoint
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (data) {
                // Assuming the server returns the image details (id, url, etc.)
                $.each(data, function (index, image) {
                    const imgHtml = `
                        <div class="col-sm-3 position-relative mb-5">
                            <div class="image-wrap" data-id="${image.id}">
                                <button class="delete-icon" data-id="${image.id}">
                                    <i class="fa fa-trash" title="Remove"></i>
                                </button>
                                <img src="${image.image_url}" class="img-fluid" alt="Uploaded Image">
                            </div>
                        </div>
                    `;
                    $(".img-container").append(imgHtml);
                });
            },
            error: function (xhr, status, error) {
                console.error("Upload failed: " + error);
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