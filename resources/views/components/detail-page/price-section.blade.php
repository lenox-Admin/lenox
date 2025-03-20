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
                <div class="fav">
                    <img src="{{ asset('assets/img/icon-prop-favorite.svg') }}" alt="Icon" class="tooltip" />
                    <span class="tooltiptext">Save your favorite</span>
                </div>
                <div class="share">
                    <a href="#" data-toggle="modal" data-target="#shareByEmail">
                        <img src="{{ asset('assets/img/icon-prop-share.svg') }}" alt="Icon" class="tooltip" />
                        <span class="tooltiptext">Share</span>
                    </a>
                </div>
                <div class="contact-email">
                    <img src="{{ asset('assets/img/icon-prop-email.svg') }}" alt="Icon"
                        class="tooltip" />
                    <span class="tooltiptext">Send Email</span>
                </div>                
                <div class="report">
                    <img src="{{ asset('assets/img/icon-prop-report.svg') }}" alt="Icon" class="tooltip" />
                    <span class="tooltiptext">Report</span>
                </div>
                
            </div>
        </div>
    </div>
</div>