<style>
label#email-error {
    color: red;
    display: block;
}
.form-group label {
    font-weight: 700;
    color: #000000;
    margin-bottom: 8px;
}
label {
    font-weight: 600;
    font-size: 14px;
    line-height: 25px;
    color: #000000;
    overflow-x: hidden !important;
    -webkit-font-smoothing: antialiased;
    margin-bottom: 0;
}
label {
    display: inline-block;
    max-width: 100%;
    margin-bottom: 5px;
    font-weight: 700;
}
.modal-body {
    position: relative;
    padding: 15px;
}
.modal-header {
    min-height: 16.43px;
    padding: 15px;
    border-bottom: 1px solid #e5e5e5;
}
.modal-content {
    padding: 20px;
}
p.p-warning {
    background: none;
    padding: 0;
}
.property-img img {
    width: 210px;
    height: 210px;
    border-radius: 100%;
}
.property-details-popup .address-info{
    margin-top: 10px;
}
</style>
<form id="shareForm" action="{{ url('/new-dashboard/favorite/share-agent') }}" method="POST" novalidate>
    @csrf
    <input type="hidden" id="agent_id" name="agent_id" value="{{$user->id}}">
    <div class="property-details-popup">
        <div class="property-img">
            <img id="agentImage" src="{{ $user->get_photo() }}" alt="agent">
        </div>
        <div class="property-info-container">
            <div class="property-info" id="agent-info">
                <h2 id="price-info">{{ !empty($user->full_name) ? $user->full_name : $user->name }}</h4>
            </div>
            <div class="address-info" id="address-info">
                {{ ucwords($user->company) }}
                <br/><br/>{{ formatPhoneNumber($user->mobile) }}
            </div>
            <div class="address-info" id="address-info">
                @php
                    $addressParts = array_filter([
                        $user->street_num,
                        $user->street_name,
                        $user->street_type
                    ]);
                    $addressLine1 = implode(' ', $addressParts);

                    $cityState = trim("{$user->city}, {$user->state}", ', ');
                    $zipcode = $user->zipcode;

                    $hasAddress = $addressLine1 || $cityState || $zipcode;
                @endphp

                @if ($hasAddress)
                    {{ $addressLine1 ? $addressLine1 : '' }}<br>
                    {{ $cityState ? $cityState : '' }}<br>
                    {{ $zipcode ? $zipcode : '' }}
                @else
                    -
                @endif
                <!-- Dynamic Address Info -->
            </div>
        </div>
    </div>
    @if(Auth::check())
    <div class="form-group">
        <label for="email">Email address*</label>
        <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required>
        <small id="emailHelp" class="form-text text-muted">Note: to send this agent to multiple individuals, insert a semi-colon between each recipient's email address.</small>
    </div>
    @endif
    <div class="share-on-social">
        <h2>Share By</h2>
        @php
            $agentId = $user->id; // Or dynamically: $agent->id
            $fullUrl = url("/agent/{$agentId}");
            $encodedUrl = urlencode($fullUrl);
        @endphp
        <div class="social-media">
            <!-- Facebook -->
            <a id="facebook-share" href="https://www.facebook.com/sharer/sharer.php?u={{$encodedUrl}}" target="_blank">
                <img src="{{ asset('assets/img/fb.svg') }}" alt="Facebook">
            </a>

            <!-- LinkedIn -->
            <a id="linkedin-share" href="https://www.linkedin.com/shareArticle?mini=true&url={{$encodedUrl}}" target="_blank">
                <img src="{{ asset('assets/img/linkedin.svg') }}" alt="LinkedIn">
            </a>

            <!-- Pinterest -->
            <a id="pinterest-share" href="https://pinterest.com/pin/create/button/?url={{$encodedUrl}}" target="_blank">
                <img src="{{ asset('assets/img/pintrest-icon.svg') }}" alt="Pinterest">
            </a>

            <!-- X (formerly Twitter) -->
            <a id="x-share" href="https://x.com/intent/tweet?url={{$encodedUrl}}" target="_blank">
                <img src="{{ asset('assets/img/x-icon.svg') }}" alt="X (Twitter)">
            </a>

            <!-- WhatsApp -->
            <a id="whatsapp-share" href="https://wa.me/?text={{$encodedUrl}}" target="_blank">
                <img src="{{ asset('assets/img/messanger.svg') }}" alt="WhatsApp">
            </a>

            <!-- Messenger -->
            <a id="messenger-share" href="https://www.messenger.com/t/?text={{$encodedUrl}}" target="_blank">
                <img src="{{ asset('assets/img/whatsapp.svg') }}" alt="Messenger">
            </a>
        </div>
        <div class="share-link">
            <a href="javascript:void(0);" id="get-shareable-link" data-url="{{$fullUrl}}">
                <img src="{{ asset('assets/img/link-icon.svg') }}" alt="Shareable Link">
                Get shareable link
            </a>
        </div>
    </div>
    @if(Auth::check())
        <div class="checkbox">
            <label>
                <input type="checkbox" id="send_me_copy" name="send_me_copy">
                Send me copy
            </label>
        </div>
        <p class="p-warning">1-800 Real Estate has taken a strong stance against the practice of sending unsolicited commercial emails, also known as "spam". Please send these emails only to people you know who would be interested in this agent. If someone asks you not to send these emails to them, please comply.</p>
        <div class="text-center mt-5">
            <button type="button" class="btn btn-primary blue-button submit_user" id="submitShareForm">Submit</button>
        </div>
    @endif

    <!-- Loader -->
    <div id="loader" class="loader" style="display: none;"></div>

    <!-- Message Box -->
    <div id="messageBox" class="alert" style="display: none;"></div>

</form>

<script>
var loader = $('#loader');
var messageBox = $('#messageBox');

// Shareable link copy
$(document).off('click', '#get-shareable-link').on('click', '#get-shareable-link', function() {
    var shareUrl = this.getAttribute('data-url');

    // Modern Clipboard API
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(shareUrl).then(function () {
            alert("URL copied to clipboard!");
        }).catch(function (err) {
            alert("Failed to copy: " + err);
        });
    } else {
        // Fallback for insecure context or unsupported browsers
        let textArea = document.createElement("textarea");
        textArea.value = shareUrl;
        textArea.style.position = "fixed"; // prevent scroll jump
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.opacity = "0";

        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            let successful = document.execCommand('copy');
            alert(successful ? "URL copied to clipboard!" : "Copy failed.");
        } catch (err) {
            alert('Fallback: Copy not supported');
        }

        document.body.removeChild(textArea);
    }
});

// Add custom validation method once
if (typeof $.validator !== 'undefined' && !$.validator.methods.multipleMails) {
    $.validator.addMethod("multipleMails", function(value, element) {
        return this.optional(element) || value.split(';').every(function(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
        });
    }, "Please enter valid email addresses separated by semicolons.");
}

// Set up validation once per form
if ($('#shareForm').length && !$('#shareForm').data('validator')) {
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
        }
    });
}

// Unbind any previous click handlers before binding new one (prevents multiple submissions)
$(document).off('click', '#submitShareForm').on('click', '#submitShareForm', function () {
    const form = $("#shareForm");
    var formData = form.serialize();

    if (form.valid()) {
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            success: function (response) {
                if (response.success) {
                    messageBox
                        .removeClass('alert-danger')
                        .addClass('alert-success')
                        .text('Agent shared successfully!')
                        .fadeIn();

                    form.trigger('reset');

                    setTimeout(function() {
                        $('#shareAgentModal').modal('hide');
                        messageBox.hide();
                    }, 2000);
                } else {
                    messageBox
                        .removeClass('alert-success')
                        .addClass('alert-danger')
                        .text('Error sharing property. Please try again.')
                        .fadeIn();
                }
            },
            error: function (xhr) {
                // ❌ Error handling
                alert("Something went wrong!");
            }
        });
    } else {
        console.log("Form not valid");
    }
});
</script>