<div class="modal fade" id="reportAdModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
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
                <div class="row">
                    <div class="col-md-6">
                    <!-- @if (!empty($ad->user->agent_logo))
                        <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo" style="width: 75px; float: left; border: 1px solid black; border-radius: 50%;">
                    @else
                        <img src="{{ asset('assets/img/logo.svg') }}" alt="logo" style="width: 75px; float: left; border: 1px solid black;">
                    @endif -->
                    <img src="{{ asset('assets/img/logo.svg') }}" alt="logo" style="float: left; ">

                    </div>
                    <div class="col-md-6">
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('app.close')</button>
                <button type="button" class="btn btn-primary" id="report_ad">@lang('app.report_ad')</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade contact-agent w-75" id="replyByEmail" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h2 class="modal-title">Contact Agent</h2>
            </div>

            <div class="modal-body">
                <div class="agent-details-popup">
                    <div class="row">
                        <div class="col-md-3 col-sm-3">
                            <div class="img-container">
                                <div class="owner-image">
                                    <img class="w-100" src="{{ $ad->user->get_photo() }}" alt="agent pic" />
                                </div>
                                <div class="owner-company">
                                    @if (!empty($ad->user->agent_logo))
                                        <img class="w-100" src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}"
                                            alt="logo">
                                    @else
                                        <img class="w-100" src="{{ asset('assets/img/lenox-round-logo.svg') }}"
                                            alt="logo">
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 col-sm-9">
                            <h3 style="font-weight: 450; color: #2A4089; font-size: 24px">Contact
                                {{ ucwords($ad->user->full_name) }} for additional information or to schedule a showing</h3>
                        </div>
                    </div>
                </div>
                <form action="" id="replyByEmailForm" method="post">@csrf
                    <div class="d-flex rowfirst">
                        <div class="form-group">
                            <label for="name" class="control-label">@lang('app.name'):</label>
                            <input type="text" placeholder="Enter Name" class="form-control" id="name"
                                name="name" data-validation="required">
                        </div>

                        <div class="form-group">
                            <label for="email" class="control-label">@lang('app.email'):</label>
                            <input type="text" placeholder="Enter email" class="form-control" id="email"
                                name="email">
                        </div>

                        <div class="form-group">
                            <label for="phone_number" class="control-label">@lang('app.phone_number'):</label>
                            <input type="tel" placeholder="Enter phone number" class="form-control mobile"
                                pattern="^\+?[\d\s\-\(\)]{10,20}$"
                                id="phone_number" name="phone_number">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message-text" class="control-label">@lang('app.message'):</label>
                        <textarea class="form-control" placeholder="Writer message" id="message" name="message"></textarea>
                    </div>
                    <p class="terms">By clicking “Send” below you are agreeing to the 1-800Realestate.com <a
                            href="{{ url('/page/terms-and-conditions') }}"
                            style="color: #2A4089;">Terms of Use</a> and <a
                            href="{{ url('/page/privacy-policy') }}"
                            style="color: #2A4089; text-decoration: none;">Privacy
                            Policy</a>. </p>

                    <div>
                        <input type="hidden" name="ad_id" value="{{ $ad->id }}" />
                        <button type="submit" class="btn btn-primary"
                            id="reply_by_email_btn">@lang('app.send_email')</button>
                    </div>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="shareByEmail" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">@lang('app.embedded_preview')</h4>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="embedded_width" class="control-label">@lang('app.embedded_width'):</label>
                            <input type="number" class="form-control" id="embedded_width" name="embedded_width"
                                value="300" placeholder="@lang('app.embedded_width')">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <label for="embedded_height" class="control-label">@lang('app.embedded_height'):</label>
                        <input type="number" class="form-control" id="embedded_height" name="embedded_height"
                            value="460" placeholder="@lang('app.embedded_width')">
                    </div>
                </div>

                <div class="form-group">
                    <label for="message-text" class="control-label">@lang('app.embedded_code'):</label>
                    <textarea class="form-control" readonly id="embedded_code">{{ '<iframe src="' . route('embedded_ad', $ad->slug) . '" style="border:0;width:300px;height:460px;"></iframe>' }}</textarea>
                </div>

                <div class="form-group">
                    <iframe src="{{ route('embedded_ad', $ad->slug) }}"
                        style="border:0;width:300px;height:460px;"></iframe>
                </div>
            </div>

        </div>
    </div>
</div>
