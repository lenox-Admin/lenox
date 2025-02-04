// Handle social media share actions
$(document).on('click', '.share-option', function(e) {
    e.preventDefault();

    // Get the ad slug from the parent row
    var row = $(this).closest('td');
    var shareUrl = row.data('share-url'); // Retrieve ad slug from row's data attribute

    // Construct the current URL for the ad (replace with your route logic if needed)
    var shareText = "Check out this amazing property!"; // Customize share text as needed

    var platform = $(this).data('platform');
    
    switch(platform) {
        case 'facebook':
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(shareUrl), '_blank');
            break;
        case 'x':
        case 'twitter': // Keeping 'twitter' for compatibility
            window.open('https://x.com/intent/tweet?url=' + encodeURIComponent(shareUrl) + '&text=' + encodeURIComponent(shareText), '_blank');
            break;
                
        case 'linkedin':
            window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(shareUrl) + '&title=' + encodeURIComponent(shareText), '_blank');
            break;
        case 'pinterest':
            window.open('https://pinterest.com/pin/create/button/?url=' + encodeURIComponent(shareUrl), '_blank');
            break;
        case 'email':
            var emailText = "Property Url: " + shareUrl;
            copyToClipboard(emailText);
            window.location.href = 'mailto:?subject='+shareText+'&html-body=' + encodeURIComponent(shareUrl);
            break;
        case 'whatsapp':
            var whatsappMessage = encodeURIComponent("Check this out: " + shareUrl);
            var whatsappLink = "https://wa.me/?text=" + whatsappMessage;
            window.open(whatsappLink, '_blank');
            break;
        case 'copy-url':
            copyToClipboard(shareUrl);
            break;
        default:
            console.log("Unknown platform");
            break;
    }
});

function copyToClipboard(shareUrl) {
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
}