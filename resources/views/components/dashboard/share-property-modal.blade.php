<!-- Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="shareModalLabel">SHARE THIS LISTING</h4>
            </div>
            <div class="modal-body">
                <form id="shareForm" action="{{ url('/new-dashboard/favorite/share-property') }}">
                    @csrf
                    <input type="hidden" id="adId" name="adId">
                    <div class="form-group">
                        <label for="email">Email address*</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required>
                        <small id="emailHelp" class="form-text text-muted">Note: to send this property to multiple individuals, insert a semi-colon between each recipient's email address.</small>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description" required></textarea>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" id="send_me_copy" name="send_me_copy">
                            Send me copy
                        </label>
                    </div>
                    <p class="p-warning">Lenox Properties has taken a strong stance against the practice of sending unsolicited commercial emails, also known as "spam". Please send these emails only to people you know who would be interested in this property. If someone asks you not to send these emails to them, please comply.</p>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <!-- Loader -->
                    <div id="loader" class="loader" style="display: none;"></div>

                    <!-- Message Box -->
                    <div id="messageBox" class="alert" style="display: none;"></div>

                </form>
            </div>
        </div>
    </div>
</div>