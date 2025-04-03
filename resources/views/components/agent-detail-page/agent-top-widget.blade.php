<div class="col-md-5">
    <div class="firm-details">
        <div class="firm-top">
            <div class="firm-logo">
                <img src="{{ $user->get_photo() }}" alt="logo">
            </div>
            <div class="firm-rating">
                <img src="{{ asset('assets/img/stars.png') }}" alt="stars">
                @if($user->ratings->count() != 0)
                    {{ $user->ratings->count() }} Reviews
                @else
                    (No reviews yet)
                @endif
            </div>
        </div>
        <div class="firm-address">
            <p>{{ ucwords($user->company) }}</p>
            <p> {{ abbreviateAddress($user->street_num . ' ' . $user->street_name . ' ' . $user->street_type_text . "\n" .
                $user->city . ', ' . $user->state . ' ' . $user->zipcode) }}</p>
            <p>
                <img src="{{ asset('assets/img/phone.svg') }}" alt="Phone">
                <a href="Tel: {{ $user->mobile }}">{{ $user->mobile }}</a>
            </p>
            @if (!empty($user->website))                                            
                <p>
                    <img src="{{ asset('assets/img/globe.svg') }}" alt="website"> 
                    <a href="{{ $user->website }}">{{ $user->website }}</a>
                </p>
            @endif
            <div class="firm-social-media">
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
        <div class="firm-bottom">
            {{-- <button type="submit" class="btn btn-primary btn-block btn-dark-blue mt-4"
                id="calchomenote">Email Me</button> --}}
            <a href="#replyByEmail" data-toggle="modal" class="btn btn-primary btn-block btn-dark-blue mt-4">Email Me</a>

        </div>
    </div>
</div>