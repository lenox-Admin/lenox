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
</style>
<!-- Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel">
    <div class="modal-dialog modal-800" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="shareModalLabel">Share this Property</h4>
            </div>
            <div class="modal-body">
                <form id="shareForm" action="{{ url('/new-dashboard/favorite/share-property') }}">
                    @csrf
                    <input type="hidden" id="adId" name="adId">
                    <div class="property-details-popup">
                        <div class="property-img">
                            <img id="propertyImage" src="" alt="property">
                        </div>
                        <div class="property-info-container">
                            <h2 id="price-info">Call For Price</h2> <!-- This will be dynamically filled with price -->
                            <div class="property-info" id="property-info">
                                <!-- Dynamic Property Info -->
                            </div>
                            <div class="address-info" id="address-info">
                                <!-- Dynamic Address Info -->
                            </div>
                        </div>
                    </div>
                    @if(Auth::check())
                        <div class="form-group">
                            <label for="email">Email address*</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required>
                            <small id="emailHelp" class="form-text text-muted">Note: to send this property to multiple individuals, insert a semi-colon between each recipient's email address.</small>
                        </div>
                    @endif
                    <div class="share-on-social">
                        <h2>Share By</h2>
                        <div class="social-media">
                            <!-- Facebook -->
                            <a id="facebook-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/fb.svg') }}" alt="Facebook">
                            </a>

                            {{-- <!-- Instagram -->
                            <a id="instagram-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/instagram.svg') }}" alt="instagram">
                            </a> --}}

                            <!-- LinkedIn -->
                            <a id="linkedin-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/linkedin.svg') }}" alt="LinkedIn">
                            </a>

                            <!-- Pinterest -->
                            <a id="pinterest-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/pintrest-icon.svg') }}" alt="Pinterest">
                            </a>

                            <!-- X (formerly Twitter) -->
                            <a id="x-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/x-icon.svg') }}" alt="X (Twitter)">
                            </a>

                             <!-- WhatsApp -->
                             <a id="whatsapp-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/messanger.svg') }}" alt="WhatsApp">
                            </a>

                            <!-- Messenger -->
                            <a id="messenger-share" href="#" target="_blank">
                                <img src="{{ asset('assets/img/whatsapp.svg') }}" alt="Messenger">
                            </a>
                        </div>
                        <div class="share-link">
                            <a href="javascript:void(0);" id="get-shareable-link">
                                <img src="{{ asset('assets/img/link-icon.svg') }}" alt="Shareable Link">
                                Get shareable link
                            </a>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description" required></textarea>
                    </div> -->
                    @if(Auth::check())
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" id="send_me_copy" name="send_me_copy">
                                Send me copy
                            </label>
                        </div>
                        <p class="p-warning">1-800 Real Estate has taken a strong stance against the practice of sending unsolicited commercial emails, also known as "spam". Please send these emails only to people you know who would be interested in this property. If someone asks you not to send these emails to them, please comply.</p>
                        <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary blue-button">Submit</button>
                        </div>
                    @endif

                    <!-- Loader -->
                    <div id="loader" class="loader" style="display: none;"></div>

                    <!-- Message Box -->
                    <div id="messageBox" class="alert" style="display: none;"></div>

                </form>
            </div>
        </div>
    </div>
</div>