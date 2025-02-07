var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

$('input[name="user_type"]').on('click', function() {
    if($(this).val() == 'seller_select') {
        showTab(1);  // Assuming showTab handles switching to the seller tab
    } else if($(this).val() == 'prof') {
        // Enable fields in the Landlord form and disable fields in the Realtor form
        addTab($('#businessOwnerFormTab'));
        removeTab($('#realtorFormTab'));
        removeTab($('#landlordFormTab'));
        showTab(2);
    } else if($(this).val() == 'saveuser') {
        $("#submit-btn").trigger("click");
    } else {
        if($(this).val() == 'agent') {
            addTab($('#realtorFormTab'));
            removeTab($('#landlordFormTab'));
            removeTab($('#businessOwnerFormTab'));
        } else if($(this).val() == 'landlord') {
            // Enable fields in the Landlord form and disable fields in the Realtor form
            addTab($('#landlordFormTab'));
            removeTab($('#realtorFormTab'));
            removeTab($('#businessOwnerFormTab'));
        }
        // Move to the next tab (if applicable)
        showTab(++currentTab);
    }
});

$("#select-professional").change(function () {
    if ($(this).val() == "contractors") {
        $("#subcat_wrap").show().find('input, textarea, select').prop('disabled', false);
    } else {
        $("#subcat_wrap").hide().find('input, textarea, select').prop('disabled', true);
    }
});

function removeTab(element) {
    element.removeClass('tab').find('input, textarea, select').prop('disabled', true);
}

function addTab(element) {
    element.addClass('tab').find('input, textarea, select').prop('disabled', false);
}


$('.back-btn').on('click', function(e) {
    e.preventDefault();
    if((currentTab == 2) && ($('input[name="user_type"]:checked').val() == 'prof')) {
        showTab(0);
    } else {
        showTab(--currentTab);
    }
    $('input, select').each(function() {
        $(this).removeClass('is-invalid');
        $(this).next('.invalid-feedback').hide();
    });
});


$('.next-btn-click').on('click', function(e) {
    e.preventDefault()
          
    if(validateCurrentTab($(this))) {
        showTab(++currentTab);
    }
});

function validateCurrentTab($this) {
    $('input, select').each(function() {
        $(this).removeClass('is-invalid');
        $(this).next('.invalid-feedback').hide();
    });
    let valid = true;        
    $this.closest('.tab').find('input[required]:not(:disabled), select[required]:not(:disabled)').each(function() {    
        if (!$(this).val()) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').show(); // Ensure there's a span or element with a class 'invalid-feedback'
            valid = false;
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').hide();
        }
    });
    $this.closest('.tab').find('.url-input').each(function() {        
        if ($(this).val() && $(this).hasClass('url-input') && !isValidUrl($(this).val())) {            
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').show();
            valid = false;
        }
    });

    return valid;
}

function showTab(n) {
    // This function will display the specified tab of the form...
    $('.tab').removeClass('active');
    $('.tab').eq(n).addClass('active');

    document.body.scrollTop = document.documentElement.scrollTop = 0;
    currentTab = n;
}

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