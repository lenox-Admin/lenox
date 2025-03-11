<div class="modal fade" id="reportAdModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">@lang('app.report_ad_title')</h4>
            </div>
            <div class="modal-body">

                <p>@lang('app.report_ad_description')</p>

                <form>

                    <div class="form-group">
                        <label class="control-label">@lang('app.reason'):</label>
                        <select class="form-control" name="reason">
                            <option value="">@lang('app.select_a_reason')</option>
                            <option value="unavailable">@lang('app.item_sold_unavailable')</option>
                            <option value="fraud">@lang('app.fraud')</option>
                            <option value="duplicate">@lang('app.duplicate')</option>
                            <option value="spam">@lang('app.spam')</option>
                            <option value="wrong_category">@lang('app.wrong_category')</option>
                            <option value="offensive">@lang('app.offensive')</option>
                            <option value="other">@lang('app.other')</option>
                        </select>

                        <div id="reason_info"></div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="control-label">@lang('app.email'):</label>
                        <input type="text" class="form-control" id="email" name="email">
                        <div id="email_info"></div>

                    </div>
                    <div class="form-group">
                        <label for="message-text" class="control-label">@lang('app.message'):</label>
                        <textarea class="form-control" id="message" name="message"></textarea>
                        <div id="message_info"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('app.close')</button>
                <button type="button" class="btn btn-primary" id="report_ad">@lang('app.report_ad')</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="replyByEmail" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"></h4>
            </div>

            <form action="" id="replyByEmailForm" method="post"> @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name" class="control-label">@lang('app.name'):</label>
                        <input type="text" class="form-control" id="name" name="name" data-validation="required">
                    </div>

                    <div class="form-group">
                        <label for="email" class="control-label">@lang('app.email'):</label>
                        <input type="text" class="form-control" id="email" name="email">
                    </div>

                    <div class="form-group">
                        <label for="phone_number" class="control-label">@lang('app.phone_number'):</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number">
                    </div>

                    <div class="form-group">
                        <label for="message-text" class="control-label">@lang('app.message'):</label>
                        <textarea class="form-control" id="message" name="message"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <input type="hidden" name="ad_id" value="{{ $ad->id }}" />
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('app.close')</button>
                    <button type="submit" class="btn btn-primary" id="reply_by_email_btn">@lang('app.send_email')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="shareByEmail" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">@lang('app.embedded_preview')</h4>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="embedded_width" class="control-label">@lang('app.embedded_width'):</label>
                            <input type="number" class="form-control" id="embedded_width" name="embedded_width" value="300" placeholder="@lang('app.embedded_width')">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <label for="embedded_height" class="control-label">@lang('app.embedded_height'):</label>
                        <input type="number" class="form-control" id="embedded_height" name="embedded_height" value="460" placeholder="@lang('app.embedded_width')">
                    </div>
                </div>

                <div class="form-group">
                    <label for="message-text" class="control-label">@lang('app.embedded_code'):</label>
                    <textarea class="form-control" readonly id="embedded_code">{{'<iframe src="'.route('embedded_ad', $ad->slug).'" style="border:0;width:300px;height:460px;"></iframe>'}}</textarea>
                </div>

                <div class="form-group">
                    <iframe src="{{ route('embedded_ad', $ad->slug) }}" style="border:0;width:300px;height:460px;"></iframe>
                </div>
            </div>

        </div>
    </div>
</div>