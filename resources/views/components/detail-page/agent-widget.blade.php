<div class="col-sm-12 pt-0 {{ (@$fullInfo) ? 'col-md-12' : 'col-md-6' }}">

    <div class="user-details {{ (@$fullInfo) ? 'bottom-user-details' : '' }}">
        <div class="img-container">
            <div class="owner-image">
                <img src="{{ $ad->user->get_photo() }}"
                    alt="user image">
            </div>
            <div class="owner-company">
                @if (!empty($ad->user->agent_logo))
                    <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo">
                @else
                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                @endif
            </div>
        </div>
        @if (@$fullInfo)
            <div class="agent-section w-100">
                <div class="dflex">
                    <div class="left-item">
                        @php
                            $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
                        @endphp
                        <h4>{{ ucwords(@$ad->user->full_name) }}</h4>
                        <p>{{ $ad->rent_or_sale_by_text }}</p>
                        <p>{{ ucwords(@$ad->user->company) }}</p>
                        <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>
                    </div>
                    @if (@$fullInfo)    
                        <div class="right-item">
                            @if ($ad->user->is_agent())                                
                                <a href="{{ route('agent_ad', $ad->user->id) }}" target="_blank" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            @endif
                            <a href="#replyByEmail" data-toggle="modal" class="btn btn-small btn-primary-bordered">Contact {{ $userType }}</a>
                        </div>
                    @endif
                </div>
                <div class="social-media">
                    @if (!empty($ad->user->facebook))
                        <a href="{{ $ad->user->facebook }}" target="_blank"><img src="{{ asset('assets/img/fb.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->instagram))
                        <a href="{{ $ad->user->instagram }}" target="_blank"><img src="{{ asset('assets/img/instagram.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->linkedin))
                        <a href="{{ $ad->user->linkedin }}" target="_blank"><img src="{{ asset('assets/img/linkedin.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->twitter))
                        <a href="{{ $ad->user->twitter }}" target="_blank"><img src="{{ asset('assets/img/x-icon.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->pintrest))
                        <a href="{{ $ad->user->pintrest }}" target="_blank"><img src="{{ asset('assets/img/pintrest-icon.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->tiktok))
                        <a href="{{ $ad->user->tiktok }}" target="_blank"><img src="{{ asset('assets/img/tiktok-icon.svg') }}" /></a>
                    @endif
                </div>
            </div>
        @else
            <div class="agent-section">
                <div class="dflex">
                    <div class="left-item">
                        @php
                            $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
                        @endphp
                        <h4>{{ ucwords(@$ad->user->full_name) }}</h4>
                        <p>{{ $ad->rent_or_sale_by_text }}</p>
                        <p>{{ ucwords(@$ad->user->company) }}</p>
                        <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>

                        <a href="#replyByEmail" data-toggle="modal" class="btn btn-small btn-primary-bordered">Contact {{ $userType }}</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

@if (@$fullInfo && !empty($ad->user->description))
    <p class="more-additional-details mt-5">
        {{ $ad->user->description }}
    </p>
@endif
</div>