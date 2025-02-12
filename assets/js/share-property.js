$(document).ready(function() {
    var adIdInput = $('#adId');
    var loader = $('#loader');
    var messageBox = $('#messageBox');
    var formElements = $('#shareForm :input');

    $(document).on('click', '.share-dropdown .share-button', function() {        
        adIdInput.val($(this).attr('id'));
    });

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