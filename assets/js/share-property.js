$(document).ready(function() {
    var adIdInput = $('#adId');
    var loader = $('#loader');
    var messageBox = $('#messageBox');
    var formElements = $('#shareForm :input');

    $(document).on('click', '.share-button', function() {
        const adData = $(this).data('ad');
        const ad = (typeof adData === 'string') ? JSON.parse(adData) : adData;
    
        // Set address
        let address = '';
        if (ad.address) address += ad.address;
        if (ad.city) address += `, ${ad.city}`;
        if (ad.state) address += `, ${ad.state}`;
        if (ad.zip) address += ` ${ad.zip}`;
    
        // Populate the modal with dynamic content
        $('#adId').val(ad.id);
        $('#propertyImage').attr('src', ad.image);
        $('#address-info').text(address);
        
        // Set price dynamically
        const price = ad.price ? `$${ad.price.toLocaleString()}` : 'Price not available';
        $('#price-info').text(price);  // Dynamically set the price
        
        // Handle different categories
        if (['commercial_rental', 'commercial_sale', 'land_sale'].includes(ad.category)) {
            // Land Sale
            if (ad.category === 'land_sale' && ad.lot_size) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${formatNumber(ad.lot_size)}</div>
                        <p>${ad.lot_size_unit === 'acre' ? 'acre' : 'sq. ft.'}</p>
                    </div>
                `);
            }

            // Commercial Rental
            if (ad.category === 'commercial_rental' && ad.space_available) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${formatNumber(ad.space_available)}</div>
                        <p>available Sq Ft</p>
                    </div>
                `);
            }

            // Commercial Sale
            if (ad.category === 'commercial_sale' && ad.building_size) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${formatNumber(ad.building_size)}</div>
                        <p>Sq Ft</p>
                    </div>
                `);
            }
        } else {
            // Residential or Condo (handling beds, baths, sq.ft.)
            if (ad.beds) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${ad.beds === 0 ? 'Studio' : ad.beds}</div>
                        <p>bed</p>
                    </div>
                `);
            }

            let baths = ad.attached_bath + (ad.half_bath ? ad.half_bath * 0.5 : 0);
            if (baths) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${baths}</div>
                        <p>bath</p>
                    </div>
                `);
            }

            if (ad.square_unit_space) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${formatNumber(ad.ad.square_unit_space)}</div>
                        <p>sq.ft.</p>
                    </div>
                `);
            }
        }

        // Handle social media shareable link dynamically
        const shareUrl = ad.detail_page; // Using the dynamic 'detail_page' URL
        const shareText = `Check out this property: ${ad.title}`;
        
        // Facebook
        $('#facebook-share').attr('href', `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}&quote=${encodeURIComponent(shareText)}`);
        
        // Twitter
        $('#twitter-share').attr('href', `https://twitter.com/intent/tweet?url=${encodeURIComponent(shareUrl)}&text=${encodeURIComponent(shareText)}`);
        
        // LinkedIn
        $('#linkedin-share').attr('href', `https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(shareUrl)}&title=${encodeURIComponent(ad.title)}`);
        
        // Pinterest
        $('#pinterest-share').attr('href', `https://pinterest.com/pin/create/button/?url=${encodeURIComponent(shareUrl)}&media=${encodeURIComponent(ad.image)}&description=${encodeURIComponent(shareText)}`);
        
        // WhatsApp
        $('#whatsapp-share').attr('href', `https://wa.me/?text=${encodeURIComponent(shareText + ' ' + shareUrl)}`);
        
        // X (formerly Twitter)
        $('#x-share').attr('href', `https://x.com/intent/tweet?url=${encodeURIComponent(shareUrl)}&text=${encodeURIComponent(shareText)}`);
        
        // Messenger (Redirect to Messenger app with message)
        $('#messenger-share').attr('href', `https://www.messenger.com/t/?text=${encodeURIComponent(shareText + ' ' + shareUrl)}`);
        $('#get-shareable-link').attr('data-url', shareUrl);

        // Handle the modal visibility
        $('#shareModal').modal('show');
    });  
    
    // Helper function to format the number
    function formatNumber(number) {
        return number.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    }

    $(document).on('click', '#get-shareable-link', function() {
        const shareUrl = $(this).attr('data-url');  // Get the stored URL from data attribute
        
        // Attempt to copy URL to clipboard with fallback for unsupported browsers
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(shareUrl).then(function() {
                alert("URL copied to clipboard!");
            }).catch(function(err) {
                alert("Failed to copy URL: " + err);
            });
        } else {
            // Fallback for browsers that don't support Clipboard API
            var textArea = document.createElement('textarea');
            textArea.value = shareUrl;
            document.body.appendChild(textArea);
            textArea.select();
            try {
                var successful = document.execCommand('copy');
                alert("URL copied to clipboard!");
            } catch (err) {
                alert('Fallback: Unable to copy URL');
            }
            document.body.removeChild(textArea);
        }
    });
          
    
    if($.validator) {
        $.validator.addMethod("multipleMails", function(value, element) {
            if (this.optional(element)) {
                return true;
            }
            var emails = value.split(';');
            var valid = true;
            for (var i = 0; i < emails.length; i++) {
                value = emails[i].trim();
                valid = valid && $.validator.methods.email.call(this, value, element);
            }
            return valid;
        }, "Please enter valid email addresses separated by semicolons");
    }

    $("#shareForm").validate({
        rules: {
            email: {
                required: true,
                multipleMails: true
            },
            description: "required"
        },
        messages: {
            email: {
                required: "Please enter at least one email address",
                multipleMails: "Please enter valid email addresses separated by semicolons"
            },
            description: "Please enter a description"
        },
        submitHandler: function(form) {
            var formData = $(form).serialize();

            // Show loader and disable form elements
            loader.show();
            formElements.prop('disabled', true);
            messageBox.hide(); // Hide previous messages

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    loader.hide();
                    formElements.prop('disabled', false);

                    if (response.success) {
                        messageBox
                            .removeClass('alert-danger')
                            .addClass('alert-success')
                            .text('Property shared successfully!')
                            .fadeIn();

                        // Clear form fields
                        $('#email').val('');
                        $('#description').val('');
                        $('#send_me_copy').prop('checked', false);

                        setTimeout(function() {
                            $('#shareModal').modal('hide');
                            messageBox.hide();
                        }, 2000); // Hide modal after 2 sec
                    } else {
                        messageBox
                            .removeClass('alert-success')
                            .addClass('alert-danger')
                            .text('Error sharing property. Please try again.')
                            .fadeIn();
                    }
                },
                error: function(xhr, status, error) {
                    loader.hide();
                    formElements.prop('disabled', false);

                    messageBox
                        .removeClass('alert-success')
                        .addClass('alert-danger')
                        .text('An error occurred. Please try again.')
                        .fadeIn();
                }
            });
        }
    });
});