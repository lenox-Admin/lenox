<div class="col-md-5 equal-height">
    <div class="firm-details equal-height">
        <div class="firm-top">
            <div class="firm-logo">
                <img src="{{ $user->get_agent_logo() }}" alt="logo">
            </div>
        </div>
        <div class="firm-address">
            <p>{{ ucwords($user->company) }}</p>
            <p> {{ abbreviateAddress(
            trim(
                ($user->street_num ? $user->street_num . ' ' : '') .
                ($user->street_name ? $user->street_name . ' ' : '') .
                ($user->street_type_text ? $user->street_type_text . "\n" : '') .
                ($user->city ? $user->city : '') .
                ($user->state || $user->zipcode ? 
                    ($user->city ? ', ' : '') . // only add comma if city exists
                    ($user->state ? ' ' . $user->state : '') . 
                    ($user->zipcode ? ' ' . $user->zipcode : '') 
                : '')
            )
        ) }}</p>
            <p class="d-flex align-items-center" style="gap: 10px">
                <img src="{{ asset('assets/img/Phone.svg') }}" alt="Phone">
                <a href="Tel: {{ $user->mobile }}">{{ $user->mobile }}</a>
            </p>

            @if (!empty($user->office) && strlen(preg_replace('/\D/', '', $user->office)) >= 10)
                <p class="d-flex align-items-center" style="gap: 10px">
                    <img src="{{ asset('assets/img/Phone.svg') }}" alt="Phone">
                    <a href="Tel: {{ $user->office }}">{{ $user->office }}</a>
                </p>
            @endif

            @if (!empty($user->website))                                      
                <p class="d-flex align-items-center" style="gap:8px; margin-top: 7px;">
                    <img src="{{ asset('assets/img/Globe.svg') }}" alt="website"> 
                    <a href="{{ getWebsiteUrl($user->website) }}" target="_blank" rel="noopener noreferrer" class="btn btn-small btn-primary">Website</a>
                </p>
            @endif
            <div class="firm-social-media">
                @if (!empty($user->facebook))
                    <a href="{{ $user->facebook }}" target="_blank"><img src="{{ asset('assets/img/fb.svg') }}" /></a>
                @endif
                @if (!empty($user->instagram))
                    <a href="{{ $user->instagram }}" target="_blank"><img src="{{ asset('assets/img/instagram.svg') }}" /></a>
                @endif
                @if (!empty($user->linkedin))
                    <a href="{{ $user->linkedin }}" target="_blank"><img src="{{ asset('assets/img/linkedin.svg') }}" /></a>
                @endif
                @if (!empty($user->twitter))
                    <a href="{{ $user->twitter }}" target="_blank"><img src="{{ asset('assets/img/x-icon.svg') }}" /></a>
                @endif
                @if (!empty($user->pintrest))
                    <a href="{{ $user->pintrest }}" target="_blank"><img src="{{ asset('assets/img/pintrest-icon.svg') }}" /></a>
                @endif
                @if (!empty($user->tiktok))
                    <a href="{{ $user->tiktok }}" target="_blank"><img src="{{ asset('assets/img/tiktok-icon.svg') }}" /></a>
                @endif
            </div>
        </div>
        <div class="firm-bottom">
            {{-- <button type="submit" class="btn btn-primary btn-block btn-dark-blue mt-4"
                id="calchomenote">Email Me</button> --}}
            <a href="#replyByEmail" data-toggle="modal" class="btn btn-primary btn-block btn-dark-blue mt-4">Email Me</a>

        </div>
    </div>
</div>