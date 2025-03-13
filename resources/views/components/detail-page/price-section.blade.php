<div class="row">
    <div class="col-md-12">
        <div class="inline-property-details">
            <div class="property-info-left">
                @if (isset($ad->price))
                    <h3 class="property-price">
                        ${{ number_format($ad->price) }}
                    </h3>
                @endif
                <p class="additional-info address-info">
                    {{ $ad->street_num }}{{ $ad->street_num2 ? ' - ' . $ad->street_num2 : '' }} {{ $ad->street_name }} {{ $ad->street_type }}, 
                    {{ optional($ad->city)->city_name }}, {{ optional($ad->state)->state_name }} {{ $ad->zipcode }}
                </p>
            </div>
            
            @include('components.detail-page.top-property-info')

            <div class="prop-right-icons">
                <div class="folder">
                    <img src="{{ asset('assets/img/icon-prop-folder.svg') }}" alt="Icon"
                        class="tooltip" />
                    <span class="tooltiptext">Save your work</span>
                </div>
                <div class="fav">
                    <img src="{{ asset('assets/img/icon-prop-favorite.svg') }}" alt="Icon" class="tooltip" />
                    <span class="tooltiptext">Save your favorite</span>
                </div>
                <div class="location">
                    <img src="{{ asset('assets/img/icon-prop-location_on.svg') }}" alt="Icon" class="tooltip" />
                    <span class="tooltiptext">Save your location</span>
                </div>
                <div class="share">
                    <a href="#" data-toggle="modal" data-target="#shareByEmail">
                        <img src="{{ asset('assets/img/icon-prop-share.svg') }}" alt="Icon" class="tooltip" />
                        <span class="tooltiptext">Share</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>