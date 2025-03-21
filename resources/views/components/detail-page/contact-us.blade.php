<div class="row">
    <div class="col-md-12 col-sm-12 right-tenant-pane">
        <h3>Contact Now</h3>
        <form class="well contact-form" action="" id="replyByEmailNewForm" method="post"> 
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="name" class="control-label">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email" class="control-label">Email:</label>
                    <input type="text" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone_number" class="control-label">Phone number:</label>
                    <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                </div>

                <div class="form-group">
                    <label for="message-text" class="control-label">Message:</label>
                    <textarea class="form-control" id="message" name="message" required></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <input type="hidden" name="ad_id" value="{{ $ad->id }}">
                {{-- <button type="button" class="btn btn-primary-bordered" data-dismiss="modal">Close</button> --}}
                <button type="submit" class="btn btn-primary" id="reply_by_email_btn">Send Email</button>
            </div>
        </form>

    </div>
</div>