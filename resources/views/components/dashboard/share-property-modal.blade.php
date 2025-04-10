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
                            <h2 id="price-info">$1,150,000</h2> <!-- This will be dynamically filled with price -->
                            <div class="property-info" id="property-info">
                                <!-- Dynamic Property Info -->
                            </div>
                            <div class="address-info" id="address-info">
                                <!-- Dynamic Address Info -->
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email address*</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required>
                        <small id="emailHelp" class="form-text text-muted">Note: to send this property to multiple individuals, insert a semi-colon between each recipient's email address.</small>
                    </div>
                    <div class="share-on-social">
                        <h2>Share By</h2>
                        <div class="social-media">
                            <a href="https://www.facebook.com/gentrymovingandstorageri/" target="_blank"><img src="{{ asset('assets/img/fb.svg') }}"></a>
                            <a href="https://www.instagram.com/gentrymoving/" target="_blank"><img src="{{ asset('assets/img/instagram.svg') }}"></a>
                            <a href="https://www.linkedin.com/in/gabefrancisrentprov/" target="_blank"><img src="{{ asset('assets/img/linkedin.svg') }}"></a>
                            <a href="https://x.com/i/flow/login?redirect_after_login=%2Fgentrymoving" target="_blank"><img src="{{ asset('assets/img/x-icon.svg') }}"></a>
                            <a href="https://www.pinterest.com/atlasobscura/" target="_blank"><img src="{{ asset('assets/img/pintrest-icon.svg') }}"></a>
                            <!-- <a href="https://www.tiktok.com/@dudewiththeredglasses" target="_blank"><img src="{{ asset('assets/img/tiktok-icon.svg') }}"></a> -->
                            <a href="#" target="_blank"><img src="{{ asset('assets/img/whatsapp.svg') }}"></a>
                            <a href="#" target="_blank"><img src="{{ asset('assets/img/messanger.svg') }}"></a>
                        </div>
                        <div class="share-link">
                            <a href="#" target="_blank"><img src="{{ asset('assets/img/link-icon.svg') }}"> Get shareable link</a>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description" required></textarea>
                    </div> -->
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" id="send_me_copy" name="send_me_copy">
                            Send me copy
                        </label>
                    </div>
                    <p class="p-warning">Lenox Properties has taken a strong stance against the practice of sending unsolicited commercial emails, also known as "spam". Please send these emails only to people you know who would be interested in this property. If someone asks you not to send these emails to them, please comply.</p>
                    <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary blue-button">Submit</button>
                    </div>
                    
                    <!-- Loader -->
                    <div id="loader" class="loader" style="display: none;"></div>

                    <!-- Message Box -->
                    <div id="messageBox" class="alert" style="display: none;"></div>

                </form>
            </div>
        </div>
    </div>
</div>