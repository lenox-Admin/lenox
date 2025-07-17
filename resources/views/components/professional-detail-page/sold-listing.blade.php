<div class="tab-content1">
    <div class="custom-banner-slider-container slider-wrapper">
        <button class="slide-prev">&#10094;</button>
        <div class="banner-slider-wrapper">
            <div id="banner-slider-1" class="banner-slider">
                @foreach (range(1,9) as $key)
                    @php
                        $fieldKey = ($key != 1) ? $key : '';
                    @endphp
                    @if ($user->{"agent_addy$fieldKey"} && !empty($userImages) && $userImages->where("img$key")->count())
                        @php
                            $image = $userImages->where("img$key")->first();
                            $file_path = "files/$image->media_name";
                        @endphp
                        @if (file_exists(public_path($file_path)))    
                            <div class="slide">
                                <img src="{{ asset($file_path) }}" alt="Image {{ $key }}">
                                <img class="sold" src="{{ asset('assets/img/sold.svg') }}" alt="">
                                <div class="property-price">
                                    @if ($user->{"agent_addy$fieldKey"})
                                        <div class="prop-address">{{ $user->{"agent_addy$fieldKey"} }}</div>
                                    @endif
                                    @if ($user->{"agent_rep$fieldKey"})
                                        <p>Sale role: {{ ucwords($user->{"agent_rep$fieldKey"}) }}</p>
                                    @endif
                                    @if ($user->{"agent_sold$fieldKey"})
                                        <div class="price">${{ number_format($user->{"agent_sold$fieldKey"}) }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
        <button class="slide-next">&#10095;</button>
    </div>
    <!-- Lightbox Popup -->
    <div class="lightbox-custom">
        <span class="lightbox-close"><span>&times;</span></span>
        <div class="lightbox-content">
        </div>
    </div>
</div>