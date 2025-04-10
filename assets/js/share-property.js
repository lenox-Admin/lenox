$(document).ready(function() {
    var adIdInput = $('#adId');
    var loader = $('#loader');
    var messageBox = $('#messageBox');
    var formElements = $('#shareForm :input');

    $(document).on('click', '.share-dropdown .share-button', function() {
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
                        <div class="info-value">${ad.lot_size.toLocaleString()}</div>
                        <p>${ad.lot_size_unit === 'acre' ? 'acre' : 'sq. ft.'}</p>
                    </div>
                `);
            }

            // Commercial Rental
            if (ad.category === 'commercial_rental' && ad.space_available) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${ad.space_available.toLocaleString()}</div>
                        <p>available Sq Ft</p>
                    </div>
                `);
            }

            // Commercial Sale
            if (ad.category === 'commercial_sale' && ad.building_size) {
                $('#property-info').append(`
                    <div class="additional-info">
                        <div class="info-value">${ad.building_size.toLocaleString()}</div>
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
                        <div class="info-value">${ad.square_unit_space.toLocaleString()}</div>
                        <p>sq.ft.</p>
                    </div>
                `);
            }
        }
    
        // Handle the modal visibility
        $('#shareModal').modal('show');
    });    
    
    // Utility functions
    function infoBox(value, label) {
        return `
            <div class="additional-info">
                <div class="info-value">${value}</div>
                <p>${label}</p>
            </div>`;
    }
    
    function formatNumber(num) {
        return Number(num).toLocaleString();
    }    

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