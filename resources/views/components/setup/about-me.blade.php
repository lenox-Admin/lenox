<!-- Tab 3: About Me -->
<div class="tab row">
    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
    <p class="center-line" id="aboutMeHeading">About Me
        <span></span>
    </p>
    <div class="company-container">
        <div class="col-sm-12" id="titleContainer">
            <div class="form-group">
                <label for="title-input-id" class="form-label">Title *</label>
                <input type="text" class="form-control limit-100" id="title-input-id" name="title" placeholder="Enter your title ex. Owner, Property Manager, Friend of the owner" maxlength="30" required>
                <div class="invalid-feedback">Please enter title</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="description-textarea" class="form-label">Description</label>
                <textarea name="description" class="form-control" id="description-textarea" name="description" cols="30" rows="10"></textarea>
                <div class="invalid-feedback">Please enter valid description.</div>
            </div>
        </div>
        <div class="col-sm-12 mt-3 mb-3" id="socialMediaDescription">
            <p><span>Enter your social media accounts to share your listings with one click to help get the word out. This will also allow potential clients to access all of your social media directly from your page.</span></p>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="fb-input-id" class="form-label">Facebook</label>
                <input type="text" class="form-control url-input" name="facebook" id="fb-input-id" placeholder="Enter Facebook URL">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="insta-input-id" class="form-label">Instagram</label>
                <input type="text" class="form-control url-input" name="instagram" id="insta-input-id" placeholder="Enter Instagram URL">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="twitter-input-id" class="form-label">Twitter</label>
                <input type="text" class="form-control url-input" name="twitter" id="twitter-input-id" placeholder="Enter Twitter URL">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="pintrest-input-id" class="form-label">Pinterest</label>
                <input type="text" class="form-control url-input" name="pintrest" id="pintrest-input-id" placeholder="Enter Pinteerest URL">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="linkedin-input-id" class="form-label">Linkedin</label>
                <input type="text" class="form-control url-input" name="linkedin" id="linkedin-input-id" placeholder="Enter Linkedin URL">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="tiktok-input-id" class="form-label">TikTok</label>
                <input type="text" class="form-control url-input" name="tiktok" id="tiktok-input-id" placeholder="Enter TikTok URL">
                <div class="invalid-feedback">Please enter a valid URL.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <button class="form-control next-btn" type="submit" id="submit-btn">Submit <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</div>

<script>
    const textarea = document.getElementById('description-textarea');
    const errorContainer = document.getElementById('ckeditor-error');
    const maxChars = 3000;
    const maxWordLength = 100;

    const editorInstance = CKEDITOR.replace('description-textarea', {
        on: {
            instanceReady: function (evt) {
                const editor = evt.editor;

                // Block typing if max characters reached (but allow delete/backspace)
                editor.on('key', function (e) {
                    const plainText = getPlainText(editor.getData());
                    const keyCode = e.data.keyCode;
                    const isDeleteKey = [8, 46].includes(keyCode); // Backspace/Delete
                    if (plainText.length >= maxChars && !isDeleteKey) {
                        e.cancel();
                        showValidationError('Input exceeds maximum character limit.');
                    }
                });

                // Truncate pasted content to max limit
                editor.on('paste', function (evt) {
                    const currentText = getPlainText(editor.getData());
                    const remaining = maxChars - currentText.length;

                    // Extract text from paste
                    const pastedText = evt.data.dataValue;
                    const pastedPlain = getPlainText(pastedText);

                    if (remaining <= 0) {
                        evt.cancel();
                        showValidationError('Input exceeds maximum character limit.');
                    } else if (pastedPlain.length > remaining) {
                        const allowedText = pastedPlain.substring(0, remaining);
                        evt.data.dataValue = CKEDITOR.tools.htmlEncode(allowedText).replace(/\n/g, '<br>'); // Safe encode
                        showValidationError('Pasted content was trimmed to fit character limit.');
                    }
                });

                editor.on('change', function () {
                    validateEditor();
                });
            }
        }
    });

    function validateEditor() {
        const editor = CKEDITOR.instances['description-textarea'];
        const data = editor.getData();
        const textOnly = getPlainText(data);
        const $ckeditorWrapper = $(textarea).closest('.form-group').find('.cke_editor_description-textarea');

        let errorMsg = '';

        if (textOnly.length > maxChars) {
            errorMsg = 'Input exceeds maximum character limit.';
        } else if (hasLongWord(textOnly, maxWordLength)) {
            errorMsg = 'Input contains a word that is too long.';
        }

        if (errorMsg) {
            showValidationError(errorMsg);
            $ckeditorWrapper.addClass('is-invalid');
        } else {
            hideValidationError();
            $ckeditorWrapper.removeClass('is-invalid');
        }
    }

    function showValidationError(message) {
        if (errorContainer) {
            errorContainer.textContent = message;
            errorContainer.style.display = 'block';
        }
    }

    function hideValidationError() {
        if (errorContainer) {
            errorContainer.style.display = 'none';
        }
    }

    function getPlainText(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

    function hasLongWord(text, limit) {
        return text.split(/\s+/).some(word => word.length > limit);
    }
</script>