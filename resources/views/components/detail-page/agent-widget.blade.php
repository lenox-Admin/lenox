<div class="col-md-6 col-sm-12 pt-0">
    <div class="user-details">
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
        <div class="agent-section">
            @php
                $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
            @endphp
            <p>{{ $ad->rent_or_sale_by_text }}</p>
            <h4>{{ ucwords(@$ad->user->name) }}</h4>
            <p>{{ ucwords(@$ad->user->company) }}</p>
            <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>
            <a href="#replyByEmail" data-toggle="modal" class="btn btn-small btn-primary-bordered">Contact {{ $userType }}</a>
        </div>
    </div>
</div>